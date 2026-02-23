<?php

/**
 * CONCERN SUN BLOCK
 * Contains content for all Concern × Sun Sign combinations divided into screen1 and screen2
 * Structure: [concern][sun_sign] => ['screen1' => ..., 'screen2' => ...]
 * Each subtitle has styles defined
 * 
 * NOTE: This file contains ~10% sample content. Complete with all 48 combinations:
 * - 4 concerns: career, finance, love, general
 * - 12 Sun signs: Aries, Taurus, Gemini, Cancer, Leo, Virgo, Libra, Scorpio, Sagittarius, Capricorn, Aquarius, Pisces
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
        'Aries' => [
            'screen1' => [
                'text' => 'Your Aries Sun influences how you approach career in your life. As an Aries, you bring initiative, drive, and a need to lead into your professional path. You thrive when you can take action and move forward quickly.',
                'style' => $defaultTextStyle,
            ],
            'screen2' => [
                'text' => 'In your career, your Aries Sun means you need autonomy and the ability to initiate projects. You don\'t do well in environments where you\'re micromanaged or forced to wait for permission. Your professional fulfillment comes from being able to take charge, make decisions quickly, and see immediate results from your efforts. You\'re at your best when you can channel your competitive drive into achieving goals and breaking new ground in your field. The challenge is learning patience for processes that require time, and recognizing that not every professional situation needs to be a battle to win.',
                'style' => $defaultTextStyle,
            ],
        ],
        'Taurus' => [
            'screen1' => [
                'text' => 'Your Taurus Sun influences how you approach career in your life. As a Taurus, you bring stability, persistence, and a need for tangible results into your professional path. You thrive when you can build something lasting and valuable.',
                'style' => $defaultTextStyle,
            ],
            'screen2' => [
                'text' => 'In your career, your Taurus Sun means you need security and the ability to build something substantial over time. You don\'t do well in environments that are constantly changing or where your efforts don\'t translate into something concrete. Your professional fulfillment comes from creating value, building systems, and seeing your work result in material stability. You\'re at your best when you can work at your own pace, focus on quality over speed, and develop expertise in your field. The challenge is learning to adapt when necessary and recognizing that some change can lead to greater security.',
                'style' => $defaultTextStyle,
            ],
        ],
        // Continue with Gemini, Cancer, Leo, Virgo, Libra, Scorpio, Sagittarius, Capricorn, Aquarius, Pisces for career
    ],
    'finance' => [
        'Aries' => [
            'screen1' => [
                'text' => 'Your Aries Sun influences how you approach finances in your life. As an Aries, you bring action-oriented thinking and a drive to achieve financial independence into your relationship with money. You make financial decisions quickly and confidently.',
                'style' => $defaultTextStyle,
            ],
            'screen2' => [
                'text' => 'In your finances, your Aries Sun means you need to feel in control of your money and able to act on opportunities quickly. You don\'t do well with overly conservative approaches that require endless planning without action. Your financial security comes from being able to take calculated risks, invest in opportunities that excite you, and see your money working actively rather than sitting passively. You\'re at your best when you can make financial decisions independently and see immediate results. The challenge is learning patience for long-term financial strategies and recognizing that some financial security requires waiting and building gradually.',
                'style' => $defaultTextStyle,
            ],
        ],
        // Continue with all other signs for finance
    ],
    'love' => [
        'Aries' => [
            'screen1' => [
                'text' => 'Your Aries Sun influences how you approach love in your life. As an Aries, you bring passion, directness, and a need for excitement into your relationships. You pursue love with the same intensity you bring to everything else.',
                'style' => $defaultTextStyle,
            ],
            'screen2' => [
                'text' => 'In your love life, your Aries Sun means you need a partner who can match your energy and appreciate your direct approach. You don\'t do well with partners who play games or expect you to read their mind. Your romantic fulfillment comes from relationships where you can be yourself, take initiative, and experience passion and adventure together. You\'re at your best when you can pursue someone you\'re interested in and express your feelings openly. The challenge is learning patience for partners who move at a different pace and recognizing that love sometimes requires slowing down to truly connect.',
                'style' => $defaultTextStyle,
            ],
        ],
        // Continue with all other signs for love
    ],
    'general' => [
        'Aries' => [
            'screen1' => [
                'text' => 'Your Aries Sun influences how you approach life in general. As an Aries, you bring initiative, courage, and a drive to be first into all areas of your life. You experience life with urgency and a need to act.',
                'style' => $defaultTextStyle,
            ],
            'screen2' => [
                'text' => 'In your overall life patterns, your Aries Sun means you need freedom to act and the ability to initiate new beginnings. You don\'t do well when you feel blocked, controlled, or forced to wait. Your life fulfillment comes from being able to move forward, take risks, and see immediate results from your efforts. You\'re at your best when you can channel your natural drive into meaningful goals and express your independence. The challenge is learning that some things require patience and that true strength includes knowing when to pause and reflect before acting.',
                'style' => $defaultTextStyle,
            ],
        ],
        // Continue with all other signs for general
    ],
];
