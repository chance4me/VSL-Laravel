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
$closeSalesPage = require __DIR__ . '/contentLibrary/CLOSE_SALES_PAGE.php';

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
                                        'text' => "[NAME], over the last few minutes, we've explored your [SUN_SIGN], [RISING_SIGN] and your [MOON_SIGN].",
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
                        ],
                    ],
                ],
            ],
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
                                        'text' => "And you've seen how these placements connect to ",
                                        'style' => $fontStyles['yellowBig'],
                                    ],
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'closeConcernBlock1',
                                            'key' => '[CONCERN]',
                                            'path' => ['screen1', 'segments'],
                                            'index' => 0, // Get second segment
                                        ],
                                    ],
                                    [
                                        'text' => " right now.",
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
                                        'text' => "But I need to be honest with you.\nWhat we’ve explored today is only a fraction of what your chart reveals.",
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
                                        'text' => "There are hidden patterns – what astrologers call aspects – that explain why you keep repeating certain cycles in career, money, relationships, home, and health.",
                                        'style' => $fontStyles['yellowBig'],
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
                                        'text' => "These don’t show up in your Big 3… they live in your chart’s shadow zone, and they’re only revealed in the full report\nWe also haven’t looked at the powerful influence the 12 houses are having on different areas of life, ranging from personal identity and finances to relationships and career – and that’s where the real clarity comes from.\n\nThe Big 3 we covered today are the foundation – they explain your core identity, your life approach, and your emotional nature.\n\nBut your chart contains so much more that we haven't touched yet.\n\nFor someone with a [SUN_SIGN] Sun and [MOON_ELEMENT] Moon, your biggest opportunities rarely come from brute force — they come from alignment.\n\nHere's what's still hidden:",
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
                                        'text' => "Mercury – which determines how you think, communicate, and make decisions.",
                                        'style' => $fontStyles['yellowBig'],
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
                                        'text' => "This is what shows you why certain choices feel right and others create internal conflict.",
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
                                        'text' => "Venus – which reveals how you love, what you value, and how you attract resources.",
                                        'style' => $fontStyles['yellowBig'],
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
                                        'text' => "This explains your relationship patterns and why money flows the way it does for you.",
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
                                        'text' => "Mars – which shows how you take action, handle conflict, and pursue your goals.",
                                        'style' => $fontStyles['yellowBig'],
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
                                        'text' => "This is the key to understanding why you move forward in some areas and stay stuck in others.",
                                        'style' => $fontStyles['italic'],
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
                                    [
                                        'text' => "Jupiter – which governs where opportunities flow most easily and where expansion happens naturally.",
                                        'style' => $fontStyles['yellowBig'],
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
                                        'text' => "This placement alone can show you where to focus your energy for the fastest results.",
                                        'style' => $fontStyles['italic'],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'screenId' => 'screen-8',
                'subtitle' => [
                    'id' => 'subtitle-8',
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
                                        'text' => "Saturn – which reveals where you're building mastery and long-term success.",
                                        'style' => $fontStyles['yellowBig'],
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
                                        'text' => "This shows you what takes time but creates lasting stability.",
                                        'style' => $fontStyles['italic'],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'screenId' => 'screen-9',
                'subtitle' => [
                    'id' => 'subtitle-9',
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
                                        'text' => "Together, these placements form the operating system behind your decisions, relationships, and results.",
                                        'style' => $fontStyles['yellowBig'],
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
                                        'text' => "And we haven’t even explored the transformational forces shaping your creativity, love life, and how burnout may be draining your energy from within. That’s where Pluto and Neptune come in – and their message for you is powerful.\n\nEach of these planets sits in a specific area of your chart, governing everything from how you earn money to how you handle conflict to what you need from a partner. That's the level of detail your complete chart reveals.\n\nWe haven't looked at your aspect patterns yet, either – how these planets interact with each other in ways that create your unique strengths and challenges.\n\nAnd because your natal chart is your permanent blueprint, you'll be able to reference it every time life shifts – understanding why certain periods feel aligned and others feel like you're swimming upstream.",
                                        'style' => $fontStyles['italic'],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'screenId' => 'screen-10',
                'subtitle' => [
                    'id' => 'subtitle-10',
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
                                        'text' => "This is why I want to offer you your Complete Natal Chart Report.",
                                        'style' => $fontStyles['yellowBig'],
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
                                        'text' => "You'll get all ten planetary placements with detailed interpretations – not just what each planet means, but where in your life it's operating and how it shapes your decisions.\n\nYou'll see aspect patterns between your planets – the hidden connections creating tension or harmony that you've been feeling but couldn't explain.\n\nPlus your relationship patterns, career direction, financial tendencies, and your life purpose – all mapped through your unique planetary placements.\n\nIt's a comprehensive fifty-plus page personalized PDF delivered to you within minutes, filled with insights about yourself you've never known until now.\n\nNow, a professional astrologer would typically charge ninety-seven dollars or more for this level of detailed chart interpretation.\n\nBut because you've already started your reading here today, I can offer you the Complete Natal Chart Report for just thirty-seven dollars.\n\nThat's less than dinner out. A one-time investment for a lifetime of guidance.\n\nAnd this price is only available on this page right now.",
                                        'style' => $fontStyles['italic'],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            // Screen 11: Sales Page (no audio - visual CTA)
            [
                'screenId' => 'screen-11',
                'subtitle' => [
                    'id' => 'subtitle-11-sales',
                    'text' => '',
                    'noAudio' => true,
                    'layout' => [
                        'type' => 'salesPage',
                        'sections' => [
                            // 1. Testimonials section
                            [
                                'id' => 'section-testimonials',
                                'sectionType' => 'testimonials',
                                'heading' => "Here's What Others Have Said",
                                'headingHighlight' => "About Their Reports:",
                                'items' => [
                                    [
                                        'name' => 'Sarah Mitchell',
                                        'avatar' => '/images/avatars/1.png',
                                        'stars' => 5,
                                        'text' => "The biorhythm feature is genuinely useful. I check it before scheduling important things and it's been surprisingly accurate for tracking my energy levels.",
                                    ],
                                    [
                                        'name' => 'Marcus Chen',
                                        'avatar' => '/images/avatars/2.png',
                                        'stars' => 5,
                                        'text' => "Got the Transit Window Report for \$1 and it was actually worth way more. Helped me understand when to make my career move. Smart timing advice.",
                                    ],
                                    [
                                        'name' => 'Elena Rodriguez',
                                        'avatar' => '/images/avatars/3.png',
                                        'stars' => 5,
                                        'text' => "Daily horoscopes are personalized to my chart, not just my sun sign. That alone makes it better than the free stuff I used to read.",
                                    ],
                                ],
                            ],
                            // 2. CTA Card
                            [
                                'id' => 'section-cta-card',
                                'sectionType' => 'ctaCard',
                                'heading' => '[NAME],',
                                'headingSuffix' => " You're\nHere Right Now For A Reason.",
                                'segments' => [
                                    // 0: Concern-specific opening paragraph
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'closeSalesPage',
                                            'key' => '[CONCERN]',
                                            'path' => ['screen1', 'segments'],
                                            'index' => 0,
                                        ],
                                    ],
                                    // 1: Complete chart paragraph (same for all)
                                    [
                                        'text' => "The longer you go without seeing your <span class=\"sp-inline-highlight\">complete chart,</span> the longer these patterns keep running in the background, influencing your decisions without you realizing it.",
                                        'style' => $fontStyles['italic'],
                                    ],
                                    // 2: Choice heading
                                    [
                                        'text' => "You have a choice right now.",
                                        'style' => [
                                            'color' => '#FAED7D',
                                            'fontSize' => '1.1rem',
                                            'fontWeight' => 'bold',
                                        ],
                                    ],
                                    // 3: Concern-specific choice paragraph
                                    [
                                        '_contentLibraryRef' => [
                                            'variable' => 'closeSalesPage',
                                            'key' => '[CONCERN]',
                                            'path' => ['screen1', 'segments'],
                                            'index' => 1,
                                        ],
                                    ],
                                    // 4: CTA paragraph
                                    [
                                        'text' => "Or you can click the button below right now and get your <span class=\"sp-inline-highlight\">Complete Natal Chart Report</span> delivered within minutes.",
                                        'style' => $fontStyles['italic'],
                                    ],
                                ],
                            ],
                            // 3. Guarantee Card
                            [
                                'id' => 'section-guarantee',
                                'sectionType' => 'guaranteeCard',
                                'segments' => [
                                    // 0: Guarantee heading
                                    [
                                        'text' => "You'll finally see the full map of who you are and where you're going.",
                                        'style' => [
                                            'color' => '#FAED7D',
                                            'fontSize' => '1.05rem',
                                            'fontWeight' => 'semibold',
                                            'fontStyle' => 'italic',
                                        ],
                                    ],
                                    // 1: Money-back guarantee
                                    [
                                        'text' => "And I'm so confident this report will give you the clarity you're searching for that I'm including a <span class=\"sp-inline-highlight\">sixty-day money-back guarantee.</span>",
                                        'style' => $fontStyles['italic'],
                                    ],
                                    // 2: Refund text
                                    [
                                        'text' => "If you're not completely amazed by what you discover in your complete chart, just send us one email. We'll refund every penny. No questions asked. No hassle.",
                                        'style' => $fontStyles['italic'],
                                    ],
                                    // 3: Highlight box (94% stat)
                                    [
                                        'text' => "<span class=\"sp-inline-highlight\">Ninety-four percent</span> of people who get their Complete Natal Chart Report say it's one of the most valuable investments they've made in understanding themselves.",
                                        'style' => $fontStyles['italic'],
                                    ],
                                ],
                            ],
                            // 4. Final CTA
                            [
                                'id' => 'section-final-cta',
                                'sectionType' => 'finalCta',
                                'segments' => [
                                    // 0: Urgency heading
                                    [
                                        'text' => "This moment won't last.",
                                        'style' => [
                                            'color' => '#FAED7D',
                                            'fontSize' => '1.2rem',
                                            'fontWeight' => 'bold',
                                            'fontStyle' => 'italic',
                                        ],
                                    ],
                                    // 1: Urgency text
                                    [
                                        'text' => "The insights waiting for you in your complete chart are available right now – but only if you take action before you leave this page.",
                                        'style' => $fontStyles['italic'],
                                    ],
                                    // 2: CTA prompt
                                    [
                                        'text' => "Click the button below now",
                                        'style' => $fontStyles['italic'],
                                    ],
                                    // 3: CTA Button
                                    [
                                        'text' => "GET MY COMPLETE NATAL CHART REPORT - JUST \$37",
                                        'elementType' => 'button',
                                        'style' => [
                                            'backgroundColor' => 'linear-gradient(to right, #F59E0B, #D97706)',
                                            'color' => '#000000',
                                            'fontSize' => '1rem',
                                            'fontWeight' => 'bold',
                                            'padding' => '1rem 2rem',
                                            'borderRadius' => '2rem',
                                            'textTransform' => 'uppercase',
                                            'letterSpacing' => '0.05em',
                                            'cursor' => 'pointer',
                                            'boxShadow' => '0 0 20px rgba(245, 158, 11, 0.4), 0 0 40px rgba(245, 158, 11, 0.2)',
                                            'border' => 'none',
                                        ],
                                        'buttonUrl' => '/checkout',
                                    ],
                                ],
                            ],
                        ],
                    ],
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
        'CLOSE_SALES_PAGE' => $closeSalesPage,
    ],
];
