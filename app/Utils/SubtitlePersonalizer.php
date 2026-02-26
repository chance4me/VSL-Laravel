<?php

namespace App\Utils;

class SubtitlePersonalizer
{
    /**
     * Personalize all subtitles for all scenes
     */
    public static function personalizeAllSubtitles(array $userData, ?array $astrologyData, array $subtitleTemplates): array
    {
        $name = $userData['name'] ?? '[NAME]';
        $concern = $userData['concern'] ?? '[CONCERN]';
        $sunSign = $astrologyData['sun']['sign'] ?? '[SUN SIGN]';
        $risingSign = $astrologyData['rising']['sign'] ?? '[RISING SIGN]';
        $moonSign = $astrologyData['moon']['sign'] ?? '[MOON SIGN]';
        // Prefer moonElement from Astrology API; fall back to local derivation
        $moonElement = $astrologyData['moon']['element'] ?? self::getMoonElement($moonSign);
        $moonPhase = $astrologyData['moonPhase'] ?? '[MOON_PHASE]';
        $fusionKey = self::getFusionKey($sunSign, $risingSign);

        $dob = self::formatDate($userData['dateOfBirth'] ?? null);
        $tob = self::formatTime($userData['timeOfBirth'] ?? null);
        $cob = $userData['birthLocation']['name'] ?? '[COB]';

        $contentLibrary = $subtitleTemplates['_contentLibrary'] ?? [];

        $personalizedScenes = [];
        
        foreach ($subtitleTemplates as $sceneId => $sceneData) {
            // Skip _contentLibrary key
            if ($sceneId === '_contentLibrary') {
                continue;
            }

            $personalizedScenes[$sceneId] = [
                'screens' => array_map(function($screen) use ($name, $concern, $sunSign, $risingSign, $moonSign, $moonElement, $moonPhase, $fusionKey, $dob, $tob, $cob, $astrologyData, $contentLibrary) {
                    $subtitle = $screen['subtitle'];
                    
                    // Resolve dynamic content if present
                    if (isset($subtitle['dynamicContent'])) {
                        $resolvedContent = self::resolveDynamicContent(
                            $contentLibrary,
                            $subtitle['dynamicContent'],
                            $sunSign,
                            $risingSign,
                            $moonSign,
                            $moonElement,
                            $concern
                        );
                        
                        if ($resolvedContent) {
                            // Merge resolved content into subtitle
                            // Preserve existing subtitle properties, but allow resolved content to override
                            if (isset($resolvedContent['text'])) {
                                $subtitle['text'] = $resolvedContent['text'];
                                
                                // If template has layout but resolvedContent doesn't, inject text into layout
                                if (isset($subtitle['layout']) && !isset($resolvedContent['layout'])) {
                                    $resolvedStyle = $resolvedContent['style'] ?? null;
                                    $subtitle['layout'] = self::injectTextIntoLayout($subtitle['layout'], $resolvedContent['text'], $resolvedStyle);
                                }
                            }
                            // Style from resolved content always takes precedence
                            if (isset($resolvedContent['style'])) {
                                $subtitle['style'] = $resolvedContent['style'];
                            }
                            if (isset($resolvedContent['layout'])) {
                                $subtitle['layout'] = $resolvedContent['layout'];
                            }
                            // Remove dynamicContent reference
                            unset($subtitle['dynamicContent']);
                        }
                    }
                    
                    // Resolve content library references in layout (e.g., $sunCoreDescriptionBlock[$sunSign]['screen1']['segments'])
                    if (isset($subtitle['layout']['sections'])) {
                        $subtitle['layout'] = self::resolveContentLibraryReferences(
                            $subtitle['layout'],
                            $contentLibrary,
                            $sunSign,
                            $risingSign,
                            $moonSign,
                            $moonElement,
                            $concern,
                            $fusionKey
                        );
                    }
                    
                    // Fallback: If text is not set but layout exists, extract text from layout
                    // Skip for salesPage layouts (no TTS audio needed)
                    if (!isset($subtitle['text']) && isset($subtitle['layout'])) {
                        if (($subtitle['layout']['type'] ?? 'hero') !== 'salesPage') {
                            $subtitle['text'] = self::extractTextFromLayout($subtitle['layout']);
                        } else {
                            $subtitle['text'] = '';
                        }
                    }
                    
                    // Personalize text if it exists
                    if (isset($subtitle['text'])) {
                        $subtitle['text'] = self::personalizeText(
                            $subtitle['text'],
                            $name,
                            $concern,
                            $sunSign,
                            $risingSign,
                            $moonSign,
                            $dob,
                            $tob,
                            $cob,
                            $moonElement,
                            $moonPhase
                        );
                    }
                    
                    // Personalize layout if it exists (including placeholders in resolved dynamic content)
                    if (isset($subtitle['layout'])) {
                        $subtitle['layout'] = self::replacePlaceholdersInLayout(
                            $subtitle['layout'],
                            $name,
                            $concern,
                            $sunSign,
                            $risingSign,
                            $moonSign,
                            $dob,
                            $tob,
                            $cob,
                            $astrologyData,
                            $moonElement,
                            $moonPhase
                        );
                    }

                    // Extract media info for preloading (after layout is personalized)
                    $mediaInfo = null;
                    if (isset($subtitle['layout'])) {
                        // Extract media info for preloading
                        $mediaInfo = self::extractMediaInfo($subtitle['layout']);
                    }

                    return [
                        'screenId' => $screen['screenId'],
                        'subtitle' => $subtitle,
                        'mediaInfo' => $mediaInfo,
                    ];
                }, $sceneData['screens']),
            ];
        }

        return $personalizedScenes;
    }

