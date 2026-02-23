<?php

// Import font styles
$fontStyles = require __DIR__ . '/fontStyles.php';

// Import content library files
$sunCoreDescriptionBlock = require __DIR__ . '/contentLibrary/SUN_CORE_DESCRIPTION_BLOCK.php';
$sunSignBridge = require __DIR__ . '/contentLibrary/SUN_SIGN_BRIDGE.php';
$risingCoreDescriptionBlock = require __DIR__ . '/contentLibrary/RISING_CORE_DESCRIPTION_BLOCK.php';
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
                                        'text' => "your natal reading reveals why you do what you do – your natural strengths \n and weaknesses, subconscious motivations, potential life challenges, and \n opportunities for growth in",
                                        'style' => $fontStyles['italic'],
                                    ],
                                    [
                                        'text' => " career, finance, relationships, and self-awareness.\n\n",
                                        'style' => $fontStyles['yellowItalic'],
                                    ],
                                    [
                                        'text' => "Because it gives you this unparalleled clarity around your soul purpose, many\n astrologers now believe that your natal chart is even more important than\n your Star Sign.",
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
                                        'text' => "a snapshot of the sky the \n exact moment you were born.\n\n",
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
                                        'text' => "your patterns… and \n your purpose",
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
            // Screen 1: From SUN_SIGN_BRIDGE[sun_sign]['screen1']
            [
                'screenId' => 'screen-1',
                'subtitle' => [
                    'id' => 'subtitle-sun-bridge-1',
                    'dynamicContent' => [
                        'type' => 'SUN_SIGN_BRIDGE',
                        'key' => '[SUN_SIGN]',
                        'subKey' => 'screen1',
                    ],
                    'position' => 'center',
                    'layout' => [
                        'type' => 'hero',
                        'sections' => [
                            [
                                'id' => 'section-content',
                                'position' => 'center',
                                'alignment' => 'center',
                                'background' => false,
                                'margin' => ['top' => '1.5rem', 'bottom' => '1.5rem'],
                                'segments' => [
                                    [
                                        'text' => '', // Will be replaced with resolved text and style from dynamicContent
                                        'style' => $fontStyles['normal'], // Default, will be overridden by resolved style
                                        'placeholder' => true,
                                    ],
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
                    'id' => 'subtitle-sun-bridge-1',
                    'dynamicContent' => [
                        'type' => 'SUN_SIGN_BRIDGE',
                        'key' => '[SUN_SIGN]',
                        'subKey' => 'screen2',
                    ],
                    'position' => 'bottom',
                ],
            ],
            // Screen 3: From SUN_SIGN_BRIDGE[sun_sign]['screen1']
            [
                'screenId' => 'screen-3',
                'subtitle' => [
                    'id' => 'subtitle-sun-bridge-1',
                    'dynamicContent' => [
                        'type' => 'SUN_SIGN_BRIDGE',
                        'key' => '[SUN_SIGN]',
                        'subKey' => 'screen1',
                    ],
                    'position' => 'bottom',
                ],
            ],
            // Screen 4: From SUN_SIGN_BRIDGE[sun_sign]['screen2']
            [
                'screenId' => 'screen-4',
                'subtitle' => [
                    'id' => 'subtitle-sun-bridge-2',
                    'dynamicContent' => [
                        'type' => 'SUN_SIGN_BRIDGE',
                        'key' => '[SUN_SIGN]',
                        'subKey' => 'screen1',
                    ],
                    'position' => 'bottom',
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
                    'id' => 'subtitle-rising-core-1',
                    'dynamicContent' => [
                        'type' => 'RISING_CORE_DESCRIPTION_BLOCK',
                        'key' => '[RISING_SIGN]',
                        'subKey' => 'screen1',
                    ],
                    'position' => 'center',
                ],
            ],
            // Screen 2: From RISING_CORE_DESCRIPTION_BLOCK[rising_sign]['screen2']
            [
                'screenId' => 'screen-2',
                'subtitle' => [
                    'id' => 'subtitle-rising-core-2',
                    'dynamicContent' => [
                        'type' => 'RISING_CORE_DESCRIPTION_BLOCK',
                        'key' => '[RISING_SIGN]',
                        'subKey' => 'screen2',
                    ],
                    'position' => 'bottom',
                ],
            ],
        ],
    ],
    'scene4-moon-sign' => [
        'screens' => [
            // Screen 1: From MOON_CORE_DESCRIPTION_BLOCK[moon_element]['screen1']
            [
                'screenId' => 'screen-1',
                'subtitle' => [
                    'id' => 'subtitle-moon-core-1',
                    'dynamicContent' => [
                        'type' => 'MOON_CORE_DESCRIPTION_BLOCK',
                        'key' => '[MOON_ELEMENT]',
                        'subKey' => 'screen1',
                    ],
                    'position' => 'center',
                ],
            ],
            // Screen 2: From MOON_CORE_DESCRIPTION_BLOCK[moon_element]['screen2']
            [
                'screenId' => 'screen-2',
                'subtitle' => [
                    'id' => 'subtitle-moon-core-2',
                    'dynamicContent' => [
                        'type' => 'MOON_CORE_DESCRIPTION_BLOCK',
                        'key' => '[MOON_ELEMENT]',
                        'subKey' => 'screen2',
                    ],
                    'position' => 'bottom',
                ],
            ],
        ],
    ],
    'scene5-concern' => [
        'screens' => [
            // Screen 1: From CONCERN_FOCUS[concern]['screen1']
            [
                'screenId' => 'screen-1',
                'subtitle' => [
                    'id' => 'subtitle-concern-focus-1',
                    'dynamicContent' => [
                        'type' => 'CONCERN_FOCUS',
                        'key' => '[CONCERN]',
                        'subKey' => 'screen1',
                    ],
                    'position' => 'center',
                ],
            ],
            // Screen 2: From CONCERN_FOCUS[concern]['screen2']
            [
                'screenId' => 'screen-2',
                'subtitle' => [
                    'id' => 'subtitle-concern-focus-2',
                    'dynamicContent' => [
                        'type' => 'CONCERN_FOCUS',
                        'key' => '[CONCERN]',
                        'subKey' => 'screen2',
                    ],
                    'position' => 'bottom',
                ],
            ],
            // Screen 3: From CONCERN_SUN_BLOCK[concern][sun_sign]['screen1']
            [
                'screenId' => 'screen-3',
                'subtitle' => [
                    'id' => 'subtitle-concern-sun-1',
                    'dynamicContent' => [
                        'type' => 'CONCERN_SUN_BLOCK',
                        'key' => '[CONCERN]',
                        'subKey' => '[SUN_SIGN]',
                        'subSubKey' => 'screen1',
                    ],
                    'position' => 'bottom',
                ],
            ],
            // Screen 4: From CONCERN_SUN_BLOCK[concern][sun_sign]['screen2']
            [
                'screenId' => 'screen-4',
                'subtitle' => [
                    'id' => 'subtitle-concern-sun-2',
                    'dynamicContent' => [
                        'type' => 'CONCERN_SUN_BLOCK',
                        'key' => '[CONCERN]',
                        'subKey' => '[SUN_SIGN]',
                        'subSubKey' => 'screen2',
                    ],
                    'position' => 'bottom',
                ],
            ],
            // Screen 5: From CONCERN_MOON_BLOCK[concern][moon_element]['screen1']
            [
                'screenId' => 'screen-5',
                'subtitle' => [
                    'id' => 'subtitle-concern-moon-1',
                    'dynamicContent' => [
                        'type' => 'CONCERN_MOON_BLOCK',
                        'key' => '[CONCERN]',
                        'subKey' => '[MOON_ELEMENT]',
                        'subSubKey' => 'screen1',
                    ],
                    'position' => 'bottom',
                ],
            ],
            // Screen 6: From CONCERN_MOON_BLOCK[concern][moon_element]['screen2']
            [
                'screenId' => 'screen-6',
                'subtitle' => [
                    'id' => 'subtitle-concern-moon-2',
                    'dynamicContent' => [
                        'type' => 'CONCERN_MOON_BLOCK',
                        'key' => '[CONCERN]',
                        'subKey' => '[MOON_ELEMENT]',
                        'subSubKey' => 'screen2',
                    ],
                    'position' => 'bottom',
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
        'MOON_CORE_DESCRIPTION_BLOCK' => $moonCoreDescriptionBlock,
        'CONCERN_FOCUS' => $concernFocus,
        'CONCERN_SUN_BLOCK' => $concernSunBlock,
        'CONCERN_MOON_BLOCK' => $concernMoonBlock,
        'CLOSE_CONCERN_BLOCK1' => $closeConcernBlock1,
        'CLOSE_CONCERN_BLOCK2' => $closeConcernBlock2,
        'CLOSE_CONCERN_BLOCK3' => $closeConcernBlock3,
    ],
];
