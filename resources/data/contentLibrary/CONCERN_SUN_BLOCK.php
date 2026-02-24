<?php

// Import font styles
$fontStyles = require __DIR__ . '/../fontStyles.php';

/**
 * CONCERN SUN BLOCK
 * Contains content for all Concern × Sun Sign combinations
 * Structure: [concern][sun_sign] => ['screen1' => [...], 'screen2' => [...]]
 * Each screen has 2 segments: yellowBig headline + italic body
 *
 * Total combinations: 4 concerns × 12 Sun signs = 48
 * - 4 concerns: love, career, general, finance
 * - 12 Sun signs: Aries, Taurus, Gemini, Cancer, Leo, Virgo, Libra, Scorpio, Sagittarius, Capricorn, Aquarius, Pisces
 */

return [
    'love' => [
        'Aries' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "Your Aries Sun creates a relationship with love that's rooted in momentum and immediacy. You don't want love that hesitates – you want connection that moves, acts, and chooses.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When love feels stalled or uncertain, it triggers frustration and a fear of being held back.\nYou fall fast, engage fully, and lead with instinct. But when things slow down, you may push, react, or act before understanding what you're really feeling.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
            'screen2' => [
                'segments' => [
                    [
                        'text' => "You've beaten yourself up about this. Wondered why patience feels so hard in relationships.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "But that's not how your system works.\nYou need movement to feel emotionally alive.\nWhen love is active and responsive, connection flows.\nWhen it stalls, everything tightens.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Taurus' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "Your Taurus Sun creates a relationship with love that's about safety and consistency. You don't want drama – you want reliability you can trust.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When love feels unstable, it registers as physical tension and emotional anxiety.\nYou commit deeply and slowly. But you may stay too long in relationships that no longer nourish you because familiarity feels safer than change.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
            'screen2' => [
                'segments' => [
                    [
                        'text' => "You've beaten yourself up about this. Wondered why letting go feels so difficult.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "But that's not how your system works.\nYou need emotional security to open.\nWhen love is steady and dependable, connection deepens.\nWhen safety disappears, everything shuts down.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Gemini' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "Your Gemini Sun creates a relationship with love that's rooted in conversation and curiosity. You connect through words, ideas, and shared mental energy.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When love feels dull or repetitive, restlessness appears quickly.\nYou crave stimulation and engagement, but may struggle with follow-through when things feel predictable.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
            'screen2' => [
                'segments' => [
                    [
                        'text' => "You've beaten yourself up about this. Wondered why commitment feels confining.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "But that's not how your system works.\nYou need mental connection to feel bonded.\nWhen love stays curious and alive, connection flows.\nWhen boredom sets in, everything disperses.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Cancer' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "Your Cancer Sun creates a relationship with love that's deeply protective and emotional. You love by caring, nurturing, and holding space.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When love feels unsafe, it hits your sense of belonging and worth.\nYou may give more than you receive or stay out of loyalty rather than fulfillment.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
            'screen2' => [
                'segments' => [
                    [
                        'text' => "You've beaten yourself up about this. Wondered why love feels so heavy.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "But that's not how your system works.\nYou need emotional reciprocity.\nWhen care is mutual, love flows.\nWhen you give without receiving, everything contracts.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Leo' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "Your Leo Sun creates a relationship with love that's tied to appreciation and warmth. You want to feel chosen, cherished, and seen.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When love feels dismissive or unresponsive, it wounds deeply.\nYou love generously, but may overgive to earn recognition.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
            'screen2' => [
                'segments' => [
                    [
                        'text' => "You've beaten yourself up about this. Wondered why love feels unbalanced.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "But that's not how your system works.\nYou need appreciation to open your heart.\nWhen love feels affirming, connection glows.\nWhen you feel invisible, everything dims.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Virgo' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "Your Virgo Sun creates a relationship with love that's rooted in care and usefulness. You show love by helping, fixing, and supporting.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When love feels unacknowledged, self-doubt appears.\nYou may overextend or minimize your needs.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
            'screen2' => [
                'segments' => [
                    [
                        'text' => "You've beaten yourself up about this. Wondered why asking feels so hard.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "But that's not how your system works.\nYou need respect as much as usefulness.\nWhen effort is valued, love flows.\nWhen it's taken for granted, everything tightens.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Libra' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "Your Libra Sun creates a relationship with love that's about balance and partnership. You want harmony and mutual consideration.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When love feels unfair, internal conflict builds.\nYou may compromise too much to keep peace.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
            'screen2' => [
                'segments' => [
                    [
                        'text' => "You've beaten yourself up about this. Wondered why resentment sneaks in.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "But that's not how your system works.\nYou need equality to feel connected.\nWhen love is reciprocal, harmony flows.\nWhen imbalance grows, everything strains.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Scorpio' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "Your Scorpio Sun creates a relationship with love that's intense and all-or-nothing. You seek depth and emotional truth.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When love feels uncertain, vulnerability turns into defensiveness.\nYou may test, withdraw, or control to feel safe.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
            'screen2' => [
                'segments' => [
                    [
                        'text' => "You've beaten yourself up about this. Wondered why love feels risky.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "But that's not how your system works.\nYou need emotional honesty to trust.\nWhen love is deep and transparent, connection transforms.\nWhen trust breaks, everything resists.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Sagittarius' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "Your Sagittarius Sun creates a relationship with love that's tied to freedom and growth. You want love that expands your world.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When love feels limiting, discomfort rises quickly.\nYou may pull away from routines or expectations.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
            'screen2' => [
                'segments' => [
                    [
                        'text' => "You've beaten yourself up about this. Wondered why consistency feels heavy.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "But that's not how your system works.\nYou need space to stay present.\nWhen love allows growth, connection flows.\nWhen you feel confined, everything contracts.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Capricorn' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "Your Capricorn Sun creates a relationship with love that's rooted in commitment and responsibility. You take love seriously.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When love feels uncertain, it triggers fear of failure.\nYou may suppress emotion to stay composed.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
            'screen2' => [
                'segments' => [
                    [
                        'text' => "You've beaten yourself up about this. Wondered why vulnerability feels unsafe.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "But that's not how your system works.\nYou need reliability to soften.\nWhen love feels dependable, connection deepens.\nWhen stability fades, everything tightens.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Aquarius' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "Your Aquarius Sun creates a relationship with love that's about authenticity and individuality. You need space to be yourself.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When love feels controlling, resistance appears.\nYou may detach to preserve autonomy.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
            'screen2' => [
                'segments' => [
                    [
                        'text' => "You've beaten yourself up about this. Wondered why closeness feels threatening.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "But that's not how your system works.\nYou need freedom within connection.\nWhen love respects individuality, intimacy flows.\nWhen conformity is demanded, everything rebels.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Pisces' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "Your Pisces Sun creates a relationship with love that's emotional and idealistic. You love through compassion and imagination.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When love disappoints, it hits deeply.\nYou may over-idealize or lose yourself in others.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
            'screen2' => [
                'segments' => [
                    [
                        'text' => "You've beaten yourself up about this. Wondered why boundaries feel elusive.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "But that's not how your system works.\nYou need emotional safety and belief.\nWhen love feels meaningful and mutual, connection flows.\nWhen illusion replaces reality, everything dissolves.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
    ],

    'career' => [
        'Aries' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "Your Aries Sun creates a relationship with work that's rooted in action and momentum. You don't want a role that waits – you want to initiate, lead, and move things forward.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When work feels stalled or controlled, frustration rises quickly.\nYou thrive when you can act on instinct and see immediate impact. But delays, bureaucracy, or being micromanaged drain you fast.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
            'screen2' => [
                'segments' => [
                    [
                        'text' => "You've beaten yourself up about this. Wondered why patience feels so difficult in professional settings.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "But that's not how your system works.\nYou need movement to feel purposeful.\nWhen work allows initiative, progress flows.\nWhen it stalls, everything tightens.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Taurus' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "Your Taurus Sun creates a relationship with work that's about stability and reliability. You want something solid you can build on.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When work feels uncertain, it creates physical stress and quiet anxiety.\nYou're loyal and consistent, but may stay too long in roles that feel safe but unfulfilling.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
            'screen2' => [
                'segments' => [
                    [
                        'text' => "You've beaten yourself up about this. Wondered why change feels so risky.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "But that's not how your system works.\nYou need security to build confidently.\nWhen work feels dependable, effort compounds.\nWhen safety disappears, everything shuts down.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Gemini' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "Your Gemini Sun creates a relationship with work that's tied to learning and mental engagement. You want variety, stimulation, and flexibility.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When work becomes repetitive, restlessness sets in.\nYou juggle ideas and opportunities easily, but focus can feel confining.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
            'screen2' => [
                'segments' => [
                    [
                        'text' => "You've beaten yourself up about this. Wondered why committing to one path feels so hard.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "But that's not how your system works.\nYou need intellectual movement to stay motivated.\nWhen work stays engaging, productivity flows.\nWhen boredom takes over, everything scatters.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Cancer' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "Your Cancer Sun creates a relationship with work that's emotional and protective. You want to feel useful and needed.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When work feels cold or transactional, motivation drops.\nYou may stay in draining environments out of loyalty or responsibility.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
            'screen2' => [
                'segments' => [
                    [
                        'text' => "You've beaten yourself up about this. Wondered why work feels so emotionally heavy.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "But that's not how your system works.\nYou need emotional safety to thrive.\nWhen work feels supportive, contribution flows.\nWhen care isn't reciprocated, everything contracts.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Leo' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "Your Leo Sun creates a relationship with work that's tied to recognition and self-expression. You want to contribute in ways that are seen and valued.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When work feels thankless, energy fades.\nYou're drawn to roles that let you shine, sometimes at the expense of stability.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
            'screen2' => [
                'segments' => [
                    [
                        'text' => "You've beaten yourself up about this. Wondered why routine feels draining.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "But that's not how your system works.\nYou need appreciation to stay engaged.\nWhen work recognizes your contribution, motivation flows.\nWhen you feel invisible, everything dims.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Virgo' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "Your Virgo Sun creates a relationship with work that's rooted in competence and service. You want to be genuinely useful.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When work feels inefficient or undervalued, self-criticism rises.\nYou may overwork, undercharge, or delay action until things feel perfect.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
            'screen2' => [
                'segments' => [
                    [
                        'text' => "You've beaten yourself up about this. Wondered why confidence feels conditional.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "But that's not how your system works.\nYou need mastery to feel purposeful.\nWhen your skills are respected, productivity flows.\nWhen doubt takes over, everything stalls.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Libra' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "Your Libra Sun creates a relationship with work that's about balance and collaboration. You want fairness and mutual respect.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When work feels unjust, internal tension builds.\nYou may avoid conflict to keep peace, even at your own expense.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
            'screen2' => [
                'segments' => [
                    [
                        'text' => "You've beaten yourself up about this. Wondered why asserting yourself feels hard.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "But that's not how your system works.\nYou need equity to stay engaged.\nWhen work feels fair, cooperation flows.\nWhen imbalance grows, everything strains.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Scorpio' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "Your Scorpio Sun creates a relationship with work that's intense and purposeful. You want depth and control over your output.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When work feels shallow or manipulative, resistance appears.\nYou may withdraw or sever ties abruptly to protect yourself.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
            'screen2' => [
                'segments' => [
                    [
                        'text' => "You've beaten yourself up about this. Wondered why trust feels risky.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "But that's not how your system works.\nYou need autonomy and meaning.\nWhen work feels authentic, power flows.\nWhen control is lost, everything resists.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Sagittarius' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "Your Sagittarius Sun creates a relationship with work that's tied to growth and possibility. You want expansion.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When work feels limiting, motivation evaporates.\nYou may abandon stable roles for freedom or exploration.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
            'screen2' => [
                'segments' => [
                    [
                        'text' => "You've beaten yourself up about this. Wondered why consistency feels heavy.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "But that's not how your system works.\nYou need growth to stay inspired.\nWhen work feels expansive, effort flows.\nWhen confined, everything contracts.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Capricorn' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "Your Capricorn Sun creates a relationship with work that's about achievement and responsibility. You measure worth through progress.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When work feels directionless, self-pressure intensifies.\nYou may overwork or suppress emotion to stay productive.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
            'screen2' => [
                'segments' => [
                    [
                        'text' => "You've beaten yourself up about this. Wondered why rest feels unsafe.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "But that's not how your system works.\nYou need structure and progress.\nWhen goals are clear, productivity flows.\nWhen direction is lost, everything tightens.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Aquarius' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "Your Aquarius Sun creates a relationship with work that's about originality and independence. You want to do things differently.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When work feels conventional, resistance grows.\nYou may detach or disengage to preserve autonomy.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
            'screen2' => [
                'segments' => [
                    [
                        'text' => "You've beaten yourself up about this. Wondered why fitting in feels impossible.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "But that's not how your system works.\nYou need authenticity to contribute fully.\nWhen work aligns with your vision, innovation flows.\nWhen conformity is forced, everything rebels.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Pisces' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "Your Pisces Sun creates a relationship with work that's meaning-driven and intuitive. You want to feel connected to what you do.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When work feels hollow, motivation dissolves.\nYou may drift or disengage in roles you don't believe in.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
            'screen2' => [
                'segments' => [
                    [
                        'text' => "You've beaten yourself up about this. Wondered why discipline feels elusive.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "But that's not how your system works.\nYou need meaning to stay present.\nWhen work aligns with your values, creativity flows.\nWhen belief is lost, everything fades.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
    ],

    'general' => [
        'Aries' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "Your Aries Sun creates a core drive toward action, independence, and forward motion. You're wired to initiate, decide, and move.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When life feels stalled or constrained, frustration rises quickly.\nYou're at your best when you're choosing your own direction and acting on instinct. But when progress slows or permission is required, irritation and restlessness build.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
            'screen2' => [
                'segments' => [
                    [
                        'text' => "You've beaten yourself up about this. Wondered why slowing down feels so uncomfortable.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "But that's not how your system works.\nYou need momentum to feel alive.\nWhen life allows action, confidence flows.\nWhen movement stops, everything tightens.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Taurus' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "Your Taurus Sun creates a core need for stability and continuity. You're built to settle in, build gradually, and trust what's familiar.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When life feels unpredictable, anxiety shows up physically.\nYou commit deeply once you feel safe, but change can feel threatening even when it's necessary.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
            'screen2' => [
                'segments' => [
                    [
                        'text' => "You've beaten yourself up about this. Wondered why letting go feels so hard.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "But that's not how your system works.\nYou need security to open.\nWhen life feels stable, growth flows.\nWhen safety disappears, everything shuts down.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Gemini' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "Your Gemini Sun creates a core drive toward curiosity and connection. You're here to explore ideas, learn constantly, and exchange perspectives.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When life feels repetitive, restlessness appears.\nYou thrive on mental stimulation, but may scatter energy when bored.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
            'screen2' => [
                'segments' => [
                    [
                        'text' => "You've beaten yourself up about this. Wondered why focus feels limiting.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "But that's not how your system works.\nYou need variety to stay engaged.\nWhen life stays mentally alive, clarity flows.\nWhen boredom sets in, everything disperses.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Cancer' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "Your Cancer Sun creates a core need for emotional safety and belonging. You move through life by sensing what feels secure.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When safety feels threatened, you retreat or protect.\nYou carry responsibility for others naturally, sometimes at the cost of yourself.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
            'screen2' => [
                'segments' => [
                    [
                        'text' => "You've beaten yourself up about this. Wondered why you feel so affected by others.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "But that's not how your system works.\nYou need emotional security to thrive.\nWhen life feels supportive, strength flows.\nWhen safety is lost, everything contracts.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Leo' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "Your Leo Sun creates a core drive toward expression and significance. You're here to shine and contribute from the heart.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When you feel unseen, confidence fades.\nYou give generously, but lack of recognition can wound deeply.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
            'screen2' => [
                'segments' => [
                    [
                        'text' => "You've beaten yourself up about this. Wondered why validation matters so much.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "But that's not how your system works.\nYou need appreciation to stay open.\nWhen life reflects your value, vitality flows.\nWhen you feel invisible, everything dims.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Virgo' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "Your Virgo Sun creates a core drive toward improvement and usefulness. You feel grounded when you're contributing meaningfully.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When you feel ineffective, self-criticism rises.\nYou notice flaws instinctively, often turning that lens inward.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
            'screen2' => [
                'segments' => [
                    [
                        'text' => "You've beaten yourself up about this. Wondered why you're so hard on yourself.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "But that's not how your system works.\nYou need purpose to feel worthy.\nWhen your efforts matter, calm flows.\nWhen usefulness is questioned, everything tightens.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Libra' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "Your Libra Sun creates a core need for harmony and balance. You're sensitive to dynamics and fairness.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When life feels conflicted, internal tension builds.\nYou may prioritize peace over authenticity.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
            'screen2' => [
                'segments' => [
                    [
                        'text' => "You've beaten yourself up about this. Wondered why choosing yourself feels difficult.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "But that's not how your system works.\nYou need balance to feel aligned.\nWhen life feels fair, ease flows.\nWhen harmony breaks, everything strains.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Scorpio' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "Your Scorpio Sun creates a core drive toward depth and control. You seek truth beneath the surface.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When vulnerability feels unsafe, defensiveness appears.\nYou feel intensely, even when you don't show it.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
            'screen2' => [
                'segments' => [
                    [
                        'text' => "You've beaten yourself up about this. Wondered why life feels so high-stakes.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "But that's not how your system works.\nYou need emotional honesty to trust life.\nWhen depth is honored, power flows.\nWhen control is threatened, everything resists.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Sagittarius' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "Your Sagittarius Sun creates a core need for freedom and expansion. You're oriented toward possibility.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When life feels small, restlessness grows.\nYou resist confinement instinctively.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
            'screen2' => [
                'segments' => [
                    [
                        'text' => "You've beaten yourself up about this. Wondered why commitment feels heavy.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "But that's not how your system works.\nYou need growth to feel alive.\nWhen life expands, optimism flows.\nWhen confined, everything contracts.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Capricorn' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "Your Capricorn Sun creates a core drive toward achievement and responsibility. You feel secure through progress.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When direction is unclear, pressure intensifies.\nYou carry long-term weight quietly.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
            'screen2' => [
                'segments' => [
                    [
                        'text' => "You've beaten yourself up about this. Wondered why rest feels unsafe.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "But that's not how your system works.\nYou need structure to feel grounded.\nWhen progress is visible, confidence flows.\nWhen direction is lost, everything tightens.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Aquarius' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "Your Aquarius Sun creates a core drive toward authenticity and independence. You're here to be different.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When life demands conformity, resistance grows.\nYou value freedom of thought above approval.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
            'screen2' => [
                'segments' => [
                    [
                        'text' => "You've beaten yourself up about this. Wondered why fitting in feels impossible.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "But that's not how your system works.\nYou need authenticity to feel aligned.\nWhen life honors your uniqueness, clarity flows.\nWhen conformity is forced, everything rebels.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Pisces' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "Your Pisces Sun creates a core need for meaning and emotional connection. You move through life intuitively.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When life feels empty, motivation dissolves.\nYou feel deeply and absorb atmospheres easily.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
            'screen2' => [
                'segments' => [
                    [
                        'text' => "You've beaten yourself up about this. Wondered why boundaries feel thin.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "But that's not how your system works.\nYou need meaning to stay present.\nWhen life feels purposeful, peace flows.\nWhen meaning fades, everything dissolves.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
    ],

    'finance' => [
        'Aries' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "Your Aries Sun creates a relationship with money that's tied to autonomy and speed. You don't just want financial security – you want freedom to move quickly when opportunities appear.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When money feels tight, it triggers a deeper fear of being controlled or held back. Financial limitation feels like a loss of personal power, and that hits harder than the practical constraint itself.\nYour instinct is to act fast and figure things out as you go. You start ventures with enthusiasm, take bold financial steps, and trust momentum – sometimes before the foundation is fully solid.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
            'screen2' => [
                'segments' => [
                    [
                        'text' => "You've beaten yourself up about this. Wondered why you can't just slow down and be more cautious.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "But that's not how your system works.\nYou need momentum to feel financially alive.\nWhen you're building something you believe in with room to act independently, money flows.\nWhen progress stalls or decisions are delayed, everything tightens.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Taurus' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "Your Taurus Sun creates a relationship with money that's rooted in stability and tangible security. You don't just want enough – you want enough to feel safe.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When money feels uncertain, it registers in your body as physical tension that doesn't release until stability is restored.\nYour challenge is that your need for security can keep you in situations that feel safe but drain you. Reliable income that leaves you empty. Holding resources so tightly that growth slips past.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
            'screen2' => [
                'segments' => [
                    [
                        'text' => "You've wondered why risk feels so difficult for you.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "But that's not how your system works.\nYou need a foundation you trust before you expand.\nWhen stability is established, you build steadily and sustainably.\nWhen that foundation feels shaky, everything shuts down.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Gemini' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "Your Gemini Sun creates a relationship with money that's tied to variety and mental stimulation. You don't want one path – you want multiple possibilities.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When money feels tight, your energy scatters. Your instinct is to explore new ideas rather than consolidate what's already working.\nThe challenge is that focus can feel like confinement. Variety keeps you engaged – but variety without follow-through prevents resources from stabilizing.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
            'screen2' => [
                'segments' => [
                    [
                        'text' => "You've wondered why committing to one thing feels so uncomfortable, even when it would help.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "But that's not how your system works.\nYou need mental engagement to generate income.\nWhen your work keeps your mind active and curious, money flows.\nWhen boredom sets in, everything disperses.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Cancer' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "Your Cancer Sun creates a relationship with money that's emotional and protective. You don't just want financial security – you want the ability to care for others and create safety.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When money feels tight, it hits your sense of worth and responsibility.\nYou may sacrifice your own stability to support others or stay in draining situations out of loyalty.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
            'screen2' => [
                'segments' => [
                    [
                        'text' => "You've wondered why money feels so emotionally heavy for you.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "But that's not how your system works.\nMoney represents safety and care.\nWhen your support is reciprocated and you feel emotionally held, money flows.\nWhen you give without receiving, everything contracts.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Leo' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "Your Leo Sun creates a relationship with money that's tied to recognition and creative expression. You don't just want to earn – you want your work to matter.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When money is scarce, it can feel like invisibility rather than lack.\nYou're drawn to meaningful or expressive work, sometimes at the expense of stability.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
            'screen2' => [
                'segments' => [
                    [
                        'text' => "You've wondered why practical paths feel so draining.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "But that's not how your system works.\nYou need to feel valued to prosper.\nWhen your talents are seen and appreciated, money flows.\nWhen you feel overlooked, everything dims.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Virgo' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "Your Virgo Sun creates a relationship with money that's tied to usefulness and competence. You want to earn by being genuinely valuable.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When money feels tight, your inner critic grows louder.\nYou may undercharge, over-refine, or delay action until things feel perfect.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
            'screen2' => [
                'segments' => [
                    [
                        'text' => "You've wondered why confidence feels so conditional.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "But that's not how your system works.\nYou need to trust your competence.\nWhen your skills are applied and valued, money flows.\nWhen self-doubt takes over, everything stalls.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Libra' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "Your Libra Sun creates a relationship with money that's rooted in fairness and alignment. You want income that feels ethical and balanced.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When money feels tight, conflict arises between survival and values.\nYou may avoid advocating for yourself financially to preserve harmony.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
            'screen2' => [
                'segments' => [
                    [
                        'text' => "You've wondered why asking feels so uncomfortable.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "But that's not how your system works.\nYou need alignment to prosper.\nWhen your work feels fair and reciprocal, money flows.\nWhen values are compromised, everything feels wrong.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Scorpio' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "Your Scorpio Sun creates a relationship with money that's about control and autonomy. Financial dependence feels unsafe.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When money feels tight, vulnerability and exposure rise.\nYou may reject help even when you need it, walk away abruptly, or burn bridges to maintain power.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
            'screen2' => [
                'segments' => [
                    [
                        'text' => "You've wondered why money carries so much intensity.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "But that's not how your system works.\nYou need financial self-determination.\nWhen resources are built on your terms, money flows.\nWhen dependence appears, everything resists.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Sagittarius' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "Your Sagittarius Sun creates a relationship with money that's tied to freedom and meaning. You want income that expands your life.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When money feels tight, it feels existentially suffocating.\nYou may chase possibility over practicality, or leave stability when it feels limiting.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
            'screen2' => [
                'segments' => [
                    [
                        'text' => "You've wondered why consistency feels so hard.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "But that's not how your system works.\nYou need expansion to thrive.\nWhen your work feels meaningful and spacious, money flows.\nWhen you feel confined, everything contracts.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Capricorn' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "Your Capricorn Sun creates a relationship with money that's tied to achievement and long-term security. Financial struggle feels like personal failure.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "You carry responsibility heavily.\nYou may overwork, delay pleasure, or stay too long in draining structures.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
            'screen2' => [
                'segments' => [
                    [
                        'text' => "You've wondered why relaxation feels unsafe.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "But that's not how your system works.\nYou need progress you can measure.\nWhen you're building something solid, money flows.\nWhen the path feels uncertain, everything tightens.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Aquarius' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "Your Aquarius Sun creates a relationship with money that's tied to independence and ideals. You want to earn in ways that feel authentic and forward-thinking.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When money feels tight, integrity and survival clash.\nYou may resist traditional paths even when they're supportive.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
            'screen2' => [
                'segments' => [
                    [
                        'text' => "You've wondered why stability feels restrictive.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "But that's not how your system works.\nYou need authenticity to prosper.\nWhen your work aligns with your values, money flows.\nWhen you force conformity, everything rebels.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
        'Pisces' => [
            'screen1' => [
                'segments' => [
                    [
                        'text' => "Your Pisces Sun creates a relationship with money that's emotional and meaning-driven. You feel money more than you calculate it.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "When finances are strained, self-doubt deepens.\nYou're drawn to meaningful work, even when it isn't profitable.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
            'screen2' => [
                'segments' => [
                    [
                        'text' => "You've wondered why practicality feels so difficult.",
                        'style' => $fontStyles['yellowBig'],
                    ],
                    [
                        'text' => "But that's not how your system works.\nYou need belief and reciprocity.\nWhen your work aligns with your values and support is mutual, money flows.\nWhen meaning is absent, everything dissolves.",
                        'style' => $fontStyles['italic'],
                    ],
                ],
            ],
        ],
    ],
];
