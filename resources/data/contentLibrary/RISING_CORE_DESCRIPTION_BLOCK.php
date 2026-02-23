<?php

/**
 * RISING CORE DESCRIPTION BLOCK
 * Contains all 12 Rising Sign modules divided into screen1 and screen2.
 * Every subtitle includes a style block (even simple ones).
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
    'Aries' => [
        'screen1' => [
            'text' => "But there's another piece most people overlook — your Rising sign. Your Rising sign is calculated from your exact birth time and location. Based on your [TIME] in [CITY], your Rising sign is Aries.",
            'style' => $defaultTextStyle,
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
                                'text' => "But there's another piece most people overlook —\nyour Rising sign.",
                                'style' => $defaultHeadingStyle,
                            ],
                        ],
                    ],
                    [
                        'id' => 'section-explain',
                        'position' => 'center',
                        'alignment' => 'center',
                        'background' => false,
                        'margin' => ['top' => '1rem'],
                        'segments' => [
                            [
                                'text' => "Your Rising sign is calculated from your exact birth time and location.\nBased on your [TIME] in [CITY], your Rising sign is Aries.",
                                'style' => $defaultTextStyle,
                                'placeholder' => true,
                            ],
                        ],
                    ],
                ],
            ],
        ],
        'screen2' => [
            'text' => "Aries Rising means you enter life with a bold, direct energy. People often read you as confident—even when you're still figuring things out inside. You tend to move fast, speak plainly, and act on instinct. First impressions matter to you more than you might admit, and you usually prefer to be the one initiating rather than waiting. When something feels stuck, your Aries Rising pushes you to take action. The lesson is learning when to pause long enough to choose the right direction—so your natural courage becomes leadership instead of pressure, [NAME].",
            'style' => $defaultTextStyle,
        ],
    ],
    'Taurus' => [
        'screen1' => [
            'text' => "But there's another piece most people overlook — your Rising sign. Your Rising sign is calculated from your exact birth time and location. Based on your [TIME] in [CITY], your Rising sign is Taurus.",
            'style' => $defaultTextStyle,
        ],
        'screen2' => [
            'text' => "Taurus Rising gives you a calm, steady presence. People often feel safe around you quickly because you seem grounded and consistent. You prefer to move at a sustainable pace, and you rarely waste energy on chaos or drama. Your style, your tone, and your choices tend to signal stability. The lesson is learning that stability doesn’t require staying the same—your power grows when you can adapt without losing your center, [NAME].",
            'style' => $defaultTextStyle,
        ],
    ],
    'Gemini' => [
        'screen1' => [
            'text' => "But there's another piece most people overlook — your Rising sign. Your Rising sign is calculated from your exact birth time and location. Based on your [TIME] in [CITY], your Rising sign is Gemini.",
            'style' => $defaultTextStyle,
        ],
        'screen2' => [
            'text' => "Gemini Rising makes you come across curious, quick, and mentally alert. People often experience you as youthful, expressive, and easy to talk to. You pick up information fast and you adapt to new environments quickly. You may change your mind in public and that’s part of your gift—you’re learning in real time. The lesson is focusing your attention so your flexibility becomes mastery instead of scattered energy, [NAME].",
            'style' => $defaultTextStyle,
        ],
    ],
    'Cancer' => [
        'screen1' => [
            'text' => "But there's another piece most people overlook — your Rising sign. Your Rising sign is calculated from your exact birth time and location. Based on your [TIME] in [CITY], your Rising sign is Cancer.",
            'style' => $defaultTextStyle,
        ],
        'screen2' => [
            'text' => "Cancer Rising gives you a soft, intuitive first impression. People may sense sensitivity, care, and emotional depth—even when you’re protecting yourself. You tend to read rooms quickly and respond to tone and mood before words. You can appear private at first, but once you feel safe, you’re deeply loyal. The lesson is learning that boundaries don’t block love—they protect it, [NAME].",
            'style' => $defaultTextStyle,
        ],
    ],
    'Leo' => [
        'screen1' => [
            'text' => "But there's another piece most people overlook — your Rising sign. Your Rising sign is calculated from your exact birth time and location. Based on your [TIME] in [CITY], your Rising sign is Leo.",
            'style' => $defaultTextStyle,
        ],
        'screen2' => [
            'text' => "Leo Rising makes you come across warm, noticeable, and confident. Even if you’re quiet, there’s an unmistakable presence about you—people pay attention. You often lead with generosity, humor, or charisma. You want to be respected and you want your effort to be seen. The lesson is letting your light come from authenticity, not performance—so your confidence becomes magnetic and stable, [NAME].",
            'style' => $defaultTextStyle,
        ],
    ],
    'Virgo' => [
        'screen1' => [
            'text' => "But there's another piece most people overlook — your Rising sign. Your Rising sign is calculated from your exact birth time and location. Based on your [TIME] in [CITY], your Rising sign is Virgo.",
            'style' => $defaultTextStyle,
        ],
        'screen2' => [
            'text' => "Virgo Rising gives you a composed, observant first impression. People often see you as practical, intelligent, and detail-aware. You may notice what others miss—patterns, inconsistencies, small cues. You tend to prefer being useful and competent rather than flashy. The lesson is softening perfectionism—so your precision becomes confidence instead of self-criticism, [NAME].",
            'style' => $defaultTextStyle,
        ],
    ],
    'Libra' => [
        'screen1' => [
            'text' => "But there's another piece most people overlook — your Rising sign. Your Rising sign is calculated from your exact birth time and location. Based on your [TIME] in [CITY], your Rising sign is Libra.",
            'style' => $defaultTextStyle,
        ],
        'screen2' => [
            'text' => "Libra Rising makes you come across balanced, friendly, and socially aware. People often experience you as charming, fair, and easy to approach. You instinctively look for harmony and you can read social dynamics quickly. You tend to consider multiple perspectives before acting. The lesson is choosing decisively when it matters—so your diplomacy becomes power, not hesitation, [NAME].",
            'style' => $defaultTextStyle,
        ],
    ],
    'Scorpio' => [
        'screen1' => [
            'text' => "But there's another piece most people overlook — your Rising sign. Your Rising sign is calculated from your exact birth time and location. Based on your [TIME] in [CITY], your Rising sign is Scorpio.",
            'style' => $defaultTextStyle,
        ],
        'screen2' => [
            'text' => "Scorpio Rising gives you an intense, magnetic first impression. People may sense depth, privacy, and power—even when you’re not speaking. You tend to watch first, trust slowly, and protect your energy carefully. You’re perceptive and you can spot what’s hidden. The lesson is learning to let safe people in—so your strength becomes connection instead of isolation, [NAME].",
            'style' => $defaultTextStyle,
        ],
    ],
    'Sagittarius' => [
        'screen1' => [
            'text' => "But there's another piece most people overlook — your Rising sign. Your Rising sign is calculated from your exact birth time and location. Based on your [TIME] in [CITY], your Rising sign is Sagittarius.",
            'style' => $defaultTextStyle,
        ],
        'screen2' => [
            'text' => "Sagittarius Rising makes you come across open, optimistic, and adventurous. People often read you as upbeat and future-focused. You tend to look for meaning, opportunity, and growth—and you may prefer freedom over control. You can inspire others simply by how you think. The lesson is grounding your vision in real steps—so your optimism becomes results, [NAME].",
            'style' => $defaultTextStyle,
        ],
    ],
    'Capricorn' => [
        'screen1' => [
            'text' => "But there's another piece most people overlook — your Rising sign. Your Rising sign is calculated from your exact birth time and location. Based on your [TIME] in [CITY], your Rising sign is Capricorn.",
            'style' => $defaultTextStyle,
        ],
        'screen2' => [
            'text' => "Capricorn Rising gives you a serious, capable first impression. People often see you as mature, responsible, and composed. You may look calm even when you’re under pressure, and you tend to prioritize long-term outcomes. You don’t need attention—you want respect. The lesson is letting yourself receive support—so your competence doesn’t become loneliness, [NAME].",
            'style' => $defaultTextStyle,
        ],
    ],
    'Aquarius' => [
        'screen1' => [
            'text' => "But there's another piece most people overlook — your Rising sign. Your Rising sign is calculated from your exact birth time and location. Based on your [TIME] in [CITY], your Rising sign is Aquarius.",
            'style' => $defaultTextStyle,
        ],
        'screen2' => [
            'text' => "Aquarius Rising makes you come across unique, independent, and slightly unpredictable—in a good way. People often feel you’re different from the crowd, even if they can’t explain why. You lead with ideas, originality, and perspective. You may keep emotional distance at first while you evaluate. The lesson is staying connected while you stay free—so your individuality becomes influence, [NAME].",
            'style' => $defaultTextStyle,
        ],
    ],
    'Pisces' => [
        'screen1' => [
            'text' => "But there's another piece most people overlook — your Rising sign. Your Rising sign is calculated from your exact birth time and location. Based on your [TIME] in [CITY], your Rising sign is Pisces.",
            'style' => $defaultTextStyle,
        ],
        'screen2' => [
            'text' => "Pisces Rising gives you a gentle, dreamy first impression. People often sense empathy, softness, and intuition around you. You may absorb the emotional tone of a room without realizing it, and your energy can feel soothing to others. Your imagination is strong, and you often move through life by feeling rather than force. The lesson is grounding your sensitivity—so your compassion becomes strength, not overwhelm, [NAME].",
            'style' => $defaultTextStyle,
        ],
    ],
];

