<?php

/**
 * MOON CORE DESCRIPTION BLOCK
 * Contains all 4 Moon Element modules (Fire, Earth, Air, Water) divided into screen1 and screen2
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
    'Fire' => [
        'screen1' => [
            'text' => "Now let's look at your Moon placement, which reveals your emotional nature and what you need to feel secure. At [TIME] on [DATE], your Moon was positioned in [MOON_SIGN]. And this explains something about you that most people never see, [NAME].",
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
                                'text' => "Now let's look at your Moon placement,\nwhich reveals your emotional nature and what you need to feel secure.",
                                'style' => $defaultHeadingStyle,
                            ],
                        ],
                    ],
                    [
                        'id' => 'section-moon-info',
                        'position' => 'center',
                        'alignment' => 'center',
                        'background' => false,
                        'margin' => ['top' => '1rem'],
                        'segments' => [
                            [
                                'text' => 'At [TIME] on [DATE], your Moon was positioned in [MOON_SIGN].',
                                'style' => $defaultTextStyle,
                                'placeholder' => true,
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
                                'text' => 'And this explains something about you that most people never see, [NAME].',
                                'style' => $defaultTextStyle,
                                'placeholder' => true,
                            ],
                        ],
                    ],
                ],
            ],
        ],
        'screen2' => [
            'text' => 'Your Moon is in a Fire sign – [MOON_SIGN]. This means your emotional nature is driven by passion, spontaneity, and a need for action. When you feel something, you feel it intensely and immediately. You don\'t process emotions slowly – they ignite within you. This is why you need movement, expression, and forward momentum to feel emotionally secure. When you\'re stuck or stagnant, your emotions can feel trapped, leading to frustration or restlessness. People might not realize how deeply you feel because you express it through action rather than words. Your emotional security comes from feeling alive, engaged, and moving toward something meaningful. You need space to express your feelings through doing – whether that\'s creating, competing, or taking initiative. When your emotions are blocked or suppressed, they can turn into anger or impatience. But when channeled well, your Fire Moon gives you incredible emotional courage and the ability to inspire others through your passion. The challenge is learning to pause and reflect before acting, so your emotional responses serve you rather than control you.',
            'style' => $defaultTextStyle,
        ],
    ],
    'Earth' => [
        'screen1' => [
            'text' => "Now let's look at your Moon placement, which reveals your emotional nature and what you need to feel secure. At [TIME] on [DATE], your Moon was positioned in [MOON_SIGN]. And this explains something about you that most people never see, [NAME].",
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
                                'text' => "Now let's look at your Moon placement,\nwhich reveals your emotional nature and what you need to feel secure.",
                                'style' => $defaultHeadingStyle,
                            ],
                        ],
                    ],
                    [
                        'id' => 'section-moon-info',
                        'position' => 'center',
                        'alignment' => 'center',
                        'background' => false,
                        'margin' => ['top' => '1rem'],
                        'segments' => [
                            [
                                'text' => 'At [TIME] on [DATE], your Moon was positioned in [MOON_SIGN].',
                                'style' => $defaultTextStyle,
                                'placeholder' => true,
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
                                'text' => 'And this explains something about you that most people never see, [NAME].',
                                'style' => $defaultTextStyle,
                                'placeholder' => true,
                            ],
                        ],
                    ],
                ],
            ],
        ],
        'screen2' => [
            'text' => 'Your Moon is in an Earth sign – [MOON_SIGN]. This means your emotional nature is grounded, practical, and needs tangible security. You process feelings through your body and through concrete actions. You don\'t just feel emotions – you experience them as physical sensations and respond by doing something practical. This is why you need stability, routine, and material security to feel emotionally safe. When your environment is chaotic or uncertain, your emotions can feel overwhelming because you need structure to process them. People might not realize how deeply you feel because you express it through actions, not words. Your emotional security comes from having a solid foundation – a safe home, reliable routines, and tangible evidence that you\'re cared for. You need to see and touch proof of love and security. When your emotions are ignored or dismissed, they can turn into stubbornness or withdrawal. But when honored, your Earth Moon gives you incredible emotional resilience and the ability to create lasting security for yourself and others. The challenge is learning to express your feelings verbally, so others understand the depth of what you experience.',
            'style' => $defaultTextStyle,
        ],
    ],
    'Air' => [
        'screen1' => [
            'text' => "Now let's look at your Moon placement, which reveals your emotional nature and what you need to feel secure. At [TIME] on [DATE], your Moon was positioned in [MOON_SIGN]. And this explains something about you that most people never see, [NAME].",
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
                                'text' => "Now let's look at your Moon placement,\nwhich reveals your emotional nature and what you need to feel secure.",
                                'style' => $defaultHeadingStyle,
                            ],
                        ],
                    ],
                    [
                        'id' => 'section-moon-info',
                        'position' => 'center',
                        'alignment' => 'center',
                        'background' => false,
                        'margin' => ['top' => '1rem'],
                        'segments' => [
                            [
                                'text' => 'At [TIME] on [DATE], your Moon was positioned in [MOON_SIGN].',
                                'style' => $defaultTextStyle,
                                'placeholder' => true,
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
                                'text' => 'And this explains something about you that most people never see, [NAME].',
                                'style' => $defaultTextStyle,
                                'placeholder' => true,
                            ],
                        ],
                    ],
                ],
            ],
        ],
        'screen2' => [
            'text' => 'Your Moon is in an Air sign – [MOON_SIGN]. This means your emotional nature is intellectual, communicative, and needs mental stimulation to feel secure. You process feelings through your mind first, needing to understand and articulate them before you can fully experience them. This is why you need conversation, ideas, and mental connection to feel emotionally safe. When you can\'t talk through your feelings or make sense of them intellectually, they can feel confusing or overwhelming. People might not realize how deeply you feel because you express it through words and ideas rather than dramatic displays. Your emotional security comes from being understood, having your thoughts validated, and engaging in meaningful dialogue. You need space to process emotions through discussion and reflection. When your feelings are dismissed or invalidated, they can turn into detachment or overthinking. But when honored, your Air Moon gives you incredible emotional intelligence and the ability to help others understand their own feelings through communication. The challenge is learning to feel emotions in your body, not just your mind, so you can experience the full depth of what you feel.',
            'style' => $defaultTextStyle,
        ],
    ],
    'Water' => [
        'screen1' => [
            'text' => "Now let's look at your Moon placement, which reveals your emotional nature and what you need to feel secure. At [TIME] on [DATE], your Moon was positioned in [MOON_SIGN]. And this explains something about you that most people never see, [NAME].",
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
                                'text' => "Now let's look at your Moon placement,\nwhich reveals your emotional nature and what you need to feel secure.",
                                'style' => $defaultHeadingStyle,
                            ],
                        ],
                    ],
                    [
                        'id' => 'section-moon-info',
                        'position' => 'center',
                        'alignment' => 'center',
                        'background' => false,
                        'margin' => ['top' => '1rem'],
                        'segments' => [
                            [
                                'text' => 'At [TIME] on [DATE], your Moon was positioned in [MOON_SIGN].',
                                'style' => $defaultTextStyle,
                                'placeholder' => true,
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
                                'text' => 'And this explains something about you that most people never see, [NAME].',
                                'style' => $defaultTextStyle,
                                'placeholder' => true,
                            ],
                        ],
                    ],
                ],
            ],
        ],
        'screen2' => [
            'text' => 'Your Moon is in a Water sign – [MOON_SIGN]. This means your emotional nature is deeply intuitive, sensitive, and needs emotional safety to feel secure. You process feelings through your intuition and your ability to sense undercurrents that others miss. This is why you need emotional connection, trust, and a safe space to feel vulnerable to feel emotionally safe. When your environment feels emotionally unsafe or disconnected, your feelings can become overwhelming because you absorb the emotions around you. People might not realize how deeply you feel because you process emotions internally and may withdraw when overwhelmed. Your emotional security comes from deep bonds, emotional honesty, and feeling truly seen and understood. You need time alone to process your feelings, but also need connection to feel whole. When your emotions are ignored or invalidated, they can turn into moodiness or withdrawal. But when honored, your Water Moon gives you incredible emotional depth and the ability to create profound emotional connections with others. The challenge is learning to protect your emotional boundaries so you don\'t absorb others\' feelings as your own, while still maintaining your natural empathy and intuition.',
            'style' => $defaultTextStyle,
        ],
    ],
];
