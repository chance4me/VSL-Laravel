<?php

// Import font styles
$fontStyles = require __DIR__ . '/../fontStyles.php';

/**
 * CONCERN MOON BLOCK
 * Contains content for all Concern × Moon Element combinations
 * Structure: [concern][moon_element] => ['screen1' => ['segments' => [...]]]
 * Each subtitle has styles defined using fontStyles
 *
 * Total combinations: 4 concerns × 4 elements = 16
 * - 4 concerns: love, career, general, finance
 * - 4 Moon elements: Fire, Earth, Air, Water
 */

return [
    'love' => [
        'Fire' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "With a Fire Moon, relationship tension creates urgency rather than quiet reflection.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When love feels uncertain or restricted, frustration builds quickly and needs expression.\nEmotional stagnation in relationships feels suffocating, because you process feelings through movement, passion, and action.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Earth' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "With an Earth Moon, relationship tension registers as discomfort and insecurity.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When emotional stability feels threatened, your body tightens and your guard goes up.\nUntil love feels consistent and dependable again, it's difficult for you to relax or fully open.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Air' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "With an Air Moon, relationship tension shows up as mental unrest.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "You think through conversations, analyze signals, and replay interactions trying to understand what's happening.\nUntil things make sense in your mind, emotional peace feels out of reach.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Water' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "With a Water Moon, relationship tension is felt deeply and personally.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "Emotional uncertainty can quickly turn into vulnerability, sadness, or fear of loss.\nWhen connection feels unstable, it doesn't just hurt – it touches your sense of emotional safety.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
    ],

    'career' => [
        'Fire' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "With a Fire Moon, career pressure creates urgency and agitation rather than quiet stress.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When work feels blocked or slow-moving, frustration builds quickly and demands release.\nYou process professional tension through action, not patience, which is why stagnation at work feels especially draining.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Earth' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "With an Earth Moon, career pressure registers as physical tension and unease.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "Uncertainty around work makes it hard to feel settled, because emotional safety for you depends on stability and predictability.\nUntil things feel solid and dependable, your system stays braced.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Air' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "With an Air Moon, career pressure shows up as mental overdrive.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "You replay conversations, analyze decisions, and search for clarity when work feels uncertain.\nUntil your mind understands what's happening and where things are headed, emotional calm stays out of reach.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Water' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "With a Water Moon, career pressure feels deeply personal rather than purely practical.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "Uncertainty at work can trigger feelings of vulnerability, self-doubt, or emotional exhaustion.\nWhen your role or direction feels unstable, it can feel like your sense of safety itself is shaken.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
    ],

    'general' => [
        'Fire' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "With a Fire Moon, uncertainty in life creates restlessness and inner agitation.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When direction feels unclear or progress slows, frustration builds quickly and demands movement.\nYou process emotional unease by acting, which is why feeling stuck in life feels especially suffocating.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Earth' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "With an Earth Moon, life uncertainty registers as physical tension and unease.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When stability feels threatened, your body stays on alert, waiting for something solid to hold onto.\nEmotional calm returns only when life feels grounded and predictable again.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Air' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "With an Air Moon, uncertainty in life shows up as mental overactivity.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "You search for explanations, patterns, and clarity when direction feels unclear.\nUntil things make sense intellectually, emotional peace is difficult to access.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Water' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "With a Water Moon, life uncertainty is felt emotionally rather than conceptually.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When direction feels unclear, vulnerability and self-doubt can surface quickly.\nWithout a sense of emotional safety, it's hard for you to feel settled or at ease.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
    ],

    'finance' => [
        'Fire' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "With a Fire Moon, financial pressure doesn't make you withdraw – it creates urgency and restlessness.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When money feels tight or uncertain, you feel an instinctive need to do something immediately.\nYou process financial stress through action and movement, not by sitting with it, which is why stagnation around money feels especially suffocating for you.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Earth' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "With an Earth Moon, financial pressure registers in your body as tension and unease.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "Uncertainty around money makes it hard to relax, because emotional safety for you depends on stability you can see and trust.\nUntil things feel grounded, your nervous system stays on alert.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Air' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "With an Air Moon, financial pressure shows up as mental overactivity rather than panic.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "You think, analyze, replay scenarios, and search for answers.\nWhen money feels uncertain, your mind struggles to settle – clarity becomes your emotional safety.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Water' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "With a Water Moon, financial pressure hits emotionally rather than logically.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "Money stress blends into feelings of fear, vulnerability, or self-doubt.\nWhen finances feel unstable, it can feel deeply personal – as though your sense of safety itself is threatened.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
    ],
];
