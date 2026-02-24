<?php

// Import font styles
$fontStyles = require __DIR__ . '/fontStyles.php';

// Import content library files
$sunCoreDescriptionBlock = require __DIR__ . '/contentLibrary/SUN_CORE_DESCRIPTION_BLOCK.php';
$sunSignBridge = require __DIR__ . '/contentLibrary/SUN_SIGN_BRIDGE.php';
$risingCoreDescriptionBlock = require __DIR__ . '/contentLibrary/RISING_CORE_DESCRIPTION_BLOCK.php';
$risingSunFusion = require __DIR__ . '/contentLibrary/RISING_SUN_FUSION.php';
$moonCoreDescriptionBlock = require __DIR__ . '/contentLibrary/MOON_CORE_DESCRIPTION_BLOCK.php';
$concernFocus = require __DIR__ . '/contentLibrary/CONCERN_FOCUS.php';
$concernSunBlock = require __DIR__ . '/contentLibrary/CONCERN_SUN_BLOCK.php';
$concernMoonBlock = require __DIR__ . '/contentLibrary/CONCERN_MOON_BLOCK.php';
$closeConcernBlock1 = require __DIR__ . '/contentLibrary/CLOSE_CONCERN_BLOCK1.php';
$closeConcernBlock2 = require __DIR__ . '/contentLibrary/CLOSE_CONCERN_BLOCK2.php';
$closeConcernBlock3 = require __DIR__ . '/contentLibrary/CLOSE_CONCERN_BLOCK3.php';