    /**
     * Personalize subtitles for a specific scene
     */
    public static function personalizeSubtitles(string $sceneId, array $userData, ?array $astrologyData, array $subtitleTemplates): array
    {
        if (!isset($subtitleTemplates[$sceneId]) || !isset($subtitleTemplates[$sceneId]['screens'])) {
            return [];
        }

        $templates = $subtitleTemplates[$sceneId];
        $name = $userData['name'] ?? '[NAME]';
        $concern = $userData['concern'] ?? '[CONCERN]';
        $sunSign = $astrologyData['sun']['sign'] ?? '[SUN SIGN]';
        $risingSign = $astrologyData['rising']['sign'] ?? '[RISING SIGN]';
        $moonSign = $astrologyData['moon']['sign'] ?? '[MOON SIGN]';
        $moonElement = $astrologyData['moon']['element'] ?? self::getMoonElement($moonSign);
        $moonPhase = $astrologyData['moonPhase'] ?? '[MOON_PHASE]';

        $dob = self::formatDate($userData['dateOfBirth'] ?? null);
        $tob = self::formatTime($userData['timeOfBirth'] ?? null);
        $cob = $userData['birthLocation']['name'] ?? '[COB]';

        return array_map(function($screen) use ($name, $concern, $sunSign, $risingSign, $moonSign, $moonElement, $moonPhase, $dob, $tob, $cob) {
            $subtitle = $screen['subtitle'];
            $subtitle['text'] = self::personalizeText(
                $subtitle['text'],
                $name,
                $concern,
                $sunSign,
                $risingSign,
                $moonSign,
                $dob,
                $tob,
                $cob,
                $moonElement,
                $moonPhase
            );
            return $subtitle;
        }, $templates['screens']);
    }

    /**
     * Get full text from subtitles array
     */
    public static function getFullTextFromSubtitles(array $subtitles): string
    {
        $texts = array_map(function($subtitle) {
            return $subtitle['text'] ?? '';
        }, $subtitles);
        
        return implode(' ', $texts);
    }

    /**
     * Format date string
     */
    private static function formatDate(?string $dateString): string
    {
        if (!$dateString) {
            return '[DOB]';
        }
        
        try {
            $date = new \DateTime($dateString);
            return $date->format('F j, Y');
        } catch (\Exception $e) {
            return '[DOB]';
        }
    }

