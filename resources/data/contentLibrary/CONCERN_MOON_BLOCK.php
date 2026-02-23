<?php

/**
 * CONCERN MOON BLOCK
 * Contains content for all Concern × Moon Element combinations divided into screen1 and screen2
 * Structure: [concern][moon_element] => ['screen1' => ..., 'screen2' => ...]
 * Each subtitle has styles defined
 * 
 * Total combinations: 4 concerns × 4 elements = 16
 * - 4 concerns: career, finance, love, general
 * - 4 Moon elements: Fire, Earth, Air, Water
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
        'Fire' => [
            'screen1' => [
                'text' => 'Your Fire Moon reveals your emotional patterns around career. With a Fire Moon, your emotional security at work comes from feeling energized, taking action, and seeing your efforts create momentum. You need to feel alive and engaged in your professional life.',
                'style' => $defaultTextStyle,
            ],
            'screen2' => [
                'text' => 'In your career, your Fire Moon means you process work-related emotions through action. When you feel frustrated or stuck, you need to move, create, or take initiative to feel better. Your emotional security at work comes from being able to express your passion, compete, and see immediate results from your efforts. You don\'t do well in stagnant environments where you can\'t act on your feelings. The challenge is learning to pause and reflect before reacting emotionally, so your passion serves your career goals rather than creating unnecessary conflicts.',
                'style' => $defaultTextStyle,
            ],
        ],
        'Earth' => [
            'screen1' => [
                'text' => 'Your Earth Moon reveals your emotional patterns around career. With an Earth Moon, your emotional security at work comes from stability, tangible results, and building something substantial. You need to see concrete evidence that your efforts matter.',
                'style' => $defaultTextStyle,
            ],
            'screen2' => [
                'text' => 'In your career, your Earth Moon means you process work-related emotions through practical actions and material security. When you feel uncertain or stressed, you need to do something concrete – organize, build, or create something tangible. Your emotional security at work comes from having a stable routine, reliable income, and seeing your work translate into real value. You don\'t do well in chaotic environments where nothing feels solid. The challenge is learning to express your feelings verbally and recognizing that emotional security can also come from growth and change, not just stability.',
                'style' => $defaultTextStyle,
            ],
        ],
        'Air' => [
            'screen1' => [
                'text' => 'Your Air Moon reveals your emotional patterns around career. With an Air Moon, your emotional security at work comes from mental stimulation, communication, and understanding your role intellectually. You need to make sense of your work environment.',
                'style' => $defaultTextStyle,
            ],
            'screen2' => [
                'text' => 'In your career, your Air Moon means you process work-related emotions through thought and conversation. When you feel overwhelmed or confused, you need to talk it through, analyze the situation, or exchange ideas to feel better. Your emotional security at work comes from being understood, having your ideas valued, and engaging in meaningful dialogue about your work. You don\'t do well in environments where you can\'t communicate or where your thoughts are dismissed. The challenge is learning to feel emotions in your body, not just your mind, so you can experience the full depth of what you feel about your career.',
                'style' => $defaultTextStyle,
            ],
        ],
        'Water' => [
            'screen1' => [
                'text' => 'Your Water Moon reveals your emotional patterns around career. With a Water Moon, your emotional security at work comes from feeling emotionally safe, having meaningful connections, and working in an environment that honors your sensitivity.',
                'style' => $defaultTextStyle,
            ],
            'screen2' => [
                'text' => 'In your career, your Water Moon means you process work-related emotions deeply and intuitively. When you feel stressed or overwhelmed, you need time alone to process, but also need emotional support and understanding from colleagues. Your emotional security at work comes from feeling truly seen, having your feelings validated, and working in an environment where you can be authentic. You don\'t do well in emotionally cold or competitive environments where feelings are dismissed. The challenge is learning to protect your emotional boundaries so you don\'t absorb the stress and emotions of others, while still maintaining your natural empathy.',
                'style' => $defaultTextStyle,
            ],
        ],
    ],
    'finance' => [
        'Fire' => [
            'screen1' => [
                'text' => 'Your Fire Moon reveals your emotional patterns around finances. With a Fire Moon, your emotional security around money comes from feeling empowered, taking financial action, and seeing your money create opportunities. You need to feel active in your financial life.',
                'style' => $defaultTextStyle,
            ],
            'screen2' => [
                'text' => 'In your finances, your Fire Moon means you process money-related emotions through action and risk-taking. When you feel financially stressed, you may be tempted to make impulsive decisions or take action to feel better. Your emotional security around money comes from being able to invest, spend on things that excite you, and see your money working actively. You don\'t do well with overly conservative approaches that require endless waiting. The challenge is learning patience for long-term financial strategies and recognizing that some financial security requires planning, not just action.',
                'style' => $defaultTextStyle,
            ],
        ],
        'Earth' => [
            'screen1' => [
                'text' => 'Your Earth Moon reveals your emotional patterns around finances. With an Earth Moon, your emotional security around money comes from stability, savings, and tangible financial security. You need to see concrete evidence that you\'re financially safe.',
                'style' => $defaultTextStyle,
            ],
            'screen2' => [
                'text' => 'In your finances, your Earth Moon means you process money-related emotions through practical actions like saving, budgeting, and building security. When you feel financially uncertain, you need to take concrete steps to feel better – organize your finances, pay off debt, or build savings. Your emotional security around money comes from having a solid financial foundation, reliable income, and seeing your money translate into material security. You don\'t do well with financial instability or uncertainty. The challenge is learning that some financial growth requires taking calculated risks and that change doesn\'t always mean loss.',
                'style' => $defaultTextStyle,
            ],
        ],
        'Air' => [
            'screen1' => [
                'text' => 'Your Air Moon reveals your emotional patterns around finances. With an Air Moon, your emotional security around money comes from understanding your finances intellectually, having financial conversations, and making sense of your money situation.',
                'style' => $defaultTextStyle,
            ],
            'screen2' => [
                'text' => 'In your finances, your Air Moon means you process money-related emotions through thought and discussion. When you feel financially stressed, you need to talk it through, research options, or analyze your situation to feel better. Your emotional security around money comes from understanding your financial picture, having your financial ideas valued, and engaging in meaningful dialogue about money. You don\'t do well when you can\'t understand or discuss your financial situation. The challenge is learning to feel the emotional weight of financial decisions, not just think about them, so you can make choices that honor both your mind and your feelings.',
                'style' => $defaultTextStyle,
            ],
        ],
        'Water' => [
            'screen1' => [
                'text' => 'Your Water Moon reveals your emotional patterns around finances. With a Water Moon, your emotional security around money comes from feeling emotionally safe about your financial situation and having your financial needs understood and honored.',
                'style' => $defaultTextStyle,
            ],
            'screen2' => [
                'text' => 'In your finances, your Water Moon means you process money-related emotions deeply and intuitively. When you feel financially stressed, you may absorb the anxiety around you and need time alone to process your feelings. Your emotional security around money comes from feeling that your financial needs are valid, having your feelings about money understood, and working with people who honor your sensitivity around financial matters. You don\'t do well in financially aggressive or competitive environments. The challenge is learning to protect your emotional boundaries around money and recognizing that financial security can be built through both emotional awareness and practical action.',
                'style' => $defaultTextStyle,
            ],
        ],
    ],
    'love' => [
        'Fire' => [
            'screen1' => [
                'text' => 'Your Fire Moon reveals your emotional patterns around love. With a Fire Moon, your emotional security in relationships comes from passion, excitement, and the ability to express your feelings through action. You need to feel alive in your love life.',
                'style' => $defaultTextStyle,
            ],
            'screen2' => [
                'text' => 'In your love life, your Fire Moon means you process relationship emotions through action and expression. When you feel something for someone, you want to act on it immediately – pursue, express, or show your feelings. Your emotional security in relationships comes from being able to express your passion, experience excitement together, and see your feelings reciprocated through action. You don\'t do well with partners who are emotionally distant or who expect you to wait indefinitely. The challenge is learning patience for partners who move at a different emotional pace and recognizing that love sometimes requires slowing down to truly connect.',
                'style' => $defaultTextStyle,
            ],
        ],
        'Earth' => [
            'screen1' => [
                'text' => 'Your Earth Moon reveals your emotional patterns around love. With an Earth Moon, your emotional security in relationships comes from stability, reliability, and tangible expressions of love. You need to see concrete evidence that you\'re cared for.',
                'style' => $defaultTextStyle,
            ],
            'screen2' => [
                'text' => 'In your love life, your Earth Moon means you process relationship emotions through practical actions and material security. When you feel uncertain in a relationship, you need concrete proof of love – time together, acts of service, or material gestures. Your emotional security in relationships comes from having a stable, reliable partner and seeing your relationship translate into something tangible and lasting. You don\'t do well with partners who are inconsistent or who can\'t provide emotional stability. The challenge is learning to express your feelings verbally and recognizing that some relationship growth requires emotional risk, not just practical security.',
                'style' => $defaultTextStyle,
            ],
        ],
        'Air' => [
            'screen1' => [
                'text' => 'Your Air Moon reveals your emotional patterns around love. With an Air Moon, your emotional security in relationships comes from communication, mental connection, and understanding your partner intellectually. You need to talk through your feelings.',
                'style' => $defaultTextStyle,
            ],
            'screen2' => [
                'text' => 'In your love life, your Air Moon means you process relationship emotions through thought and conversation. When you feel something in a relationship, you need to talk about it, analyze it, or exchange ideas to fully understand it. Your emotional security in relationships comes from being understood, having your thoughts validated, and engaging in meaningful dialogue with your partner. You don\'t do well with partners who can\'t communicate or who dismiss your need to talk through feelings. The challenge is learning to feel love in your body, not just your mind, so you can experience the full depth of emotional connection.',
                'style' => $defaultTextStyle,
            ],
        ],
        'Water' => [
            'screen1' => [
                'text' => 'Your Water Moon reveals your emotional patterns around love. With a Water Moon, your emotional security in relationships comes from deep emotional connection, trust, and feeling truly seen and understood. You need emotional intimacy to feel safe.',
                'style' => $defaultTextStyle,
            ],
            'screen2' => [
                'text' => 'In your love life, your Water Moon means you process relationship emotions deeply and intuitively. When you feel something in a relationship, you experience it fully and need time to process the depth of your feelings. Your emotional security in relationships comes from feeling truly seen, having your feelings honored, and creating profound emotional bonds with your partner. You don\'t do well with partners who are emotionally unavailable or who dismiss your sensitivity. The challenge is learning to protect your emotional boundaries so you don\'t absorb your partner\'s emotions as your own, while still maintaining your natural capacity for deep connection.',
                'style' => $defaultTextStyle,
            ],
        ],
    ],
    'general' => [
        'Fire' => [
            'screen1' => [
                'text' => 'Your Fire Moon reveals your emotional patterns in life. With a Fire Moon, your emotional security comes from feeling energized, taking action, and experiencing passion in all areas of your life. You need to feel alive and engaged.',
                'style' => $defaultTextStyle,
            ],
            'screen2' => [
                'text' => 'In your overall life patterns, your Fire Moon means you process emotions through action and expression. When you feel something, you want to act on it immediately rather than sitting with it. Your emotional security comes from being able to express your feelings, take initiative, and see your emotions create momentum in your life. You don\'t do well when you feel stuck or unable to act on your feelings. The challenge is learning to pause and reflect before reacting, so your emotional responses serve you rather than control you, while still honoring your need for action and expression.',
                'style' => $defaultTextStyle,
            ],
        ],
        'Earth' => [
            'screen1' => [
                'text' => 'Your Earth Moon reveals your emotional patterns in life. With an Earth Moon, your emotional security comes from stability, routine, and tangible security in all areas of your life. You need to see concrete evidence that you\'re safe.',
                'style' => $defaultTextStyle,
            ],
            'screen2' => [
                'text' => 'In your overall life patterns, your Earth Moon means you process emotions through practical actions and material security. When you feel uncertain, you need to do something concrete to feel better. Your emotional security comes from having a solid foundation, reliable routines, and seeing your efforts translate into tangible results. You don\'t do well when life feels chaotic or uncertain. The challenge is learning that some growth requires change and that emotional security can be built through both stability and adaptation, not just through holding on to what\'s familiar.',
                'style' => $defaultTextStyle,
            ],
        ],
        'Air' => [
            'screen1' => [
                'text' => 'Your Air Moon reveals your emotional patterns in life. With an Air Moon, your emotional security comes from mental stimulation, communication, and understanding your experiences intellectually. You need to make sense of your feelings.',
                'style' => $defaultTextStyle,
            ],
            'screen2' => [
                'text' => 'In your overall life patterns, your Air Moon means you process emotions through thought and conversation. When you feel something, you need to understand it intellectually before you can fully experience it. Your emotional security comes from being able to talk through your feelings, analyze your experiences, and engage in meaningful dialogue about your life. You don\'t do well when you can\'t communicate or make sense of your feelings. The challenge is learning to feel emotions in your body, not just your mind, so you can experience the full depth of what you feel while still honoring your need for mental understanding.',
                'style' => $defaultTextStyle,
            ],
        ],
        'Water' => [
            'screen1' => [
                'text' => 'Your Water Moon reveals your emotional patterns in life. With a Water Moon, your emotional security comes from deep emotional connection, trust, and feeling safe to be vulnerable. You need emotional safety in all areas of your life.',
                'style' => $defaultTextStyle,
            ],
            'screen2' => [
                'text' => 'In your overall life patterns, your Water Moon means you process emotions deeply and intuitively. When you feel something, you experience it fully and need time alone to process the depth of your feelings. Your emotional security comes from feeling truly seen, having your feelings validated, and creating environments where you can be authentic. You don\'t do well in emotionally cold or dismissive environments. The challenge is learning to protect your emotional boundaries so you don\'t absorb the emotions of others, while still maintaining your natural empathy and capacity for deep connection.',
                'style' => $defaultTextStyle,
            ],
        ],
    ],
];