return [
    'scene1-opening' => [
        'screens' => [
            [
                'screenId' => 'screen-1',
                'subtitle' => [
                    'id' => 'subtitle-1',
                    'text' => 'Thank you for requesting your personalized natal chart reading, [NAME]. Over the next few minutes, we will explore the planetary positions at your exact time and place of birth, unlocking hidden truths about your personality, life purpose, and innate strengths.',
                    'position' => 'center',
                    'layout' => [
                        'type' => 'hero',
                        'sections' => [
                            [
                                'id' => 'section-title',
                                'position' => 'top',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['top' => '1.5rem'],
                                'segments' => [
                                    [
                                        'text' => "Thank You For Requesting\nYour Personalized Natal Chart\nReading, ",
                                        'style' => $fontStyles['big'],
                                    ],
                                    [
                                        'text' => '[NAME]',
                                        'style' => $fontStyles['yellowBig'],
                                        'placeholder' => true,
                                    ],
                                ],
                            ],
                            [
                                'id' => 'section-birth-info',
                                'position' => 'center',
                                'alignment' => 'center',
                                'sectionType' => 'birth-info-card',
                                'background' => true,
                                'margin' => ['top' => '-6rem'],
                                'columns' => [
                                    ['label' => 'DATE OF BIRTH', 'value' => '[DOB]', 'placeholder' => true],
                                    ['label' => 'CITY OF BIRTH', 'value' => '[COB]', 'placeholder' => true],
                                    ['label' => 'TIME OF BIRTH', 'value' => '[TOB]', 'placeholder' => true],
                                ],
                            ],
                            [
                                'id' => 'section-description',
                                'position' => 'bottom',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['bottom' => '1.5rem'],
                                'segments' => [
                                    [
                                        'text' => "Over the next few minutes, we will explore the planetary positions at your\nexact time and place of birth, unlocking hidden truths about your personality,\nlife purpose, and innate strengths",
                                        'style' => $fontStyles['italic'],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'screenId' => 'screen-2',
                'subtitle' => [
                    'id' => 'subtitle-2',
                    'text' => '[NAME], Your natal chart is a picture of the sky at the moment you were born. It tells a story of who you are, the energy you carry with you, and what you are here to master in your life. This is why many people refer to it as the user manual for your soul.',
                    'position' => 'center',
                    'layout' => [
                        'type' => 'hero',
                        'sections' => [
                            [
                                'id' => 'section-title',
                                'position' => 'top',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['top' => '1.5rem'],
                                'segments' => [
                                    [
                                        'text' => '[NAME]',
                                        'style' => $fontStyles['yellowBig'],
                                        'placeholder' => true,
                                    ],
                                    [
                                        'text' => ", Your Natal Chart Is\nA Picture Of The Sky At The Moment\nYou Were Born.",
                                        'style' => $fontStyles['big'],
                                    ],
                                ],
                            ],
                            [
                                'id' => 'section-chart-image',
                                'position' => 'center',
                                'alignment' => 'center',
                                'sectionType' => 'image',
                                'imageUrl' => '[CHART_IMAGE]',
                                'margin' => ['top' => '3rem'],
                                'imageStyle' => [
                                    'width' => '462px',
                                    'height' => '462px',
                                    'maxWidth' => '90vw',
                                    'borderRadius' => '0.5rem',
                                ],
                            ],
                            [
                                'id' => 'section-description',
                                'position' => 'bottom',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['bottom' => '1.5rem'],
                                'segments' => [
                                    [
                                        'text' => "It tells a story of who you are, the energy you carry with you, and what you are here to master in your life.\nThis is why many people refer to it as the user manual for your soul.",
                                        'style' => $fontStyles['italic'],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'screenId' => 'screen-3',
                'subtitle' => [
                    'id' => 'subtitle-3',
                    'text' => "While your Star Sign reflects how you show up to the world, your natal reading reveals why you do what you do – your natural strengths and weaknesses, subconscious motivations, potential life challenges, and opportunities for growth in career, finance, relationships, and self-awareness. Because it gives you this unparalleled clarity around your soul purpose, many astrologers now believe that your natal chart is even more important than your Star Sign.",
                    'position' => 'center',
                    'layout' => [
                        'type' => 'hero',
                        'sections' => [
                            [
                                'id' => 'section-title',
                                'position' => 'top',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['top' => '1.5rem'],
                                'segments' => [
                                    [
                                        'text' => "While your ",
                                        'style' => $fontStyles['big'],
                                    ],
                                    [
                                        'text' => ' Star Sign ',
                                        'style' => $fontStyles['yellowBig'],
                                    ],
                                    [
                                        'text' => "Reflects \n how you show up to the world,",
                                        'style' => $fontStyles['big'],
                                    ],
                                ],
                            ],
                            [
                                'id' => 'section-chart-image',
                                'position' => 'center',
                                'alignment' => 'center',
                                'sectionType' => 'image',
                                'imageUrl' => '[CHART_IMAGE]',
                                'margin' => ['top' => '3rem'],
                                'imageStyle' => [
                                    'width' => '462px',
                                    'height' => '462px',
                                    'maxWidth' => '90vw',
                                    'borderRadius' => '0.5rem',
                                ],
                            ],
                            [
                                'id' => 'section-description',
                                'position' => 'bottom',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['bottom' => '1.5rem'],
                                'segments' => [
                                    [
                                        'text' => "your natal reading reveals why you do what you do – your natural strengths and weaknesses, subconscious motivations, potential life challenges, and opportunities for growth in",
                                        'style' => $fontStyles['italic'],
                                    ],
                                    [
                                        'text' => " career, finance, relationships, and self-awareness.\n",
                                        'style' => $fontStyles['yellowItalic'],
                                    ],
                                    [
                                        'text' => "Because it gives you this unparalleled clarity around your soul purpose, many astrologers now believe that your natal chart is even more important than your Star Sign.",
                                        'style' => $fontStyles['italic'],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'screenId' => 'screen-4',
                'subtitle' => [
                    'id' => 'subtitle-4',
                    'text' => "Your natal chart is formed by three core placements – your Sun, Rising, and Moon – and each one reveals a different layer of who you are. What you’re seeing now is your cosmic fingerprint – a snapshot of the sky the exact moment you were born. This chart holds the blueprint of your personality, your patterns… and your purpose.",
                    'position' => 'center',
                    'layout' => [
                        'type' => 'hero',
                        'sections' => [
                            [
                                'id' => 'section-title',
                                'position' => 'top',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['top' => '1.5rem'],
                                'segments' => [
                                    [
                                        'text' => "Your natal chart is formed by three core \n placements",
                                        'style' => $fontStyles['big'],
                                    ],
                                    [
                                        'text' => ' – your Sun, Rising, and Moon – ',
                                        'style' => $fontStyles['yellowBig'],
                                    ],
                                    [
                                        'text' => "and each one reveals a different layer of who you are.",
                                        'style' => $fontStyles['big'],
                                    ],
                                ],
                            ],
                            [
                                'id' => 'section-chart-image',
                                'position' => 'center',
                                'alignment' => 'center',
                                'sectionType' => 'image',
                                'imageUrl' => '[CHART_IMAGE]',
                                'margin' => ['top' => '3rem'],
                                'imageStyle' => [
                                    'width' => '462px',
                                    'height' => '462px',
                                    'maxWidth' => '90vw',
                                    'borderRadius' => '0.5rem',
                                ],
                            ],
                            [
                                'id' => 'section-description',
                                'position' => 'bottom',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['bottom' => '1.5rem'],
                                'segments' => [
                                    [
                                        'text' => " What you’re seeing now is your",
                                        'style' => $fontStyles['italic'],
                                    ],
                                    [
                                        'text' => " cosmic fingerprint – ",
                                        'style' => $fontStyles['yellowItalic'],
                                    ],
                                    [
                                        'text' => "a snapshot of the sky the exact moment you were born.\n\n",
                                        'style' => $fontStyles['italic'],
                                    ],
                                    [
                                        'text' => "This chart holds the",
                                        'style' => $fontStyles['italic'],
                                    ],
                                    [
                                        'text' => " blueprint of your personality, ",
                                        'style' => $fontStyles['yellowItalic'],
                                    ],
                                    [
                                        'text' => "your patterns… and your purpose",
                                        'style' => $fontStyles['italic'],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'screenId' => 'screen-5',
                'subtitle' => [
                    'id' => 'subtitle-5',
                    'text' => "As we delve deep into your natal chart, you’ll also discover how the other planets and placements influence your big 3, revealing internalized and totally subconscious blocks that could be holding you back from reaching your goals.",
                    'position' => 'center',
                    'layout' => [
                        'type' => 'hero',
                        'sections' => [
                            [
                                'id' => 'section-title',
                                'position' => 'top',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['top' => '1.5rem'],
                                'segments' => [
                                    [
                                        'text' => "As we delve deep into your",
                                        'style' => $fontStyles['big'],
                                    ],
                                    [
                                        'text' => " natal chart,\n",
                                        'style' => $fontStyles['yellowBig'],
                                    ],
                                    [
                                        'text' => "you’ll also discover how the other planets\nand placements influence your big 3, ",
                                        'style' => $fontStyles['big'],
                                    ],
                                ],
                            ],
                            [
                                'id' => 'section-chart-image',
                                'position' => 'center',
                                'alignment' => 'center',
                                'sectionType' => 'image',
                                'imageUrl' => '[CHART_IMAGE]',
                                'margin' => ['top' => '3rem'],
                                'imageStyle' => [
                                    'width' => '462px',
                                    'height' => '462px',
                                    'maxWidth' => '90vw',
                                    'borderRadius' => '0.5rem',
                                ],
                            ],
                            [
                                'id' => 'section-description',
                                'position' => 'bottom',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['bottom' => '1.5rem'],
                                'segments' => [
                                    [
                                        'text' => "Revealing internalized and totally subconscious blocks that could be holding\nyou back from reaching your goals.",
                                        'style' => $fontStyles['italic'],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'screenId' => 'screen-6',
                'subtitle' => [
                    'id' => 'subtitle-6',
                    'text' => "Your natal chart is like having a cosmic manual that empowers you to troubleshoot things when they go awry in your life, conquer specific challenges, and make the right decisions when you reach a crossroads in life. And I can already see your natal chart has uncovered some vital truths [CONCERN] that could be the reason why you experience repeating patterns in this area of your life. So, if you’re ready, let's get started.",
                    'position' => 'center',
                    'layout' => [
                        'type' => 'hero',
                        'sections' => [
                            [
                                'id' => 'section-title',
                                'position' => 'top',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['top' => '1.5rem'],
                                'segments' => [
                                    [
                                        'text' => "Your ",
                                        'style' => $fontStyles['big'],
                                    ],
                                    [
                                        'text' => "natal chart ",
                                        'style' => $fontStyles['yellowBig'],
                                    ],
                                    [
                                        'text' => "is like having a cosmic \nmanual that empowers you to troubleshoot \n things when they go awry in your life, ",
                                        'style' => $fontStyles['big'],
                                    ],
                                ],
                            ],
                            [
                                'id' => 'section-description',
                                'position' => 'bottom',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['bottom' => '1.5rem'],
                                'segments' => [
                                    [
                                        'text' => "conquer specific challenges, and make the right decisions when you reach a crossroads in life. \n\n",
                                        'style' => $fontStyles['italic'],
                                    ],
                                    [
                                        'text' => "And I can already see your natal chart has uncovered some vital truths \n [CONCERN] that could be the reason why you experience repeating patterns in this area of your life.\n\n",
                                        'style' => $fontStyles['italic'],
                                        'placeholder' => true,
                                    ],
                                    [
                                        'text' => "So, if you're ready, \n\n",
                                        'style' => $fontStyles['yellowItalic'],
                                    ],
                                    [
                                        'text' => "LET'S GET STARTED",
                                        'elementType' => 'button',
                                        'style' => [
                                            'color' => '#1a1a1a',
                                            'fontSize' => '1.2rem',
                                            'fontWeight' => 'bold',
                                            'fontFamily' => '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif',
                                            'backgroundColor' => '#FFC107',
                                            'padding' => '1rem 2.5rem',
                                            'borderRadius' => '0.75rem',
                                            'border' => 'none',
                                            'cursor' => 'pointer',
                                            'boxShadow' => '0 0 20px rgba(255, 193, 7, 0.4), 0 0 40px rgba(255, 193, 7, 0.2), 0 0 60px rgba(255, 193, 7, 0.1)',
                                            'textTransform' => 'uppercase',
                                            'letterSpacing' => '0.05em',
                                            'transition' => 'all 0.3s ease',
                                            'animation' => 'twinkle 2s ease-in-out infinite',
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ],
    'scene2-sun-sign' => [
        'screens' => [
            // Screen 1: From SUN_CORE_DESCRIPTION_BLOCK[sun_sign]['screen1']
            [
                'screenId' => 'screen-1',
                'subtitle' => [
                    'id' => 'subtitle-1',
                    'position' => 'center',
                    'layout' => [
                        'type' => 'hero',
                        'sections' => [
                            [
                                'id' => 'section-title',
                                'position' => 'top',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['top' => '1.5rem'],
                                'segments' => [
                                    // Reference: $sunCoreDescriptionBlock[$sunSign]['screen1']['segments']
                                    // Will be resolved with user's sun sign during personalization
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'sunCoreDescriptionBlock',
                                            'key' => '[SUN_SIGN]',
                                            'path' => ['screen1', 'segments'],
                                        ],
                                    ],
                                ],
                            ],
                            [
                                'id' => 'section-chart-image',
                                'position' => 'center',
                                'alignment' => 'center',
                                'sectionType' => 'image',
                                'imageUrl' => '[CHART_IMAGE]',
                                'margin' => ['top' => '3rem'],
                                'imageStyle' => [
                                    'width' => '462px',
                                    'height' => '462px',
                                    'maxWidth' => '90vw',
                                    'borderRadius' => '0.5rem',
                                ],
                            ],
                            [
                                'id' => 'section-birth-info',
                                'position' => 'bottom',
                                'alignment' => 'center',
                                'sectionType' => 'birth-info-card',
                                'background' => true,
                                'margin' => ['top' => '-15rem'],
                                'columns' => [
                                    ['label' => 'DATE OF BIRTH', 'value' => '[DOB]', 'placeholder' => true],
                                    ['label' => 'CITY OF BIRTH', 'value' => '[COB]', 'placeholder' => true],
                                    ['label' => 'TIME OF BIRTH', 'value' => '[TOB]', 'placeholder' => true],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            // Screen 2: From SUN_CORE_DESCRIPTION_BLOCK[sun_sign]['screen2']
            [
                'screenId' => 'screen-2',
                'subtitle' => [
                    'id' => 'subtitle-2',
                    'position' => 'center',
                    'layout' => [
                        'type' => 'hero',
                        'sections' => [
                            [
                                'id' => 'section-title',
                                'position' => 'top',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['top' => '1.5rem'],
                                'segments' => [
                                    // Reference: $sunCoreDescriptionBlock[$sunSign]['screen2']['segments'][0]
                                    // First segment: "On [DATE], at [TIME], in your location, your Sun was in [SUN_SIGN]."
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'sunCoreDescriptionBlock',
                                            'key' => '[SUN_SIGN]',
                                            'path' => ['screen2', 'segments'],
                                            'index' => 0, // Get first segment
                                        ],
                                    ],
                                ],
                            ],
                            [
                                'id' => 'section-chart-image',
                                'position' => 'center',
                                'alignment' => 'center',
                                'sectionType' => 'image',
                                'imageUrl' => '[CHART_IMAGE]',
                                'margin' => ['top' => '3rem'],
                                'imageStyle' => [
                                    'width' => '462px',
                                    'height' => '462px',
                                    'maxWidth' => '90vw',
                                    'borderRadius' => '0.5rem',
                                ],
                            ],
                            [
                                'id' => 'section-description',
                                'position' => 'bottom',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['bottom' => '1.5rem'],
                                'segments' => [
                                    // Reference: $sunCoreDescriptionBlock[$sunSign]['screen2']['segments'][1]
                                    // Second segment: "As an [SUN_SIGN] Sun, you're bold, independent..."
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'sunCoreDescriptionBlock',
                                            'key' => '[SUN_SIGN]',
                                            'path' => ['screen2', 'segments'],
                                            'index' => 1, // Get second segment
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            // Screen 3: From SUN_SIGN_BRIDGE[sun_sign]['screen1']
            [
                'screenId' => 'screen-3',
                'subtitle' => [
                    'id' => 'subtitle-3',
                    'position' => 'center',
                    'layout' => [
                        'type' => 'hero',
                        'sections' => [
                            [
                                'id' => 'section-title',
                                'position' => 'top',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['top' => '1.5rem'],
                                'segments' => [
                                    // Reference: $sunCoreDescriptionBlock[$sunSign]['screen3']['segments'][0]
                                    // First segment
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'sunCoreDescriptionBlock',
                                            'key' => '[SUN_SIGN]',
                                            'path' => ['screen3', 'segments'],
                                            'index' => 0, // Get first segment
                                        ],
                                    ],
                                    // Reference: $sunCoreDescriptionBlock[$sunSign]['screen3']['segments'][1]
                                    // Second segment
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'sunCoreDescriptionBlock',
                                            'key' => '[SUN_SIGN]',
                                            'path' => ['screen3', 'segments'],
                                            'index' => 1, // Get second segment
                                        ],
                                    ],
                                ],
                            ],
                            [
                                'id' => 'section-chart-image',
                                'position' => 'center',
                                'alignment' => 'center',
                                'sectionType' => 'image',
                                'imageUrl' => '[CHART_IMAGE]',
                                'margin' => ['top' => '3rem'],
                                'imageStyle' => [
                                    'width' => '462px',
                                    'height' => '462px',
                                    'maxWidth' => '90vw',
                                    'borderRadius' => '0.5rem',
                                ],
                            ],
                            [
                                'id' => 'section-description',
                                'position' => 'bottom',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['bottom' => '1.5rem'],
                                'segments' => [
                                    // Reference: $sunCoreDescriptionBlock[$sunSign]['screen2']['segments'][1]
                                    // Second segment: "As an [SUN_SIGN] Sun, you're bold, independent..."
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'sunCoreDescriptionBlock',
                                            'key' => '[SUN_SIGN]',
                                            'path' => ['screen3', 'segments'],
                                            'index' => 2, // Get second segment
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            // Screen 4: From SUN_SIGN_BRIDGE[sun_sign]['screen2']
            [
                'screenId' => 'screen-4',
                'subtitle' => [
                    'id' => 'subtitle-4',
                    'position' => 'center',
                    'layout' => [
                        'type' => 'hero',
                        'sections' => [
                            [
                                'id' => 'section-title',
                                'position' => 'top',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['top' => '1.5rem'],
                                'segments' => [
                                    // Reference: $sunCoreDescriptionBlock[$sunSign]['screen3']['segments'][0]
                                    // First segment
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'sunCoreDescriptionBlock',
                                            'key' => '[SUN_SIGN]',
                                            'path' => ['screen4', 'segments'],
                                            'index' => 0, // Get first segment
                                        ],
                                    ],
                                    // Reference: $sunCoreDescriptionBlock[$sunSign]['screen3']['segments'][1]
                                    // Second segment
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'sunCoreDescriptionBlock',
                                            'key' => '[SUN_SIGN]',
                                            'path' => ['screen4', 'segments'],
                                            'index' => 1, // Get second segment
                                        ],
                                    ],
                                ],
                            ],
                            [
                                'id' => 'section-chart-image',
                                'position' => 'center',
                                'alignment' => 'center',
                                'sectionType' => 'image',
                                'imageUrl' => '[CHART_IMAGE]',
                                'margin' => ['top' => '3rem'],
                                'imageStyle' => [
                                    'width' => '462px',
                                    'height' => '462px',
                                    'maxWidth' => '90vw',
                                    'borderRadius' => '0.5rem',
                                ],
                            ],
                            [
                                'id' => 'section-description',
                                'position' => 'bottom',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['bottom' => '1.5rem'],
                                'segments' => [
                                    // Reference: $sunCoreDescriptionBlock[$sunSign]['screen2']['segments'][1]
                                    // Second segment: "As an [SUN_SIGN] Sun, you're bold, independent..."
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'sunCoreDescriptionBlock',
                                            'key' => '[SUN_SIGN]',
                                            'path' => ['screen4', 'segments'],
                                            'index' => 2, // Get second segment
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'screenId' => 'screen-5',
                'subtitle' => [
                    'id' => 'subtitle-5',
                    'position' => 'center',
                    'layout' => [
                        'type' => 'hero',
                        'sections' => [
                            [
                                'id' => 'section-title',
                                'position' => 'top',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['top' => '1.5rem'],
                                'segments' => [
                                    // Reference: $sunCoreDescriptionBlock[$sunSign]['screen3']['segments'][0]
                                    // First segment
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'sunCoreDescriptionBlock',
                                            'key' => '[SUN_SIGN]',
                                            'path' => ['screen5', 'segments'],
                                            'index' => 0, // Get first segment
                                        ],
                                    ],
                                ],
                            ],
                            [
                                'id' => 'section-chart-image',
                                'position' => 'center',
                                'alignment' => 'center',
                                'sectionType' => 'image',
                                'imageUrl' => '[CHART_IMAGE]',
                                'margin' => ['top' => '3rem'],
                                'imageStyle' => [
                                    'width' => '462px',
                                    'height' => '462px',
                                    'maxWidth' => '90vw',
                                    'borderRadius' => '0.5rem',
                                ],
                            ],
                            [
                                'id' => 'section-description',
                                'position' => 'bottom',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['bottom' => '1.5rem'],
                                'segments' => [
                                    // Reference: $sunCoreDescriptionBlock[$sunSign]['screen2']['segments'][1]
                                    // Second segment: "As an [SUN_SIGN] Sun, you're bold, independent..."
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'sunCoreDescriptionBlock',
                                            'key' => '[SUN_SIGN]',
                                            'path' => ['screen5', 'segments'],
                                            'index' => 1, // Get second segment
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'screenId' => 'screen-6',
                'subtitle' => [
                    'id' => 'subtitle-6',
                    'position' => 'center',
                    'layout' => [
                        'type' => 'hero',
                        'sections' => [
                            [
                                'id' => 'section-title',
                                'position' => 'top',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['top' => '1.5rem'],
                                'segments' => [
                                    // Reference: $sunCoreDescriptionBlock[$sunSign]['screen3']['segments'][0]
                                    // First segment
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'sunCoreDescriptionBlock',
                                            'key' => '[SUN_SIGN]',
                                            'path' => ['screen6', 'segments'],
                                            'index' => 0, // Get first segment
                                        ],
                                    ],
                                    // Reference: $sunCoreDescriptionBlock[$sunSign]['screen3']['segments'][1]
                                    // Second segment
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'sunCoreDescriptionBlock',
                                            'key' => '[SUN_SIGN]',
                                            'path' => ['screen6', 'segments'],
                                            'index' => 1, // Get second segment
                                        ],
                                    ],
                                ],
                            ],
                            [
                                'id' => 'section-chart-image',
                                'position' => 'center',
                                'alignment' => 'center',
                                'sectionType' => 'image',
                                'imageUrl' => '[CHART_IMAGE]',
                                'margin' => ['top' => '3rem'],
                                'imageStyle' => [
                                    'width' => '462px',
                                    'height' => '462px',
                                    'maxWidth' => '90vw',
                                    'borderRadius' => '0.5rem',
                                ],
                            ],
                            [
                                'id' => 'section-description',
                                'position' => 'bottom',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['bottom' => '1.5rem'],
                                'segments' => [
                                    // Reference: $sunCoreDescriptionBlock[$sunSign]['screen2']['segments'][1]
                                    // Second segment: "As an [SUN_SIGN] Sun, you're bold, independent..."
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'sunCoreDescriptionBlock',
                                            'key' => '[SUN_SIGN]',
                                            'path' => ['screen6', 'segments'],
                                            'index' => 2, // Get second segment
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'screenId' => 'screen-7',
                'subtitle' => [
                    'id' => 'subtitle-7',
                    'position' => 'center',
                    'layout' => [
                        'type' => 'hero',
                        'sections' => [
                            [
                                'id' => 'section-title',
                                'position' => 'top',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['top' => '1.5rem'],
                                'segments' => [
                                    // Reference: $sunCoreDescriptionBlock[$sunSign]['screen3']['segments'][0]
                                    // First segment
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'sunCoreDescriptionBlock',
                                            'key' => '[SUN_SIGN]',
                                            'path' => ['screen7', 'segments'],
                                            'index' => 0, // Get first segment
                                        ],
                                    ],
                                    // Reference: $sunCoreDescriptionBlock[$sunSign]['screen3']['segments'][1]
                                    // Second segment
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'sunCoreDescriptionBlock',
                                            'key' => '[SUN_SIGN]',
                                            'path' => ['screen7', 'segments'],
                                            'index' => 1, // Get second segment
                                        ],
                                    ],
                                ],
                            ],
                            [
                                'id' => 'section-chart-image',
                                'position' => 'center',
                                'alignment' => 'center',
                                'sectionType' => 'image',
                                'imageUrl' => '[CHART_IMAGE]',
                                'margin' => ['top' => '3rem'],
                                'imageStyle' => [
                                    'width' => '462px',
                                    'height' => '462px',
                                    'maxWidth' => '90vw',
                                    'borderRadius' => '0.5rem',
                                ],
                            ],
                            [
                                'id' => 'section-description',
                                'position' => 'bottom',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['bottom' => '1.5rem'],
                                'segments' => [
                                    // Reference: $sunCoreDescriptionBlock[$sunSign]['screen2']['segments'][1]
                                    // Second segment: "As an [SUN_SIGN] Sun, you're bold, independent..."
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'sunCoreDescriptionBlock',
                                            'key' => '[SUN_SIGN]',
                                            'path' => ['screen7', 'segments'],
                                            'index' => 2, // Get second segment
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ],
    'scene3-rising-sign' => [
        'screens' => [
            // Screen 1: From RISING_CORE_DESCRIPTION_BLOCK[rising_sign]['screen1']
            [
                'screenId' => 'screen-1',
                'subtitle' => [
                    'id' => 'subtitle-1',
                    'position' => 'center',
                    'layout' => [
                        'type' => 'hero',
                        'sections' => [
                            [
                                'id' => 'section-title',
                                'position' => 'top',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['top' => '1.5rem'],
                                'segments' => [
                                    [
                                        'text' => "Now, [NAME], your Sun sign reveals your core identity.\n",
                                        'style' => $fontStyles['yellowBig'],
                                    ],
                                    [
                                        'text' => "But there's another piece most people overlook – your Rising sign.",
                                        'style' => $fontStyles['normal'],
                                    ],
                                ],
                            ],
                            [
                                'id' => 'section-chart-image',
                                'position' => 'center',
                                'alignment' => 'center',
                                'sectionType' => 'image',
                                'imageUrl' => '[CHART_IMAGE]',
                                'margin' => ['top' => '3rem'],
                                'imageStyle' => [
                                    'width' => '462px',
                                    'height' => '462px',
                                    'maxWidth' => '90vw',
                                    'borderRadius' => '0.5rem',
                                ],
                            ],
                            [
                                'id' => 'section-description',
                                'position' => 'bottom',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['bottom' => '1.5rem'],
                                'segments' => [
                                    [
                                        'text' => "Your Rising sign is calculated from your exact birth time and location.\n",
                                        'style' => $fontStyles['italic'],
                                    ],
                                    [
                                        'text' => "It determines how you move through the world and the energy others perceive before you even speak.",
                                        'style' => $fontStyles['italic'],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            // Screen 2: Rising sign identification
            [
                'screenId' => 'screen-2',
                'subtitle' => [
                    'id' => 'subtitle-2',
                    'position' => 'center',
                    'layout' => [
                        'type' => 'hero',
                        'sections' => [
                            [
                                'id' => 'section-title',
                                'position' => 'top',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['top' => '1.5rem'],
                                'segments' => [
                                    [
                                        'text' => "Based on your [TOB] in [COB], your Rising sign is [RISING_SIGN].\n",
                                        'style' => $fontStyles['yellowBig'],
                                    ],
                                ],
                            ],
                            [
                                'id' => 'section-chart-image',
                                'position' => 'center',
                                'alignment' => 'center',
                                'sectionType' => 'image',
                                'imageUrl' => '[CHART_IMAGE]',
                                'margin' => ['top' => '3rem'],
                                'imageStyle' => [
                                    'width' => '462px',
                                    'height' => '462px',
                                    'maxWidth' => '90vw',
                                    'borderRadius' => '0.5rem',
                                ],
                            ],
                            [
                                'id' => 'section-description',
                                'position' => 'bottom',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['bottom' => '1.5rem'],
                                'segments' => [
                                    [
                                        'text' => "This gives you a mental quickness that people notice immediately.",
                                        'style' => $fontStyles['italic'],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            // Screen 3: From RISING_CORE_DESCRIPTION_BLOCK[rising_sign]['screen2']
            [
                'screenId' => 'screen-3',
                'subtitle' => [
                    'id' => 'subtitle-3',
                    'position' => 'center',
                    'layout' => [
                        'type' => 'hero',
                        'sections' => [
                            [
                                'id' => 'section-title',
                                'position' => 'top',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['top' => '1.5rem'],
                                'segments' => [
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'risingCoreDescriptionBlock',
                                            'key' => '[RISING_SIGN]',
                                            'path' => ['screen3', 'segments'],
                                            'index' => 0,
                                        ],
                                    ],
                                ],
                            ],
                            [
                                'id' => 'section-chart-image',
                                'position' => 'center',
                                'alignment' => 'center',
                                'sectionType' => 'image',
                                'imageUrl' => '[CHART_IMAGE]',
                                'margin' => ['top' => '3rem'],
                                'imageStyle' => [
                                    'width' => '462px',
                                    'height' => '462px',
                                    'maxWidth' => '90vw',
                                    'borderRadius' => '0.5rem',
                                ],
                            ],
                            [
                                'id' => 'section-description',
                                'position' => 'bottom',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['bottom' => '1.5rem'],
                                'segments' => [
                                    // Reference: $risingCoreDescriptionBlock[$sunSign]['screen2']['segments'][1]
                                    // Second segment: "As an [RISING_SIGN] Sun, you're bold, independent..."
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'risingCoreDescriptionBlock',
                                            'key' => '[RISING_SIGN]',
                                            'path' => ['screen3', 'segments'],
                                            'index' => 1, // Get second segment
                                        ],
                                    ],
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'risingCoreDescriptionBlock',
                                            'key' => '[RISING_SIGN]',
                                            'path' => ['screen3', 'segments'],
                                            'index' => 2, // Get second segment
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            // Screen 4: From RISING_CORE_DESCRIPTION_BLOCK[rising_sign]['screen3']
            [
                'screenId' => 'screen-4',
                'subtitle' => [
                    'id' => 'subtitle-4',
                    'position' => 'center',
                    'layout' => [
                        'type' => 'hero',
                        'sections' => [
                            [
                                'id' => 'section-title',
                                'position' => 'top',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['top' => '1.5rem'],
                                'segments' => [
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'risingCoreDescriptionBlock',
                                            'key' => '[RISING_SIGN]',
                                            'path' => ['screen4', 'segments'],
                                            'index' => 0,
                                        ],
                                    ],
                                ],
                            ],
                            [
                                'id' => 'section-chart-image',
                                'position' => 'center',
                                'alignment' => 'center',
                                'sectionType' => 'image',
                                'imageUrl' => '[CHART_IMAGE]',
                                'margin' => ['top' => '3rem'],
                                'imageStyle' => [
                                    'width' => '462px',
                                    'height' => '462px',
                                    'maxWidth' => '90vw',
                                    'borderRadius' => '0.5rem',
                                ],
                            ],
                            [
                                'id' => 'section-description',
                                'position' => 'bottom',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['bottom' => '1.5rem'],
                                'segments' => [
                                    // Reference: $risingCoreDescriptionBlock[$sunSign]['screen2']['segments'][1]
                                    // Second segment: "As an [RISING_SIGN] Sun, you're bold, independent..."
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'risingCoreDescriptionBlock',
                                            'key' => '[RISING_SIGN]',
                                            'path' => ['screen4', 'segments'],
                                            'index' => 1, // Get second segment
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            // Screen 5: Strengths can become exhausting
            [
                'screenId' => 'screen-5',
                'subtitle' => [
                    'id' => 'subtitle-5',
                    'position' => 'center',
                    'layout' => [
                        'type' => 'hero',
                        'sections' => [
                            [
                                'id' => 'section-title',
                                'position' => 'top',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['top' => '1.5rem'],
                                'segments' => [
                                    [
                                        'text' => "strengths can become exhausting when you're not conscious of how much energy they require.\n",
                                        'style' => $fontStyles['yellowBig'],
                                    ],
                                    [
                                        'text' => "But here's what matters for you specifically, [NAME].",
                                        'style' => $fontStyles['normal'],
                                    ],
                                ],
                            ],
                            [
                                'id' => 'section-chart-image',
                                'position' => 'center',
                                'alignment' => 'center',
                                'sectionType' => 'image',
                                'imageUrl' => '[CHART_IMAGE]',
                                'margin' => ['top' => '3rem'],
                                'imageStyle' => [
                                    'width' => '462px',
                                    'height' => '462px',
                                    'maxWidth' => '90vw',
                                    'borderRadius' => '0.5rem',
                                ],
                            ],
                            [
                                'id' => 'section-description',
                                'position' => 'bottom',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['bottom' => '1.5rem'],
                                'segments' => [
                                    // Reference: $sunsignbridge[$sunSign]['screen2']['segments'][1]
                                    // Second segment: "As an [RISING_SIGN] Sun, you're bold, independent..."
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'sunSignBridge',
                                            'key' => '[SUN_SIGN]',
                                            'path' => ['screen5', 'segments'],
                                            'index' => 0, // Get second segment
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            // Screen 6: RISING_SUN_FUSION - auto-calculated from Sun element × Rising element
            [
                'screenId' => 'screen-6',
                'subtitle' => [
                    'id' => 'subtitle-6',
                    'position' => 'center',
                    'layout' => [
                        'type' => 'hero',
                        'sections' => [
                            [
                                'id' => 'section-title',
                                'position' => 'top',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['top' => '1.5rem'],
                                'segments' => [
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'risingSunFusion',
                                            'key' => '[FUSION_KEY]',
                                            'path' => ['screen6', 'segments'],
                                            'index' => 0,
                                        ],
                                    ],
                                ],
                            ],
                            [
                                'id' => 'section-chart-image',
                                'position' => 'center',
                                'alignment' => 'center',
                                'sectionType' => 'image',
                                'imageUrl' => '[CHART_IMAGE]',
                                'margin' => ['top' => '3rem'],
                                'imageStyle' => [
                                    'width' => '462px',
                                    'height' => '462px',
                                    'maxWidth' => '90vw',
                                    'borderRadius' => '0.5rem',
                                ],
                            ],
                            [
                                'id' => 'section-description',
                                'position' => 'bottom',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['bottom' => '1.5rem'],
                                'segments' => [
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'risingSunFusion',
                                            'key' => '[FUSION_KEY]',
                                            'path' => ['screen6', 'segments'],
                                            'index' => 1,
                                        ],
                                    ],
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'risingSunFusion',
                                            'key' => '[FUSION_KEY]',
                                            'path' => ['screen6', 'segments'],
                                            'index' => 2,
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            // Screen 7: This combination shapes...
            [
                'screenId' => 'screen-7',
                'subtitle' => [
                    'id' => 'subtitle-7',
                    'position' => 'center',
                    'layout' => [
                        'type' => 'hero',
                        'sections' => [
                            [
                                'id' => 'section-title',
                                'position' => 'top',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['top' => '1.5rem'],
                                'segments' => [
                                    [
                                        'text' => "This combination shapes how you initiate experiences, relate to others, and navigate the world before you consciously think about it.",
                                        'style' => $fontStyles['yellowBig'],
                                    ],
                                ],
                            ],
                            [
                                'id' => 'section-chart-image',
                                'position' => 'center',
                                'alignment' => 'center',
                                'sectionType' => 'image',
                                'imageUrl' => '[CHART_IMAGE]',
                                'margin' => ['top' => '3rem'],
                                'imageStyle' => [
                                    'width' => '462px',
                                    'height' => '462px',
                                    'maxWidth' => '90vw',
                                    'borderRadius' => '0.5rem',
                                ],
                            ],
                            [
                                'id' => 'section-title',
                                'position' => 'bottom',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['bottom' => '1.5rem'],
                                'segments' => [
                                    [
                                        'text' => "That pattern becomes even clearer when we look at your Moon placement.",
                                        'style' => $fontStyles['italic'],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ],
    'scene4-moon-sign' => [
        'screens' => [
            // Screen 1: From MOON_CORE_DESCRIPTION_BLOCK[MOON_SIGN]['screen1']
            [
                'screenId' => 'screen-1',
                'subtitle' => [
                    'id' => 'subtitle-1',
                    'position' => 'center',
                    'layout' => [
                        'type' => 'hero',
                        'sections' => [
                            [
                                'id' => 'section-title',
                                'position' => 'top',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['top' => '1.5rem'],
                                'segments' => [
                                    // Reference: $sunCoreDescriptionBlock[$sunSign]['screen1']['segments']
                                    // Will be resolved with user's sun sign during personalization
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'moonCoreDescriptionBlock',
                                            'key' => '[MOON_SIGN]',
                                            'path' => ['screen1', 'segments'],
                                            'index' => 0, // Get first segment
                                        ],
                                    ],
                                ],
                            ],
                            [
                                'id' => 'section-chart-image',
                                'position' => 'center',
                                'alignment' => 'center',
                                'sectionType' => 'image',
                                'imageUrl' => '[CHART_IMAGE]',
                                'margin' => ['top' => '3rem'],
                                'imageStyle' => [
                                    'width' => '462px',
                                    'height' => '462px',
                                    'maxWidth' => '90vw',
                                    'borderRadius' => '0.5rem',
                                ],
                            ],
                            [
                                'id' => 'section-description',
                                'position' => 'bottom',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['bottom' => '1.5rem'],
                                'segments' => [
                                    // Reference: $moonCoreDescriptionBlock[$sunSign]['screen2']['segments'][1]
                                    // Second segment: "As an [MOON_SIGN] Sun, you're bold, independent..."
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'moonCoreDescriptionBlock',
                                            'key' => '[MOON_SIGN]',
                                            'path' => ['screen1', 'segments'],
                                            'index' => 1, // Get second segment
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            // Screen 2: From MOON_CORE_DESCRIPTION_BLOCK[MOON_SIGN]['screen2']
            [
                'screenId' => 'screen-2',
                'subtitle' => [
                    'id' => 'subtitle-2',
                    'position' => 'center',
                    'layout' => [
                        'type' => 'hero',
                        'sections' => [
                            [
                                'id' => 'section-title',
                                'position' => 'top',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['top' => '1.5rem'],
                                'segments' => [
                                    // Reference: $moonCoreDescriptionBlock[$sunSign]['screen2']['segments'][0]
                                    // First segment: "On [DATE], at [TIME], in your location, your Sun was in [MOON_SIGN]."
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'moonCoreDescriptionBlock',
                                            'key' => '[MOON_SIGN]',
                                            'path' => ['screen2', 'segments'],
                                            'index' => 0, // Get first segment
                                        ],
                                    ],
                                ],
                            ],
                            [
                                'id' => 'section-chart-image',
                                'position' => 'center',
                                'alignment' => 'center',
                                'sectionType' => 'image',
                                'imageUrl' => '[CHART_IMAGE]',
                                'margin' => ['top' => '3rem'],
                                'imageStyle' => [
                                    'width' => '462px',
                                    'height' => '462px',
                                    'maxWidth' => '90vw',
                                    'borderRadius' => '0.5rem',
                                ],
                            ],
                            [
                                'id' => 'section-description',
                                'position' => 'bottom',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['bottom' => '1.5rem'],
                                'segments' => [
                                    // Reference: $moonCoreDescriptionBlock[$sunSign]['screen2']['segments'][1]
                                    // Second segment: "As an [MOON_SIGN] Sun, you're bold, independent..."
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'moonCoreDescriptionBlock',
                                            'key' => '[MOON_SIGN]',
                                            'path' => ['screen2', 'segments'],
                                            'index' => 1, // Get second segment
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            // Screen 3: From MOON_CORE_DESCRIPTION_BLOCK[MOON_SIGN]['screen3']
            [
                'screenId' => 'screen-3',
                'subtitle' => [
                    'id' => 'subtitle-3',
                    'position' => 'center',
                    'layout' => [
                        'type' => 'hero',
                        'sections' => [
                            [
                                'id' => 'section-title',
                                'position' => 'top',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['top' => '1.5rem'],
                                'segments' => [
                                    // Reference: $moonCoreDescriptionBlock[$sunSign]['screen3']['segments'][0]
                                    // First segment
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'moonCoreDescriptionBlock',
                                            'key' => '[MOON_SIGN]',
                                            'path' => ['screen3', 'segments'],
                                            'index' => 0, // Get first segment
                                        ],
                                    ],
                                ],
                            ],
                            [
                                'id' => 'section-chart-image',
                                'position' => 'center',
                                'alignment' => 'center',
                                'sectionType' => 'image',
                                'imageUrl' => '[CHART_IMAGE]',
                                'margin' => ['top' => '3rem'],
                                'imageStyle' => [
                                    'width' => '462px',
                                    'height' => '462px',
                                    'maxWidth' => '90vw',
                                    'borderRadius' => '0.5rem',
                                ],
                            ],
                            [
                                'id' => 'section-description',
                                'position' => 'bottom',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['bottom' => '1.5rem'],
                                'segments' => [
                                    // Reference: $moonCoreDescriptionBlock[$sunSign]['screen2']['segments'][1]
                                    // Second segment: "As an [MOON_SIGN] Sun, you're bold, independent..."
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'moonCoreDescriptionBlock',
                                            'key' => '[MOON_SIGN]',
                                            'path' => ['screen3', 'segments'],
                                            'index' => 1, // Get second segment
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            // Screen 4: From MOON_CORE_DESCRIPTION_BLOCK[MOON_SIGN]['screen4']
            [
                'screenId' => 'screen-4',
                'subtitle' => [
                    'id' => 'subtitle-4',
                    'position' => 'center',
                    'layout' => [
                        'type' => 'hero',
                        'sections' => [
                            [
                                'id' => 'section-title',
                                'position' => 'top',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['top' => '1.5rem'],
                                'segments' => [
                                    // Reference: $moonCoreDescriptionBlock[$sunSign]['screen3']['segments'][0]
                                    // First segment
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'moonCoreDescriptionBlock',
                                            'key' => '[MOON_SIGN]',
                                            'path' => ['screen4', 'segments'],
                                            'index' => 0, // Get first segment
                                        ],
                                    ],
                                ],
                            ],
                            [
                                'id' => 'section-chart-image',
                                'position' => 'center',
                                'alignment' => 'center',
                                'sectionType' => 'image',
                                'imageUrl' => '[CHART_IMAGE]',
                                'margin' => ['top' => '3rem'],
                                'imageStyle' => [
                                    'width' => '462px',
                                    'height' => '462px',
                                    'maxWidth' => '90vw',
                                    'borderRadius' => '0.5rem',
                                ],
                            ],
                            [
                                'id' => 'section-description',
                                'position' => 'bottom',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['bottom' => '1.5rem'],
                                'segments' => [
                                    // Reference: $moonCoreDescriptionBlock[$sunSign]['screen2']['segments'][1]
                                    // Second segment: "As an [MOON_SIGN] Sun, you're bold, independent..."
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'moonCoreDescriptionBlock',
                                            'key' => '[MOON_SIGN]',
                                            'path' => ['screen4', 'segments'],
                                            'index' => 1, // Get second segment
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            // Screen 5: From MOON_CORE_DESCRIPTION_BLOCK[MOON_SIGN]['screen5']
            [
                'screenId' => 'screen-5',
                'subtitle' => [
                    'id' => 'subtitle-5',
                    'position' => 'center',
                    'layout' => [
                        'type' => 'hero',
                        'sections' => [
                            [
                                'id' => 'section-title',
                                'position' => 'top',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['top' => '1.5rem'],
                                'segments' => [
                                    // Reference: $moonCoreDescriptionBlock[$sunSign]['screen3']['segments'][0]
                                    // First segment
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'moonCoreDescriptionBlock',
                                            'key' => '[MOON_SIGN]',
                                            'path' => ['screen5', 'segments'],
                                            'index' => 0, // Get first segment
                                        ],
                                    ],
                                ],
                            ],
                            [
                                'id' => 'section-chart-image',
                                'position' => 'center',
                                'alignment' => 'center',
                                'sectionType' => 'image',
                                'imageUrl' => '[CHART_IMAGE]',
                                'margin' => ['top' => '3rem'],
                                'imageStyle' => [
                                    'width' => '462px',
                                    'height' => '462px',
                                    'maxWidth' => '90vw',
                                    'borderRadius' => '0.5rem',
                                ],
                            ],
                            [
                                'id' => 'section-description',
                                'position' => 'bottom',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['bottom' => '1.5rem'],
                                'segments' => [
                                    // Reference: $moonCoreDescriptionBlock[$sunSign]['screen2']['segments'][1]
                                    // Second segment: "As an [MOON_SIGN] Sun, you're bold, independent..."
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'moonCoreDescriptionBlock',
                                            'key' => '[MOON_SIGN]',
                                            'path' => ['screen5', 'segments'],
                                            'index' => 1, // Get second segment
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'screenId' => 'screen-6',
                'subtitle' => [
                    'id' => 'subtitle-6',
                    'position' => 'center',
                    'layout' => [
                        'type' => 'hero',
                        'sections' => [
                            [
                                'id' => 'section-title',
                                'position' => 'top',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['top' => '1.5rem'],
                                'segments' => [
                                    // Reference: $moonCoreDescriptionBlock[$sunSign]['screen3']['segments'][0]
                                    // First segment
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'moonCoreDescriptionBlock',
                                            'key' => '[MOON_SIGN]',
                                            'path' => ['screen6', 'segments'],
                                            'index' => 0, // Get first segment
                                        ],
                                    ],
                                ],
                            ],
                            [
                                'id' => 'section-chart-image',
                                'position' => 'center',
                                'alignment' => 'center',
                                'sectionType' => 'image',
                                'imageUrl' => '[CHART_IMAGE]',
                                'margin' => ['top' => '3rem'],
                                'imageStyle' => [
                                    'width' => '462px',
                                    'height' => '462px',
                                    'maxWidth' => '90vw',
                                    'borderRadius' => '0.5rem',
                                ],
                            ],
                            [
                                'id' => 'section-description',
                                'position' => 'bottom',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['bottom' => '1.5rem'],
                                'segments' => [
                                    // Reference: $moonCoreDescriptionBlock[$sunSign]['screen2']['segments'][1]
                                    // Second segment: "As an [MOON_SIGN] Sun, you're bold, independent..."
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'moonCoreDescriptionBlock',
                                            'key' => '[MOON_SIGN]',
                                            'path' => ['screen6', 'segments'],
                                            'index' => 1, // Get second segment
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ],
    'scene5-concern' => [
        'screens' => [
            // Screen 1: CONCERN_FOCUS → [CONCERN] → screen1 (Introduction)
            [
                'screenId' => 'screen-1',
                'subtitle' => [
                    'id' => 'subtitle-concern-1',
                    'position' => 'center',
                    'layout' => [
                        'type' => 'hero',
                        'sections' => [
                            [
                                'id' => 'section-title',
                                'position' => 'top',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['top' => '1.5rem'],
                                'segments' => [
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'concernFocus',
                                            'key' => '[CONCERN]',
                                            'path' => ['screen1', 'segments'],
                                            'index' => 0,
                                        ],
                                    ],
                                ],
                            ],
                            [
                                'id' => 'section-chart-image',
                                'position' => 'center',
                                'alignment' => 'center',
                                'sectionType' => 'image',
                                'imageUrl' => '[CHART_IMAGE]',
                                'margin' => ['top' => '3rem'],
                                'imageStyle' => [
                                    'width' => '462px',
                                    'height' => '462px',
                                    'maxWidth' => '90vw',
                                    'borderRadius' => '0.5rem',
                                ],
                            ],
                            [
                                'id' => 'section-description',
                                'position' => 'bottom',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['bottom' => '1.5rem'],
                                'segments' => [
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'concernFocus',
                                            'key' => '[CONCERN]',
                                            'path' => ['screen1', 'segments'],
                                            'index' => 1,
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            // Screen 2: CONCERN_FOCUS → [CONCERN] → screen2 (Why it matters)
            [
                'screenId' => 'screen-2',
                'subtitle' => [
                    'id' => 'subtitle-concern-2',
                    'position' => 'center',
                    'layout' => [
                        'type' => 'hero',
                        'sections' => [
                            [
                                'id' => 'section-title',
                                'position' => 'top',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['top' => '1.5rem'],
                                'segments' => [
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'concernFocus',
                                            'key' => '[CONCERN]',
                                            'path' => ['screen2', 'segments'],
                                            'index' => 0,
                                        ],
                                    ],
                                ],
                            ],
                            [
                                'id' => 'section-chart-image',
                                'position' => 'center',
                                'alignment' => 'center',
                                'sectionType' => 'image',
                                'imageUrl' => '[CHART_IMAGE]',
                                'margin' => ['top' => '3rem'],
                                'imageStyle' => [
                                    'width' => '462px',
                                    'height' => '462px',
                                    'maxWidth' => '90vw',
                                    'borderRadius' => '0.5rem',
                                ],
                            ],
                            [
                                'id' => 'section-description',
                                'position' => 'bottom',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['bottom' => '1.5rem'],
                                'segments' => [
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'concernFocus',
                                            'key' => '[CONCERN]',
                                            'path' => ['screen2', 'segments'],
                                            'index' => 1,
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            // Screen 3: CONCERN_SUN_BLOCK → [CONCERN] → [SUN_SIGN] → screen1 (SUN PSYCHOLOGY BLOCK - Part 1)
            [
                'screenId' => 'screen-3',
                'subtitle' => [
                    'id' => 'subtitle-concern-sun-1',
                    'position' => 'center',
                    'layout' => [
                        'type' => 'hero',
                        'sections' => [
                            [
                                'id' => 'section-title',
                                'position' => 'top',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['top' => '1.5rem'],
                                'segments' => [
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'concernSunBlock',
                                            'key' => '[CONCERN]',
                                            'path' => ['[SUN_SIGN]', 'screen1', 'segments'],
                                            'index' => 0,
                                        ],
                                    ],
                                ],
                            ],
                            [
                                'id' => 'section-chart-image',
                                'position' => 'center',
                                'alignment' => 'center',
                                'sectionType' => 'image',
                                'imageUrl' => '[CHART_IMAGE]',
                                'margin' => ['top' => '3rem'],
                                'imageStyle' => [
                                    'width' => '462px',
                                    'height' => '462px',
                                    'maxWidth' => '90vw',
                                    'borderRadius' => '0.5rem',
                                ],
                            ],
                            [
                                'id' => 'section-description',
                                'position' => 'bottom',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['bottom' => '1.5rem'],
                                'segments' => [
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'concernSunBlock',
                                            'key' => '[CONCERN]',
                                            'path' => ['[SUN_SIGN]', 'screen1', 'segments'],
                                            'index' => 1,
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            // Screen 4: CONCERN_SUN_BLOCK → [CONCERN] → [SUN_SIGN] → screen2 (SUN PSYCHOLOGY BLOCK - Part 2)
            [
                'screenId' => 'screen-4',
                'subtitle' => [
                    'id' => 'subtitle-concern-sun-2',
                    'position' => 'center',
                    'layout' => [
                        'type' => 'hero',
                        'sections' => [
                            [
                                'id' => 'section-title',
                                'position' => 'top',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['top' => '1.5rem'],
                                'segments' => [
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'concernSunBlock',
                                            'key' => '[CONCERN]',
                                            'path' => ['[SUN_SIGN]', 'screen2', 'segments'],
                                            'index' => 0,
                                        ],
                                    ],
                                ],
                            ],
                            [
                                'id' => 'section-chart-image',
                                'position' => 'center',
                                'alignment' => 'center',
                                'sectionType' => 'image',
                                'imageUrl' => '[CHART_IMAGE]',
                                'margin' => ['top' => '3rem'],
                                'imageStyle' => [
                                    'width' => '462px',
                                    'height' => '462px',
                                    'maxWidth' => '90vw',
                                    'borderRadius' => '0.5rem',
                                ],
                            ],
                            [
                                'id' => 'section-description',
                                'position' => 'bottom',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['bottom' => '1.5rem'],
                                'segments' => [
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'concernSunBlock',
                                            'key' => '[CONCERN]',
                                            'path' => ['[SUN_SIGN]', 'screen2', 'segments'],
                                            'index' => 1,
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            // Screen 5: CONCERN_FOCUS → [CONCERN] → screen3 (Bridge: "tension isn't just mental – it's emotional")
            [
                'screenId' => 'screen-5',
                'subtitle' => [
                    'id' => 'subtitle-concern-bridge-moon',
                    'position' => 'center',
                    'layout' => [
                        'type' => 'hero',
                        'sections' => [
                            [
                                'id' => 'section-title',
                                'position' => 'top',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['top' => '1.5rem'],
                                'segments' => [
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'concernFocus',
                                            'key' => '[CONCERN]',
                                            'path' => ['screen3', 'segments'],
                                            'index' => 0,
                                        ],
                                    ],
                                ],
                            ],
                            [
                                'id' => 'section-chart-image',
                                'position' => 'center',
                                'alignment' => 'center',
                                'sectionType' => 'image',
                                'imageUrl' => '[CHART_IMAGE]',
                                'margin' => ['top' => '3rem'],
                                'imageStyle' => [
                                    'width' => '462px',
                                    'height' => '462px',
                                    'maxWidth' => '90vw',
                                    'borderRadius' => '0.5rem',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            // Screen 6: CONCERN_MOON_BLOCK → [CONCERN] → [MOON_ELEMENT] → screen1 (MOON ELEMENT RESPONSE LINE)
            [
                'screenId' => 'screen-6',
                'subtitle' => [
                    'id' => 'subtitle-concern-moon',
                    'position' => 'center',
                    'layout' => [
                        'type' => 'hero',
                        'sections' => [
                            [
                                'id' => 'section-title',
                                'position' => 'top',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['top' => '1.5rem'],
                                'segments' => [
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'concernMoonBlock',
                                            'key' => '[CONCERN]',
                                            'path' => ['[MOON_ELEMENT]', 'screen1', 'segments'],
                                            'index' => 0,
                                        ],
                                    ],
                                ],
                            ],
                            [
                                'id' => 'section-chart-image',
                                'position' => 'center',
                                'alignment' => 'center',
                                'sectionType' => 'image',
                                'imageUrl' => '[CHART_IMAGE]',
                                'margin' => ['top' => '3rem'],
                                'imageStyle' => [
                                    'width' => '462px',
                                    'height' => '462px',
                                    'maxWidth' => '90vw',
                                    'borderRadius' => '0.5rem',
                                ],
                            ],
                            [
                                'id' => 'section-description',
                                'position' => 'bottom',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['bottom' => '1.5rem'],
                                'segments' => [
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'concernMoonBlock',
                                            'key' => '[CONCERN]',
                                            'path' => ['[MOON_ELEMENT]', 'screen1', 'segments'],
                                            'index' => 1,
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            // Screen 7: CONCERN_FOCUS → [CONCERN] → screen4 (Emotional response after MOON)
            [
                'screenId' => 'screen-7',
                'subtitle' => [
                    'id' => 'subtitle-concern-response',
                    'position' => 'center',
                    'layout' => [
                        'type' => 'hero',
                        'sections' => [
                            [
                                'id' => 'section-title',
                                'position' => 'top',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['top' => '1.5rem'],
                                'segments' => [
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'concernFocus',
                                            'key' => '[CONCERN]',
                                            'path' => ['screen4', 'segments'],
                                            'index' => 0,
                                        ],
                                    ],
                                ],
                            ],
                            [
                                'id' => 'section-chart-image',
                                'position' => 'center',
                                'alignment' => 'center',
                                'sectionType' => 'image',
                                'imageUrl' => '[CHART_IMAGE]',
                                'margin' => ['top' => '3rem'],
                                'imageStyle' => [
                                    'width' => '462px',
                                    'height' => '462px',
                                    'maxWidth' => '90vw',
                                    'borderRadius' => '0.5rem',
                                ],
                            ],
                            [
                                'id' => 'section-description',
                                'position' => 'bottom',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['bottom' => '1.5rem'],
                                'segments' => [
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'concernFocus',
                                            'key' => '[CONCERN]',
                                            'path' => ['screen4', 'segments'],
                                            'index' => 1,
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            // Screen 8: CONCERN_FOCUS → [CONCERN] → screen5 (Deeper patterns / other placements)
            [
                'screenId' => 'screen-8',
                'subtitle' => [
                    'id' => 'subtitle-concern-deeper',
                    'position' => 'center',
                    'layout' => [
                        'type' => 'hero',
                        'sections' => [
                            [
                                'id' => 'section-title',
                                'position' => 'top',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['top' => '1.5rem'],
                                'segments' => [
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'concernFocus',
                                            'key' => '[CONCERN]',
                                            'path' => ['screen5', 'segments'],
                                            'index' => 0,
                                        ],
                                    ],
                                ],
                            ],
                            [
                                'id' => 'section-chart-image',
                                'position' => 'center',
                                'alignment' => 'center',
                                'sectionType' => 'image',
                                'imageUrl' => '[CHART_IMAGE]',
                                'margin' => ['top' => '3rem'],
                                'imageStyle' => [
                                    'width' => '462px',
                                    'height' => '462px',
                                    'maxWidth' => '90vw',
                                    'borderRadius' => '0.5rem',
                                ],
                            ],
                            [
                                'id' => 'section-description',
                                'position' => 'bottom',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['bottom' => '1.5rem'],
                                'segments' => [
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'concernFocus',
                                            'key' => '[CONCERN]',
                                            'path' => ['screen5', 'segments'],
                                            'index' => 1,
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            // Screen 9: CONCERN_FOCUS → [CONCERN] → screen6 (Surprise element)
            [
                'screenId' => 'screen-9',
                'subtitle' => [
                    'id' => 'subtitle-concern-surprise',
                    'position' => 'center',
                    'layout' => [
                        'type' => 'hero',
                        'sections' => [
                            [
                                'id' => 'section-title',
                                'position' => 'top',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['top' => '1.5rem'],
                                'segments' => [
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'concernFocus',
                                            'key' => '[CONCERN]',
                                            'path' => ['screen6', 'segments'],
                                            'index' => 0,
                                        ],
                                    ],
                                ],
                            ],
                            [
                                'id' => 'section-chart-image',
                                'position' => 'center',
                                'alignment' => 'center',
                                'sectionType' => 'image',
                                'imageUrl' => '[CHART_IMAGE]',
                                'margin' => ['top' => '3rem'],
                                'imageStyle' => [
                                    'width' => '462px',
                                    'height' => '462px',
                                    'maxWidth' => '90vw',
                                    'borderRadius' => '0.5rem',
                                ],
                            ],
                            [
                                'id' => 'section-description',
                                'position' => 'bottom',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['bottom' => '1.5rem'],
                                'segments' => [
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'concernFocus',
                                            'key' => '[CONCERN]',
                                            'path' => ['screen6', 'segments'],
                                            'index' => 1,
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            // Screen 10: CONCERN_FOCUS → [CONCERN] → screen7 (Evidence / hints)
            [
                'screenId' => 'screen-10',
                'subtitle' => [
                    'id' => 'subtitle-concern-hints',
                    'position' => 'center',
                    'layout' => [
                        'type' => 'hero',
                        'sections' => [
                            [
                                'id' => 'section-title',
                                'position' => 'top',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['top' => '1.5rem'],
                                'segments' => [
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'concernFocus',
                                            'key' => '[CONCERN]',
                                            'path' => ['screen7', 'segments'],
                                            'index' => 0,
                                        ],
                                    ],
                                ],
                            ],
                            [
                                'id' => 'section-chart-image',
                                'position' => 'center',
                                'alignment' => 'center',
                                'sectionType' => 'image',
                                'imageUrl' => '[CHART_IMAGE]',
                                'margin' => ['top' => '3rem'],
                                'imageStyle' => [
                                    'width' => '462px',
                                    'height' => '462px',
                                    'maxWidth' => '90vw',
                                    'borderRadius' => '0.5rem',
                                ],
                            ],
                            [
                                'id' => 'section-description',
                                'position' => 'bottom',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['bottom' => '1.5rem'],
                                'segments' => [
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'concernFocus',
                                            'key' => '[CONCERN]',
                                            'path' => ['screen7', 'segments'],
                                            'index' => 1,
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            // Screen 11: CONCERN_FOCUS → [CONCERN] → screen8 (Closing)
            [
                'screenId' => 'screen-11',
                'subtitle' => [
                    'id' => 'subtitle-concern-closing',
                    'position' => 'center',
                    'layout' => [
                        'type' => 'hero',
                        'sections' => [
                            [
                                'id' => 'section-title',
                                'position' => 'top',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['top' => '1.5rem'],
                                'segments' => [
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'concernFocus',
                                            'key' => '[CONCERN]',
                                            'path' => ['screen8', 'segments'],
                                            'index' => 0,
                                        ],
                                    ],
                                ],
                            ],
                            [
                                'id' => 'section-chart-image',
                                'position' => 'center',
                                'alignment' => 'center',
                                'sectionType' => 'image',
                                'imageUrl' => '[CHART_IMAGE]',
                                'margin' => ['top' => '3rem'],
                                'imageStyle' => [
                                    'width' => '462px',
                                    'height' => '462px',
                                    'maxWidth' => '90vw',
                                    'borderRadius' => '0.5rem',
                                ],
                            ],
                            [
                                'id' => 'section-description',
                                'position' => 'bottom',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['bottom' => '1.5rem'],
                                'segments' => [
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'concernFocus',
                                            'key' => '[CONCERN]',
                                            'path' => ['screen8', 'segments'],
                                            'index' => 1,
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ],
    'scene6-closing' => [
        'screens' => [
            // Screen 1: From CLOSE_CONCERN_BLOCK1[concern]
            [
                'screenId' => 'screen-1',
                'subtitle' => [
                    'id' => 'subtitle-closing-1',
                    'dynamicContent' => [
                        'type' => 'CLOSE_CONCERN_BLOCK1',
                        'key' => '[CONCERN]',
                    ],
                    'position' => 'bottom',
                ],
            ],
            // Screen 2: From CLOSE_CONCERN_BLOCK2[concern]
            [
                'screenId' => 'screen-2',
                'subtitle' => [
                    'id' => 'subtitle-closing-2',
                    'dynamicContent' => [
                        'type' => 'CLOSE_CONCERN_BLOCK2',
                        'key' => '[CONCERN]',
                    ],
                    'position' => 'bottom',
                ],
            ],
            // Screen 3: From CLOSE_CONCERN_BLOCK3[concern]
            [
                'screenId' => 'screen-3',
                'subtitle' => [
                    'id' => 'subtitle-closing-3',
                    'dynamicContent' => [
                        'type' => 'CLOSE_CONCERN_BLOCK3',
                        'key' => '[CONCERN]',
                    ],
                    'position' => 'bottom',
                ],
            ],
        ],
    ],
    // Content library reference for SubtitlePersonalizer
    '_contentLibrary' => [
        'SUN_CORE_DESCRIPTION_BLOCK' => $sunCoreDescriptionBlock,
        'SUN_SIGN_BRIDGE' => $sunSignBridge,
        'RISING_CORE_DESCRIPTION_BLOCK' => $risingCoreDescriptionBlock,
        'RISING_SUN_FUSION' => $risingSunFusion,
        'MOON_CORE_DESCRIPTION_BLOCK' => $moonCoreDescriptionBlock,
        'CONCERN_FOCUS' => $concernFocus,
        'CONCERN_SUN_BLOCK' => $concernSunBlock,
        'CONCERN_MOON_BLOCK' => $concernMoonBlock,
        'CLOSE_CONCERN_BLOCK1' => $closeConcernBlock1,
        'CLOSE_CONCERN_BLOCK2' => $closeConcernBlock2,
        'CLOSE_CONCERN_BLOCK3' => $closeConcernBlock3,
    ],
];