    /**
     * Format time string
     */
    private static function formatTime(?string $timeString): string
    {
        if (!$timeString) {
            return '[TOB]';
        }
        
        $parts = explode(':', $timeString);
        if (count($parts) < 2) {
            return '[TOB]';
        }
        
        $hour = (int)$parts[0];
        $minute = (int)$parts[1];
        $period = $hour >= 12 ? 'PM' : 'AM';
        $displayHour = $hour % 12 ?: 12;
        
        return sprintf('%d:%02d %s', $displayHour, $minute, $period);
    }

    /**
     * Personalize text with placeholders
     */
    private static function personalizeText(
        string $text,
        string $name,
        string $concern,
        string $sunSign,
        string $risingSign,
        string $moonSign,
        string $dob,
        string $tob,
        string $cob,
        string $moonElement = '',
        string $moonPhase = ''
    ): string {
        return str_replace(
            ['[NAME]', '[CONCERN]', '[SUN SIGN]', '[RISING SIGN]', '[MOON SIGN]', '[DOB]', '[TOB]', '[COB]', '[DATE]', '[TIME]', '[CITY]', '[SUN_SIGN]', '[RISING_SIGN]', '[MOON_SIGN]', '[MOON_ELEMENT]', '[MOON_PHASE]'],
            [$name, $concern, $sunSign, $risingSign, $moonSign, $dob, $tob, $cob, $dob, $tob, $cob, $sunSign, $risingSign, $moonSign, $moonElement, $moonPhase],
            $text
        );
    }

    /**
     * Replace placeholders in layout structure
     */
    private static function replacePlaceholdersInLayout(
        array $layout,
        string $name,
        string $concern,
        string $sunSign,
        string $risingSign,
        string $moonSign,
        string $dob,
        string $tob,
        string $cob,
        ?array $astrologyData,
        string $moonElement = '',
        string $moonPhase = ''
    ): array {
        if (!isset($layout['sections'])) {
            return $layout;
        }

        $updatedSections = array_map(function($section) use ($name, $concern, $sunSign, $risingSign, $moonSign, $dob, $tob, $cob, $astrologyData, $moonElement, $moonPhase) {
            $updated = $section;

            // Handle text segments
            if (isset($section['segments'])) {
                $updated['segments'] = array_map(function($segment) use ($name, $concern, $sunSign, $risingSign, $moonSign, $dob, $tob, $cob, $moonElement, $moonPhase) {
                    $text = $segment['text'];
                    // Always personalize text in segments (they may contain placeholders)
                    $text = self::personalizeText($text, $name, $concern, $sunSign, $risingSign, $moonSign, $dob, $tob, $cob, $moonElement, $moonPhase);
                    return array_merge($segment, ['text' => $text]);
                }, $section['segments']);
            }

            // Handle heading property (for salesPage sections)
            if (isset($section['heading'])) {
                $updated['heading'] = self::personalizeText($section['heading'], $name, $concern, $sunSign, $risingSign, $moonSign, $dob, $tob, $cob, $moonElement, $moonPhase);
            }
            if (isset($section['headingSuffix'])) {
                $updated['headingSuffix'] = self::personalizeText($section['headingSuffix'], $name, $concern, $sunSign, $risingSign, $moonSign, $dob, $tob, $cob, $moonElement, $moonPhase);
            }

            // Handle birth-info-card columns
            if (isset($section['columns'])) {
                $updated['columns'] = array_map(function($column) use ($name, $concern, $sunSign, $risingSign, $moonSign, $dob, $tob, $cob, $moonElement, $moonPhase) {
                    $value = $column['value'];
                    if (isset($column['placeholder']) && $column['placeholder']) {
                        $value = self::personalizeText($value, $name, $concern, $sunSign, $risingSign, $moonSign, $dob, $tob, $cob, $moonElement, $moonPhase);
                    }
                    return array_merge($column, ['value' => $value]);
                }, $section['columns']);
            }

            // Handle image URL placeholder
            if (isset($section['imageUrl']) && strpos($section['imageUrl'], '[CHART_IMAGE]') !== false) {
                $updated['imageUrl'] = $astrologyData['chartImageUrl'] ?? $section['imageUrl'];
            }
            
            // Handle video URL placeholder with [CONCERN]
            if (isset($section['videoUrl']) && strpos($section['videoUrl'], '[CONCERN]') !== false) {
                // Normalize concern value to match video file names
                $normalizedConcern = strtolower($concern);
                // Map "career" to "work" for video file naming
                if ($normalizedConcern === 'career') {
                    $normalizedConcern = 'work';
                }
                // Ensure it's one of: love, work, general, finance
                if (!in_array($normalizedConcern, ['love', 'work', 'general', 'finance'])) {
                    $normalizedConcern = 'general'; // Default fallback
                }
                $updated['videoUrl'] = str_replace('[CONCERN]', $normalizedConcern, $section['videoUrl']);
            }

            return $updated;
        }, $layout['sections']);

        return array_merge($layout, ['sections' => $updatedSections]);
    }

