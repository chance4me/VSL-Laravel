<?php

/**
 * CLOSE CONCERN BLOCK 1
 * Contains closing content for all concerns (first closing block)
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
        'text' => '[NAME], over the last few minutes, we have explored your [SUN_SIGN] Sun, your [RISING_SIGN] Rising, and your Moon in [MOON_SIGN]. And you\'ve seen how these placements connect to your career concerns right now.',
        'style' => $defaultTextStyle,
    ],
    'finance' => [
        'text' => '[NAME], over the last few minutes, we have explored your [SUN_SIGN] Sun, your [RISING_SIGN] Rising, and your Moon in [MOON_SIGN]. And you\'ve seen how these placements connect to your financial concerns right now.',
        'style' => $defaultTextStyle,
    ],
    'love' => [
        'text' => '[NAME], over the last few minutes, we have explored your [SUN_SIGN] Sun, your [RISING_SIGN] Rising, and your Moon in [MOON_SIGN]. And you\'ve seen how these placements connect to your love life concerns right now.',
        'style' => $defaultTextStyle,
    ],
    'general' => [
        'text' => '[NAME], over the last few minutes, we have explored your [SUN_SIGN] Sun, your [RISING_SIGN] Rising, and your Moon in [MOON_SIGN]. And you\'ve seen how these placements connect to your life patterns right now.',
        'style' => $defaultTextStyle,
    ],
];
