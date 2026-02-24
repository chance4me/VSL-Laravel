<?php

// Import font styles
$fontStyles = require __DIR__ . '/../fontStyles.php';

/**
 * CONCERN FOCUS
 * Contains the main concern template text for all 4 concerns
 * Structure: [concern] => ['screen1' => ..., 'screen2' => ..., ...]
 * Each screen has segments with styles
 *
 * The SUN PSYCHOLOGY BLOCK and MOON ELEMENT RESPONSE LINE are in separate files
 * (CONCERN_SUN_BLOCK.php and CONCERN_MOON_BLOCK.php) and are referenced via _contentLibraryRef
 */

return [
    'love' => [
        'screen1' => [
            'segments' => [
                [
                    'text' => "your love and relationships",
                    'style' => $fontStyles['yellowBig'],
                ],
            ],
        ],
    ],
    'finance' => [
        'screen1' => [
            'segments' => [
                [
                    'text' => "your money and finances",
                    'style' => $fontStyles['yellowBig'],
                ],
            ],
        ],
    ],
    'career' => [
        'screen1' => [
            'segments' => [
                [
                    'text' => "your work and career",
                    'style' => $fontStyles['yellowBig'],
                ],
            ],
        ],
    ],
    'general' => [
        'screen1' => [
            'segments' => [
                [
                    'text' => "your situation in life",
                    'style' => $fontStyles['yellowBig'],
                ],
            ],
        ],
    ],
];
