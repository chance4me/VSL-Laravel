<?php

/**
 * CONCERN FOCUS
 * Contains focus/introduction content for all 4 main concerns divided into screen1 and screen2
 * Each subtitle has styles defined
 */

$defaultTextStyle = [
    'color' => '#FFFFFF',
    'fontSize' => '1.125rem',
    'fontWeight' => 'normal',
    'textShadow' => '0 0 6px rgba(255, 255, 255, 0.25), 0 0 3px rgba(255, 255, 255, 0.15)',
    'fontFamily' => '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif',
];

$defaultHeadingStyle = [
    'color' => '#FFFFFF',
    'fontSize' => '2.75rem',
    'fontWeight' => 'normal',
    'textShadow' => '0 2px 8px rgba(0,0,0,0.8), 0 0 6px rgba(255, 255, 255, 0.25), 0 0 3px rgba(255, 255, 255, 0.15)',
    'fontFamily' => '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif',
];

return [
    'career' => [
        'screen1' => [
            'text' => 'And I can already see your natal chart has uncovered some vital truths about your career that could be the reason why you experience repeating patterns in this area of your life. Your [SUN_SIGN] Sun and [MOON_SIGN] Moon reveal how you approach work, ambition, and professional fulfillment.',
            'style' => $defaultTextStyle,
            'layout' => [
                'type' => 'hero',
                'sections' => [
                    [
                        'id' => 'section-intro',
                        'position' => 'top',
                        'alignment' => 'center',
                        'background' => false,
                        'margin' => ['top' => '1.5rem'],
                        'segments' => [
                            [
                                'text' => "And I can already see your natal chart has uncovered\nsome vital truths about your career that could be the reason\nwhy you experience repeating patterns in this area of your life.",
                                'style' => $defaultHeadingStyle,
                            ],
                        ],
                    ],
                    [
                        'id' => 'section-bridge',
                        'position' => 'bottom',
                        'alignment' => 'center',
                        'background' => false,
                        'margin' => ['bottom' => '1.5rem'],
                        'segments' => [
                            [
                                'text' => 'Your [SUN_SIGN] Sun and [MOON_SIGN] Moon reveal how you approach work, ambition, and professional fulfillment.',
                                'style' => $defaultTextStyle,
                                'placeholder' => true,
                            ],
                        ],
                    ],
                ],
            ],
        ],
        'screen2' => [
            'text' => 'Your career path isn\'t just about what you do – it\'s about how your astrological placements shape your relationship with achievement, authority, and purpose. The patterns you experience at work reflect deeper needs and drives that your chart reveals. Understanding how your Sun and Moon influence your professional life can help you align your career with your authentic nature, rather than fighting against it.',
            'style' => $defaultTextStyle,
        ],
    ],
    'finance' => [
        'screen1' => [
            'text' => 'And I can already see your natal chart has uncovered some vital truths about your finances that could be the reason why you experience repeating patterns in this area of your life. Your [SUN_SIGN] Sun and [MOON_SIGN] Moon reveal how you approach money, security, and material abundance.',
            'style' => $defaultTextStyle,
            'layout' => [
                'type' => 'hero',
                'sections' => [
                    [
                        'id' => 'section-intro',
                        'position' => 'top',
                        'alignment' => 'center',
                        'background' => false,
                        'margin' => ['top' => '1.5rem'],
                        'segments' => [
                            [
                                'text' => "And I can already see your natal chart has uncovered\nsome vital truths about your finances that could be the reason\nwhy you experience repeating patterns in this area of your life.",
                                'style' => $defaultHeadingStyle,
                            ],
                        ],
                    ],
                    [
                        'id' => 'section-bridge',
                        'position' => 'bottom',
                        'alignment' => 'center',
                        'background' => false,
                        'margin' => ['bottom' => '1.5rem'],
                        'segments' => [
                            [
                                'text' => 'Your [SUN_SIGN] Sun and [MOON_SIGN] Moon reveal how you approach money, security, and material abundance.',
                                'style' => $defaultTextStyle,
                                'placeholder' => true,
                            ],
                        ],
                    ],
                ],
            ],
        ],
        'screen2' => [
            'text' => 'Your relationship with money isn\'t just about numbers – it\'s about how your astrological placements shape your sense of security, value, and abundance. The patterns you experience with finances reflect deeper needs around stability, self-worth, and what you believe you deserve. Understanding how your Sun and Moon influence your financial life can help you create a healthier relationship with money that aligns with your authentic needs.',
            'style' => $defaultTextStyle,
        ],
    ],
    'love' => [
        'screen1' => [
            'text' => 'And I can already see your natal chart has uncovered some vital truths about your love life that could be the reason why you experience repeating patterns in this area of your life. Your [SUN_SIGN] Sun and [MOON_SIGN] Moon reveal how you approach relationships, intimacy, and emotional connection.',
            'style' => $defaultTextStyle,
            'layout' => [
                'type' => 'hero',
                'sections' => [
                    [
                        'id' => 'section-intro',
                        'position' => 'top',
                        'alignment' => 'center',
                        'background' => false,
                        'margin' => ['top' => '1.5rem'],
                        'segments' => [
                            [
                                'text' => "And I can already see your natal chart has uncovered\nsome vital truths about your love life that could be the reason\nwhy you experience repeating patterns in this area of your life.",
                                'style' => $defaultHeadingStyle,
                            ],
                        ],
                    ],
                    [
                        'id' => 'section-bridge',
                        'position' => 'bottom',
                        'alignment' => 'center',
                        'background' => false,
                        'margin' => ['bottom' => '1.5rem'],
                        'segments' => [
                            [
                                'text' => 'Your [SUN_SIGN] Sun and [MOON_SIGN] Moon reveal how you approach relationships, intimacy, and emotional connection.',
                                'style' => $defaultTextStyle,
                                'placeholder' => true,
                            ],
                        ],
                    ],
                ],
            ],
        ],
        'screen2' => [
            'text' => 'Your love life isn\'t just about finding the right person – it\'s about how your astrological placements shape your needs, patterns, and capacity for intimacy. The patterns you experience in relationships reflect deeper emotional needs and how you give and receive love. Understanding how your Sun and Moon influence your romantic life can help you attract partners who truly see and honor who you are, while also helping you understand your own emotional patterns.',
            'style' => $defaultTextStyle,
        ],
    ],
    'general' => [
        'screen1' => [
            'text' => 'And I can already see your natal chart has uncovered some vital truths about your life patterns that could be the reason why you experience repeating cycles in different areas. Your [SUN_SIGN] Sun and [MOON_SIGN] Moon reveal how you approach life, growth, and your overall journey.',
            'style' => $defaultTextStyle,
            'layout' => [
                'type' => 'hero',
                'sections' => [
                    [
                        'id' => 'section-intro',
                        'position' => 'top',
                        'alignment' => 'center',
                        'background' => false,
                        'margin' => ['top' => '1.5rem'],
                        'segments' => [
                            [
                                'text' => "And I can already see your natal chart has uncovered\nsome vital truths about your life patterns that could be the reason\nwhy you experience repeating cycles in different areas.",
                                'style' => $defaultHeadingStyle,
                            ],
                        ],
                    ],
                    [
                        'id' => 'section-bridge',
                        'position' => 'bottom',
                        'alignment' => 'center',
                        'background' => false,
                        'margin' => ['bottom' => '1.5rem'],
                        'segments' => [
                            [
                                'text' => 'Your [SUN_SIGN] Sun and [MOON_SIGN] Moon reveal how you approach life, growth, and your overall journey.',
                                'style' => $defaultTextStyle,
                                'placeholder' => true,
                            ],
                        ],
                    ],
                ],
            ],
        ],
        'screen2' => [
            'text' => 'Your life patterns aren\'t random – they reflect how your astrological placements shape your approach to growth, change, and fulfillment across all areas of your life. The cycles you experience reflect deeper needs around purpose, security, and authentic expression. Understanding how your Sun and Moon influence your overall journey can help you recognize patterns, honor your needs, and move through life with greater awareness and alignment.',
            'style' => $defaultTextStyle,
        ],
    ],
];