    /**
     * Extract media information from layout for preloading
     */
    private static function extractMediaInfo(array $layout): ?array
    {
        if (!isset($layout['sections'])) {
            return null;
        }
        
        // Find center-positioned section (middle section)
        $centerSection = null;
        foreach ($layout['sections'] as $section) {
            if (($section['position'] ?? '') === 'center') {
                $centerSection = $section;
                break;
            }
        }
        
        if (!$centerSection) {
            return null;
        }
        
        $mediaInfo = [
            'format' => 'subtitle', // Default
            'url' => null,
            'sectionType' => $centerSection['sectionType'] ?? null,
        ];
        
        // Determine format and URL
        if (isset($centerSection['sectionType'])) {
            if ($centerSection['sectionType'] === 'image' && isset($centerSection['imageUrl'])) {
                $mediaInfo['format'] = 'image';
                $mediaInfo['url'] = $centerSection['imageUrl'];
            } elseif ($centerSection['sectionType'] === 'video' && isset($centerSection['videoUrl'])) {
                $mediaInfo['format'] = 'video';
                $mediaInfo['url'] = $centerSection['videoUrl'];
            }
        } else {
            // Text section in center
            $mediaInfo['format'] = 'subtitle';
            $mediaInfo['url'] = null;
        }
        
        return $mediaInfo;
    }

    /**
     * Resolve dynamic content from content library
     */
    private static function resolveDynamicContent(
        array $contentLibrary,
        array $dynamicContent,
        string $sunSign,
        string $risingSign,
        string $moonSign,
        string $moonElement,
        string $concern
    ): ?array {
        $type = $dynamicContent['type'] ?? null;
        $key = $dynamicContent['key'] ?? null;
        $subKey = $dynamicContent['subKey'] ?? null;
        $subSubKey = $dynamicContent['subSubKey'] ?? null;

        if (!$type || !isset($contentLibrary[$type])) {
            return null;
        }

        $library = $contentLibrary[$type];

        // Resolve the key (replace placeholders)
        $resolvedKey = str_replace(
            ['[SUN_SIGN]', '[RISING_SIGN]', '[MOON_SIGN]', '[MOON_ELEMENT]', '[CONCERN]'],
            [$sunSign, $risingSign, $moonSign, $moonElement, $concern],
            $key
        );

        if (!isset($library[$resolvedKey])) {
            return null;
        }

        $content = $library[$resolvedKey];

        // Handle subKey (e.g., 'screen1', 'screen2')
        if ($subKey) {
            if (!isset($content[$subKey])) {
                return null;
            }
            $content = $content[$subKey];
        }

        // Handle subSubKey (e.g., for CONCERN_SUN_BLOCK: concern -> sun_sign -> screen1)
        if ($subSubKey) {
            // Resolve subKey first (e.g., sun_sign)
            $resolvedSubKey = str_replace(
                ['[SUN_SIGN]', '[RISING_SIGN]', '[MOON_SIGN]', '[MOON_ELEMENT]', '[CONCERN]'],
                [$sunSign, $risingSign, $moonSign, $moonElement, $concern],
                $subKey
            );
            
            if (!isset($library[$resolvedKey][$resolvedSubKey])) {
                return null;
            }
            
            $content = $library[$resolvedKey][$resolvedSubKey];
            
            // Then get subSubKey (e.g., 'screen1')
            if (!isset($content[$subSubKey])) {
                return null;
            }
            $content = $content[$subSubKey];
        }

        return $content;
    }

