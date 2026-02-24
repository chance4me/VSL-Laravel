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
        // Screen 1: Introduction
        'screen1' => [
            'segments' => [
                [
                    'text' => "So [NAME], we've now covered the three most important placements in your chart – your Sun, your Rising, and your Moon.",
                    'style' => $fontStyles['yellowBig'],
                ],
                [
                    'text' => "You also mentioned that right now, your biggest concern is around love and relationships.\nBased on your chart, this makes complete sense.",
                    'style' => $fontStyles['italic'],
                ],
            ],
        ],
        // Screen 2: Why love matters for you
        'screen2' => [
            'segments' => [
                [
                    'text' => "Because for you, love isn't just romance.\nIt's emotional safety. It's identity. It's your mirror.",
                    'style' => $fontStyles['yellowBig'],
                ],
                [
                    'text' => "It's the place where you either feel chosen and understood – or exposed, unseen, and alone.\nAnd the tension you're feeling in love right now isn't happening by accident.\nYour chart shows exactly why this pattern keeps repeating the way it does.",
                    'style' => $fontStyles['italic'],
                ],
            ],
        ],
        // Screen 3: Bridge after SUN block → "tension isn't just mental"
        'screen3' => [
            'segments' => [
                [
                    'text' => "And this relationship tension isn't just mental – it's emotional.",
                    'style' => $fontStyles['yellowBig'],
                ],
            ],
        ],
        // Screen 4: After MOON block → emotional response
        'screen4' => [
            'segments' => [
                [
                    'text' => "This is why relationship pressure doesn't just create stress for you.",
                    'style' => $fontStyles['yellowBig'],
                ],
                [
                    'text' => "It creates a very specific emotional response that most people around you don't fully understand.",
                    'style' => $fontStyles['italic'],
                ],
            ],
        ],
        // Screen 5: Deeper patterns / other placements
        'screen5' => [
            'segments' => [
                [
                    'text' => "But here's what matters most, [NAME].\nThe patterns you're experiencing in love aren't explained by your Sun, Rising, and Moon alone.",
                    'style' => $fontStyles['yellowBig'],
                ],
                [
                    'text' => "There are other placements in your chart – placements we haven't looked at yet – that reveal the deeper story about how you bond, what you're drawn to, and what you truly need to feel secure with someone.",
                    'style' => $fontStyles['italic'],
                ],
            ],
        ],
        // Screen 6: Surprise element
        'screen6' => [
            'segments' => [
                [
                    'text' => "And this is where things usually surprise people.\nYour greatest relationship breakthroughs may not come from trying harder to be \"better.\"",
                    'style' => $fontStyles['yellowBig'],
                ],
                [
                    'text' => "They may come from seeing the hidden dynamic you've been loyal to – and choosing a different kind of connection.",
                    'style' => $fontStyles['italic'],
                ],
            ],
        ],
        // Screen 7: Evidence / hints
        'screen7' => [
            'segments' => [
                [
                    'text' => "You've likely already seen hints of this.",
                    'style' => $fontStyles['yellowBig'],
                ],
                [
                    'text' => "Moments where love felt effortless with someone unexpected… or where chemistry pulled you toward something that later cost you.\nThat wasn't random.\nThat was your chart at work – and it's explainable now.",
                    'style' => $fontStyles['italic'],
                ],
            ],
        ],
        // Screen 8: Closing
        'screen8' => [
            'segments' => [
                [
                    'text' => "But understanding why these patterns exist is only the first step.",
                    'style' => $fontStyles['yellowBig'],
                ],
                [
                    'text' => "The real question is what to do about them – and that's what we need to look at next.",
                    'style' => $fontStyles['italic'],
                ],
            ],
        ],
    ],

    'career' => [
        // Screen 1: Introduction
        'screen1' => [
            'segments' => [
                [
                    'text' => "So [NAME], we've now covered the three most important placements in your chart – your Sun, your Rising, and your Moon.",
                    'style' => $fontStyles['yellowBig'],
                ],
                [
                    'text' => "You also mentioned that right now, your biggest concern is around your work or career direction.\nBased on your chart, this makes complete sense.",
                    'style' => $fontStyles['italic'],
                ],
            ],
        ],
        // Screen 2: Why career matters for you
        'screen2' => [
            'segments' => [
                [
                    'text' => "Because for you, work isn't just about productivity or income.\nIt's about purpose. It's about competence.",
                    'style' => $fontStyles['yellowBig'],
                ],
                [
                    'text' => "It's about whether what you're doing actually reflects who you are – or whether you're slowly drifting away from yourself.\nAnd the tension you're feeling around your career right now isn't happening by accident.\nYour chart shows exactly why this pressure is showing up the way it is.",
                    'style' => $fontStyles['italic'],
                ],
            ],
        ],
        // Screen 3: Bridge after SUN block → "tension isn't just mental"
        'screen3' => [
            'segments' => [
                [
                    'text' => "And this career tension isn't just mental – it's emotional.",
                    'style' => $fontStyles['yellowBig'],
                ],
            ],
        ],
        // Screen 4: After MOON block → emotional response
        'screen4' => [
            'segments' => [
                [
                    'text' => "This is why work stress doesn't just feel frustrating for you.",
                    'style' => $fontStyles['yellowBig'],
                ],
                [
                    'text' => "It triggers a deeper emotional response that most people around you don't fully see.",
                    'style' => $fontStyles['italic'],
                ],
            ],
        ],
        // Screen 5: Deeper patterns / other placements
        'screen5' => [
            'segments' => [
                [
                    'text' => "But here's what matters most, [NAME].\nThe patterns you're experiencing in your career aren't explained by your Sun, Rising, and Moon alone.",
                    'style' => $fontStyles['yellowBig'],
                ],
                [
                    'text' => "There are other placements in your chart – placements we haven't explored yet – that reveal where you're meant to apply your energy, how you're meant to contribute, and what kind of work actually sustains you long-term.",
                    'style' => $fontStyles['italic'],
                ],
            ],
        ],
        // Screen 6: Surprise element
        'screen6' => [
            'segments' => [
                [
                    'text' => "And this is where things usually surprise people.\nYour next career breakthrough may not come from pushing harder in the same direction.",
                    'style' => $fontStyles['yellowBig'],
                ],
                [
                    'text' => "It may come from recognizing a strength you've undervalued – or a path you've dismissed because it didn't match your original plan.",
                    'style' => $fontStyles['italic'],
                ],
            ],
        ],
        // Screen 7: Evidence / hints
        'screen7' => [
            'segments' => [
                [
                    'text' => "You've likely already seen hints of this.",
                    'style' => $fontStyles['yellowBig'],
                ],
                [
                    'text' => "Moments where work felt effortless, absorbing, or oddly satisfying… even if it didn't look impressive on paper.\nThat wasn't a coincidence.\nThat was your chart at work.",
                    'style' => $fontStyles['italic'],
                ],
            ],
        ],
        // Screen 8: Closing
        'screen8' => [
            'segments' => [
                [
                    'text' => "But recognizing the pattern is only half the answer.",
                    'style' => $fontStyles['yellowBig'],
                ],
                [
                    'text' => "Understanding what to do about it – that's what we need to look at next.",
                    'style' => $fontStyles['italic'],
                ],
            ],
        ],
    ],

    'general' => [
        // Screen 1: Introduction
        'screen1' => [
            'segments' => [
                [
                    'text' => "So [NAME], we've now covered the three most important placements in your chart – your Sun, your Rising, and your Moon.",
                    'style' => $fontStyles['yellowBig'],
                ],
                [
                    'text' => "You also mentioned that right now, you're feeling uncertain or unsettled about your life overall.\nBased on your chart, this makes complete sense.",
                    'style' => $fontStyles['italic'],
                ],
            ],
        ],
        // Screen 2: Why it matters
        'screen2' => [
            'segments' => [
                [
                    'text' => "Because this isn't about one problem.\nIt's about direction. It's about alignment.",
                    'style' => $fontStyles['yellowBig'],
                ],
                [
                    'text' => "It's about that quiet sense that something feels off, even if you can't fully explain why.\nAnd the unease you're experiencing right now isn't random.\nYour chart shows exactly why this feeling of tension or transition is surfacing the way it is.",
                    'style' => $fontStyles['italic'],
                ],
            ],
        ],
        // Screen 3: Bridge after SUN block → "uncertainty isn't just mental"
        'screen3' => [
            'segments' => [
                [
                    'text' => "And this sense of uncertainty isn't just mental – it's emotional.",
                    'style' => $fontStyles['yellowBig'],
                ],
            ],
        ],
        // Screen 4: After MOON block → emotional response
        'screen4' => [
            'segments' => [
                [
                    'text' => "This is why this phase doesn't just feel confusing.",
                    'style' => $fontStyles['yellowBig'],
                ],
                [
                    'text' => "It feels destabilizing in a way that's hard to articulate to others.",
                    'style' => $fontStyles['italic'],
                ],
            ],
        ],
        // Screen 5: Deeper patterns / other placements
        'screen5' => [
            'segments' => [
                [
                    'text' => "But here's what matters most, [NAME].\nWhat you're moving through right now isn't explained by your Sun, Rising, and Moon alone.",
                    'style' => $fontStyles['yellowBig'],
                ],
                [
                    'text' => "There are other placements in your chart – placements we haven't explored yet – that reveal where your energy is being pulled, why old structures are no longer working, and what kind of life actually supports you now.",
                    'style' => $fontStyles['italic'],
                ],
            ],
        ],
        // Screen 6: Surprise element
        'screen6' => [
            'segments' => [
                [
                    'text' => "And this is where things usually surprise people.\nClarity doesn't always come from making a big decision.",
                    'style' => $fontStyles['yellowBig'],
                ],
                [
                    'text' => "Sometimes it comes from recognizing that you've outgrown a version of yourself – and that the discomfort you feel is a signal, not a failure.",
                    'style' => $fontStyles['italic'],
                ],
            ],
        ],
        // Screen 7: Evidence / hints
        'screen7' => [
            'segments' => [
                [
                    'text' => "You've likely already felt hints of this.",
                    'style' => $fontStyles['yellowBig'],
                ],
                [
                    'text' => "Moments of restlessness, boredom, or quiet dissatisfaction… even when things looked \"fine\" from the outside.\nThat wasn't imagination.\nThat was your chart speaking – and it's something we can understand.",
                    'style' => $fontStyles['italic'],
                ],
            ],
        ],
        // Screen 8: Closing
        'screen8' => [
            'segments' => [
                [
                    'text' => "But recognizing the pattern is only half the answer.",
                    'style' => $fontStyles['yellowBig'],
                ],
                [
                    'text' => "Understanding what to do about it – that's what we need to look at next.",
                    'style' => $fontStyles['italic'],
                ],
            ],
        ],
    ],

    'finance' => [
        // Screen 1: Introduction
        'screen1' => [
            'segments' => [
                [
                    'text' => "So [NAME], we've now covered the three most important placements in your chart – your Sun, your Rising, and your Moon.",
                    'style' => $fontStyles['yellowBig'],
                ],
                [
                    'text' => "You also mentioned that right now, your biggest concern is around money and finances.\nBased on your chart, this makes complete sense.",
                    'style' => $fontStyles['italic'],
                ],
            ],
        ],
        // Screen 2: Why finance matters
        'screen2' => [
            'segments' => [
                [
                    'text' => "Money doesn't just affect your bank account – it affects how safe you feel, how much control you have over your life, and whether you feel stuck or free.",
                    'style' => $fontStyles['yellowBig'],
                ],
                [
                    'text' => "And the tension you're feeling around money right now isn't happening by accident.\nYour chart shows exactly why this pressure is showing up the way it is.",
                    'style' => $fontStyles['italic'],
                ],
            ],
        ],
        // Screen 3: Bridge after SUN block → "tension isn't just mental"
        'screen3' => [
            'segments' => [
                [
                    'text' => "And this financial tension isn't just mental – it's emotional.",
                    'style' => $fontStyles['yellowBig'],
                ],
            ],
        ],
        // Screen 4: After MOON block → emotional response
        'screen4' => [
            'segments' => [
                [
                    'text' => "This is why financial pressure doesn't just create stress for you.",
                    'style' => $fontStyles['yellowBig'],
                ],
                [
                    'text' => "It creates a very specific emotional response that most people around you don't fully understand.",
                    'style' => $fontStyles['italic'],
                ],
            ],
        ],
        // Screen 5: Deeper patterns / other placements
        'screen5' => [
            'segments' => [
                [
                    'text' => "But here's what matters most, [NAME].\nThe financial patterns you're experiencing right now aren't explained by your Sun, Rising, and Moon alone.",
                    'style' => $fontStyles['yellowBig'],
                ],
                [
                    'text' => "There are other placements in your chart – placements we haven't looked at yet – that reveal the deeper story about money, resources, and abundance in your life.",
                    'style' => $fontStyles['italic'],
                ],
            ],
        ],
        // Screen 6: Surprise element
        'screen6' => [
            'segments' => [
                [
                    'text' => "And this is where things usually surprise people.\nYour biggest financial opportunities may not come from where you've been pushing the hardest.",
                    'style' => $fontStyles['yellowBig'],
                ],
                [
                    'text' => "They may come from areas you've underestimated.\nFrom certain types of work, specific environments, or particular connections that don't look impressive on the surface – but are actually aligned with your chart.",
                    'style' => $fontStyles['italic'],
                ],
            ],
        ],
        // Screen 7: Evidence / hints
        'screen7' => [
            'segments' => [
                [
                    'text' => "You've likely already seen hints of this.",
                    'style' => $fontStyles['yellowBig'],
                ],
                [
                    'text' => "Moments where money came through a person, a situation, or an opportunity that didn't make logical sense at the time – but worked anyway.",
                    'style' => $fontStyles['italic'],
                ],
            ],
        ],
        // Screen 8: Closing
        'screen8' => [
            'segments' => [
                [
                    'text' => "That wasn't a coincidence. That was your chart revealing the path.",
                    'style' => $fontStyles['yellowBig'],
                ],
                [
                    'text' => "But understanding where the opportunities are is only the first step. Knowing how to act on them – that's what we need to look at next.",
                    'style' => $fontStyles['italic'],
                ],
            ],
        ],
    ],
];
