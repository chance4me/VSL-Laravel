<?php

/**
 * CLOSE CONCERN BLOCK 2
 * Contains closing content for all concerns (second closing block)
 * Structure: [concern] => ['text' => ..., 'style' => ...]
 * Each subtitle has styles defined
 * NOTE: These blocks do NOT have screen1/screen2 divisions
 */

$defaultTextStyle = [
    'color' => '#FFFFFF',
    'fontSize' => '1.125rem',
    'fontWeight' => 'normal',
    'textShadow' => '0 0 6px rgba(255, 255, 255, 0.25), 0 0 3px rgba(255, 255, 255, 0.15)',
    'fontFamily' => '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif',
];

return [
    'career' => [
        'text' => 'But I need to be honest with you. What we\'ve explored today about your career is only a fraction of what your chart reveals. There are hidden patterns – what astrologers call aspects – that explain why you keep repeating certain cycles in your professional life.',
        'style' => $defaultTextStyle,
    ],
    'finance' => [
        'text' => 'But I need to be honest with you. What we\'ve explored today about your finances is only a fraction of what your chart reveals. There are hidden patterns – what astrologers call aspects – that explain why you keep repeating certain cycles in your financial life.',
        'style' => $defaultTextStyle,
    ],
    'love' => [
        'text' => 'But I need to be honest with you. What we\'ve explored today about your love life is only a fraction of what your chart reveals. There are hidden patterns – what astrologers call aspects – that explain why you keep repeating certain cycles in your relationships.',
        'style' => $defaultTextStyle,
    ],
    'general' => [
        'text' => 'But I need to be honest with you. What we\'ve explored today is only a fraction of what your chart reveals. There are hidden patterns – what astrologers call aspects – that explain why you keep repeating certain cycles in different areas of your life.',
        'style' => $defaultTextStyle,
    ],
];