    /**
     * Get element from any zodiac sign
     */
    private static function getSignElement(string $sign): string
    {
        $elementMap = [
            'Aries' => 'Fire', 'Leo' => 'Fire', 'Sagittarius' => 'Fire',
            'Taurus' => 'Earth', 'Virgo' => 'Earth', 'Capricorn' => 'Earth',
            'Gemini' => 'Air', 'Libra' => 'Air', 'Aquarius' => 'Air',
            'Cancer' => 'Water', 'Scorpio' => 'Water', 'Pisces' => 'Water',
        ];

        return $elementMap[$sign] ?? 'Fire'; // Default to Fire
    }

    /**
     * Get Moon element from Moon sign (alias for backward compatibility)
     */
    private static function getMoonElement(string $moonSign): string
    {
        return self::getSignElement($moonSign);
    }

    /**
     * Get fusion key from Sun sign and Rising sign elements
     * Returns normalized key like "Fire_Fire", "Fire_Air", "Earth_Water", etc.
     * Order priority: Fire > Earth > Air > Water
     */
    private static function getFusionKey(string $sunSign, string $risingSign): string
    {
        $sunElement = self::getSignElement($sunSign);
        $risingElement = self::getSignElement($risingSign);

        // Normalize order: Fire(1) > Earth(2) > Air(3) > Water(4)
        $priority = ['Fire' => 1, 'Earth' => 2, 'Air' => 3, 'Water' => 4];

        $sunPriority = $priority[$sunElement] ?? 99;
        $risingPriority = $priority[$risingElement] ?? 99;

        if ($sunPriority <= $risingPriority) {
            return $sunElement . '_' . $risingElement;
        } else {
            return $risingElement . '_' . $sunElement;
        }
    }

    /**
     * Extract text from layout segments for TTS
     * This is used as a fallback when a screen has layout but no top-level text field
     */
    private static function extractTextFromLayout(array $layout): string
    {
        $texts = [];
        
        if (isset($layout['sections'])) {
            foreach ($layout['sections'] as $section) {
                // Extract text from segments
                if (isset($section['segments'])) {
                    foreach ($section['segments'] as $segment) {
                        if (isset($segment['text'])) {
                            // Clean up the text (remove extra whitespace, normalize newlines)
                            $text = trim($segment['text']);
                            if (!empty($text)) {
                                $texts[] = $text;
                            }
                        }
                    }
                }
                
                // Extract text from columns (e.g., birth info cards)
                if (isset($section['columns'])) {
                    foreach ($section['columns'] as $column) {
                        if (isset($column['value'])) {
                            $text = trim($column['value']);
                            if (!empty($text)) {
                                $texts[] = $text;
                            }
                        }
                    }
                }
            }
        }
        
        // Join all text segments with spaces, replacing newlines with spaces
        $combinedText = implode(' ', $texts);
        // Normalize whitespace (multiple spaces/newlines become single space)
        $combinedText = preg_replace('/\s+/', ' ', $combinedText);
        
        return trim($combinedText);
    }

