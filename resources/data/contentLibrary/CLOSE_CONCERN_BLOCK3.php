<?php

/**
 * CLOSE CONCERN BLOCK 3
 * Contains closing content for all concerns (third closing block)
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
        'text' => 'We also haven\'t looked at the powerful influence the 12 houses are having on different areas of your life, ranging from personal identity and finances to relationships and career – and that\'s where the real clarity about your professional path comes from.',
        'style' => $defaultTextStyle,
    ],
    'finance' => [
        'text' => 'We also haven\'t looked at the powerful influence the 12 houses are having on different areas of your life, ranging from personal identity and finances to relationships and career – and that\'s where the real clarity about your financial patterns comes from.',
        'style' => $defaultTextStyle,
    ],
    'love' => [
        'text' => 'We also haven\'t looked at the powerful influence the 12 houses are having on different areas of your life, ranging from personal identity and finances to relationships and career – and that\'s where the real clarity about your relationship patterns comes from.',
        'style' => $defaultTextStyle,
    ],
    'general' => [
        'text' => 'We also haven\'t looked at the powerful influence the 12 houses are having on different areas of your life, ranging from personal identity and finances to relationships and career – and that\'s where the real clarity comes from.',
        'style' => $defaultTextStyle,
    ],
];
