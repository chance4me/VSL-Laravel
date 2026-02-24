<?php

// Import font styles
$fontStyles = require __DIR__ . '/../fontStyles.php';

/**
 * CLOSE SALES PAGE
 * Contains concern-specific text for the sales page CTA card.
 * Structure: [concern] => ['screen1' => ['segments' => [...]]]
 *
 * Only the paragraphs that vary by concern are stored here.
 * - index 0: Opening paragraph ("Those [adj] concerns...")
 * - index 1: Choice paragraph ("...trying to make sense of your [area]...")
 */

return [
    'love' => [
        'screen1' => [
            'segments' => [
                [
                    'text' => "Those relationship concerns you mentioned aren't random. They're written into your chart. And the fact that you're feeling them right now, that you ended up on this page today, tells me you're ready to finally understand why.",
                    'style' => $fontStyles['italic'],
                ],
                [
                    'text' => "You can leave this page, go back to searching for answers in pieces, trying to make sense of your love life without the complete picture.",
                    'style' => $fontStyles['italic'],
                ],
            ],
        ],
    ],
    'career' => [
        'screen1' => [
            'segments' => [
                [
                    'text' => "Those career concerns you mentioned aren't random. They're written into your chart. And the fact that you're feeling them right now, that you ended up on this page today, tells me you're ready to finally understand why.",
                    'style' => $fontStyles['italic'],
                ],
                [
                    'text' => "You can leave this page, go back to searching for answers in pieces, trying to make sense of your career direction without the complete picture.",
                    'style' => $fontStyles['italic'],
                ],
            ],
        ],
    ],
    'general' => [
        'screen1' => [
            'segments' => [
                [
                    'text' => "That sense of uncertainty you mentioned isn't random. It's written into your chart. And the fact that you're feeling it right now, that you ended up on this page today, tells me you're ready to finally understand why.",
                    'style' => $fontStyles['italic'],
                ],
                [
                    'text' => "You can leave this page, go back to searching for answers in pieces, trying to make sense of your life direction without the complete picture.",
                    'style' => $fontStyles['italic'],
                ],
            ],
        ],
    ],
    'finance' => [
        'screen1' => [
            'segments' => [
                [
                    'text' => "Those financial concerns you mentioned aren't random. They're written into your chart. And the fact that you're feeling them right now, that you ended up on this page today, tells me you're ready to finally understand why.",
                    'style' => $fontStyles['italic'],
                ],
                [
                    'text' => "You can leave this page, go back to searching for answers in pieces, trying to make sense of your financial situation without the complete picture.",
                    'style' => $fontStyles['italic'],
                ],
            ],
        ],
    ],
];