    /**
     * Inject resolved text into template layout
     * If layout has segments with placeholder text, replace them with resolved text
     * Optionally apply resolved style to the segment
     */
    private static function injectTextIntoLayout(array $layout, string $resolvedText, ?array $resolvedStyle = null): array
    {
        if (!isset($layout['sections'])) {
            return $layout;
        }

        // Find the first section with segments that has placeholder text
        foreach ($layout['sections'] as &$section) {
            if (isset($section['segments'])) {
                foreach ($section['segments'] as &$segment) {
                    // If segment has placeholder text or is marked as placeholder, replace with resolved text
                    if (isset($segment['placeholder']) && $segment['placeholder'] === true) {
                        $segment['text'] = $resolvedText;
                        unset($segment['placeholder']);
                        
                        // Apply resolved style if provided (overrides template style)
                        if ($resolvedStyle) {
                            $segment['style'] = $resolvedStyle;
                        }
                        break 2; // Break out of both loops
                    }
                }
            }
        }

        return $layout;
    }

    /**
     * Resolve content library references in layout (e.g., _contentLibraryRef structures)
     * Replaces placeholder references with actual content from content library
     */
    private static function resolveContentLibraryReferences(
        array $layout,
        array $contentLibrary,
        string $sunSign,
        string $risingSign,
        string $moonSign,
        string $moonElement,
        string $concern,
        string $fusionKey = ''
    ): array {
        if (!isset($layout['sections'])) {
            return $layout;
        }

        foreach ($layout['sections'] as &$section) {
            if (isset($section['segments'])) {
                $resolvedSegments = [];
                
                foreach ($section['segments'] as $segment) {
                    // Check if segment has _contentLibraryRef
                    if (isset($segment['_contentLibraryRef'])) {
                        $ref = $segment['_contentLibraryRef'];
                        $variable = $ref['variable'] ?? '';
                        $key = $ref['key'] ?? '';
                        $path = $ref['path'] ?? [];
                        
                        // Resolve the key (replace placeholders like [SUN_SIGN], [FUSION_KEY], etc.)
                        $resolvedKey = str_replace(
                            ['[SUN_SIGN]', '[RISING_SIGN]', '[MOON_SIGN]', '[MOON_ELEMENT]', '[CONCERN]', '[FUSION_KEY]'],
                            [$sunSign, $risingSign, $moonSign, $moonElement, $concern, $fusionKey],
                            $key
                        );
                        
                        // Auto-convert camelCase variable name to UPPER_SNAKE_CASE library key
                        // e.g. sunCoreDescriptionBlock → SUN_CORE_DESCRIPTION_BLOCK
                        $libraryKey = strtoupper(preg_replace('/([a-z])([A-Z])/', '$1_$2', $variable));
                        
                        // Get content from library automatically
                        $content = null;
                        if (isset($contentLibrary[$libraryKey])) {
                            $library = $contentLibrary[$libraryKey];
                            if (isset($library[$resolvedKey])) {
                                $content = $library[$resolvedKey];
                                
                                // Navigate through the path (e.g., ['screen1', 'segments'])
                                // Resolve placeholders in each path element
                                foreach ($path as $pathKey) {
                                    $resolvedPathKey = str_replace(
                                        ['[SUN_SIGN]', '[RISING_SIGN]', '[MOON_SIGN]', '[MOON_ELEMENT]', '[CONCERN]', '[FUSION_KEY]'],
                                        [$sunSign, $risingSign, $moonSign, $moonElement, $concern, $fusionKey],
                                        $pathKey
                                    );
                                    if (isset($content[$resolvedPathKey])) {
                                        $content = $content[$resolvedPathKey];
                                    } else {
                                        $content = null;
                                        break;
                                    }
                                }
                            }
                        }
                        
                        // If we got segments, merge them into resolved segments
                        if (is_array($content)) {
                            // Check if we need a specific segment by index
                            $segmentIndex = $ref['index'] ?? null;
                            if ($segmentIndex !== null && isset($content[$segmentIndex])) {
                                // Get specific segment by index
                                $resolvedSegments[] = $content[$segmentIndex];
                            } else {
                                // Get all segments
                                $resolvedSegments = array_merge($resolvedSegments, $content);
                            }
                        }
                    } else {
                        // Regular segment, keep as is
                        $resolvedSegments[] = $segment;
                    }
                }
                
                $section['segments'] = $resolvedSegments;
            }
        }

        return $layout;
    }

}
