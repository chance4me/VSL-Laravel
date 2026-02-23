<?php

// Import font styles
$fontStyles = require __DIR__ . '/../fontStyles.php';

/**
 * RISING SUN FUSION
 * Fusion lines based on Sun sign element × Rising sign element combinations
 * Key format: {Element}_{Element} (normalized order: Fire > Earth > Air > Water)
 * Text uses [SUN_SIGN] and [RISING_SIGN] placeholders for personalization
 */

return [
    // FUSION 1 – FIRE × FIRE
    'Fire_Fire' => [
        'screen6' => [
            'segments' => [
                [
                    'text' => "With both your [SUN_SIGN] Sun and [RISING_SIGN] Rising aligned, what you want internally is how you act externally – there's no translation, no pause, no filter.\n",
                    'style' => $fontStyles['yellowBig'],
                    'placeholder' => true,
                ],
                [
                    'text' => "You move when you feel it. This creates powerful confidence, decisiveness, and natural leadership that others either match or step aside from.",
                    'style' => $fontStyles['italic'],
                    'placeholder' => true,
                ],
                [
                    'text' => "The cost is impatience, difficulty slowing down, and a tendency toward burnout when the intensity you generate isn't sustainable.",
                    'style' => $fontStyles['italic'],
                    'placeholder' => true,
                ],
            ],
        ],
    ],

    // FUSION 2 – EARTH × EARTH
    'Earth_Earth' => [
        'screen6' => [
            'segments' => [
                [
                    'text' => "With both your [SUN_SIGN] Sun and [RISING_SIGN] Rising grounded in Earth, what you value internally is how you move externally.\n",
                    'style' => $fontStyles['yellowBig'],
                    'placeholder' => true,
                ],
                [
                    'text' => "You seek stability, reliability, and tangible results – and you present yourself as steady, capable, and dependable.\nYou build slowly but deliberately. You commit for the long term. Others trust you because your actions match your intentions, and your presence signals consistency rather than volatility.",
                    'style' => $fontStyles['italic'],
                    'placeholder' => true,
                ],
                [
                    'text' => "The cost is rigidity. Change can feel threatening, and you may hold onto structures, roles, or identities longer than they serve you, even when growth requires adaptation.",
                    'style' => $fontStyles['italic'],
                    'placeholder' => true,
                ],
            ],
        ],
    ],

    // FUSION 3 – AIR × AIR
    'Air_Air' => [
        'screen6' => [
            'segments' => [
                [
                    'text' => "With both your [SUN_SIGN] Sun and [RISING_SIGN] Rising operating through Air, your inner world and outer expression revolve around thought, communication, and connection.\n",
                    'style' => $fontStyles['yellowBig'],
                    'placeholder' => true,
                ],
                [
                    'text' => "What you think internally is how you engage externally.\nYou process life through ideas, dialogue, and perspective.\nYou adapt quickly, stay mentally agile, and move easily between people, concepts, and possibilities. Others experience you as intelligent, engaging, and mentally alive.",
                    'style' => $fontStyles['italic'],
                    'placeholder' => true,
                ],
                [
                    'text' => "The cost is dispersion. Too many ideas, conversations, or options can pull you away from depth, grounding, or follow-through.",
                    'style' => $fontStyles['italic'],
                    'placeholder' => true,
                ],
            ],
        ],
    ],

    // FUSION 4 – WATER × WATER
    'Water_Water' => [
        'screen6' => [
            'segments' => [
                [
                    'text' => "With both your [SUN_SIGN] Sun and [RISING_SIGN] Rising rooted in Water, what you feel internally is what others sense immediately.\n",
                    'style' => $fontStyles['yellowBig'],
                    'placeholder' => true,
                ],
                [
                    'text' => "Your emotional world and outward presence mirror each other.\nYou move through life intuitively, guided by feeling, memory, and emotional truth. You connect deeply, read situations accurately, and respond with empathy rather than logic.",
                    'style' => $fontStyles['italic'],
                    'placeholder' => true,
                ],
                [
                    'text' => "The cost is emotional saturation. Without boundaries, you may absorb more than you can process, leading to withdrawal, overwhelm, or emotional exhaustion.",
                    'style' => $fontStyles['italic'],
                    'placeholder' => true,
                ],
            ],
        ],
    ],

    // FUSION 5 – FIRE × AIR
    'Fire_Air' => [
        'screen6' => [
            'segments' => [
                [
                    'text' => "With Fire and Air combined, your [RISING_SIGN] Rising fuels your [SUN_SIGN] Sun through momentum and ideas.\n",
                    'style' => $fontStyles['yellowBig'],
                    'placeholder' => true,
                ],
                [
                    'text' => "Action and inspiration feed each other, creating speed, enthusiasm, and verbal confidence.\nYou move quickly from thought to action. You energize rooms, spark conversations, and initiate change with excitement that others catch easily.",
                    'style' => $fontStyles['italic'],
                    'placeholder' => true,
                ],
                [
                    'text' => "The cost is inconsistency. Momentum can outpace commitment, and enthusiasm may fade before results solidify.",
                    'style' => $fontStyles['italic'],
                    'placeholder' => true,
                ],
            ],
        ],
    ],

    // FUSION 6 – FIRE × EARTH
    'Fire_Earth' => [
        'screen6' => [
            'segments' => [
                [
                    'text' => "With Fire and Earth combined, your [RISING_SIGN] Rising gives form to your [SUN_SIGN] Sun's drive.\n",
                    'style' => $fontStyles['yellowBig'],
                    'placeholder' => true,
                ],
                [
                    'text' => "Passion meets structure, and instinct gains endurance.\nYou act with purpose, then work steadily to make things real. Others see you as capable of turning motivation into tangible outcomes.",
                    'style' => $fontStyles['italic'],
                    'placeholder' => true,
                ],
                [
                    'text' => "The cost is internal friction. Urgency and patience don't always agree, creating frustration when progress feels slower than your inner drive demands.",
                    'style' => $fontStyles['italic'],
                    'placeholder' => true,
                ],
            ],
        ],
    ],

    // FUSION 7 – FIRE × WATER
    'Fire_Water' => [
        'screen6' => [
            'segments' => [
                [
                    'text' => "With Fire and Water combined, your [RISING_SIGN] Rising expresses your [SUN_SIGN] Sun through emotion and intensity.\n",
                    'style' => $fontStyles['yellowBig'],
                    'placeholder' => true,
                ],
                [
                    'text' => "Desire and feeling intertwine, creating depth behind action.\nYou act from emotional truth. When something matters to you, your energy becomes powerful and compelling, drawing others in.",
                    'style' => $fontStyles['italic'],
                    'placeholder' => true,
                ],
                [
                    'text' => "The cost is volatility. Strong emotions can amplify reactions, leading to swings between passion and withdrawal if feelings aren't regulated.",
                    'style' => $fontStyles['italic'],
                    'placeholder' => true,
                ],
            ],
        ],
    ],

    // FUSION 8 – EARTH × AIR
    'Earth_Air' => [
        'screen6' => [
            'segments' => [
                [
                    'text' => "With Earth and Air combined, your [RISING_SIGN] Rising translates your [SUN_SIGN] Sun into thought-through action.\n",
                    'style' => $fontStyles['yellowBig'],
                    'placeholder' => true,
                ],
                [
                    'text' => "Logic guides practicality, and ideas seek real-world application.\nYou analyze before committing. You plan, refine, and communicate clearly, creating solutions others trust.",
                    'style' => $fontStyles['italic'],
                    'placeholder' => true,
                ],
                [
                    'text' => "The cost is overthinking. Excess analysis can delay action, and certainty may feel elusive even when you're prepared.",
                    'style' => $fontStyles['italic'],
                    'placeholder' => true,
                ],
            ],
        ],
    ],

    // FUSION 9 – EARTH × WATER
    'Earth_Water' => [
        'screen6' => [
            'segments' => [
                [
                    'text' => "With Earth and Water combined, your [RISING_SIGN] Rising grounds your [SUN_SIGN] Sun's emotional depth.\n",
                    'style' => $fontStyles['yellowBig'],
                    'placeholder' => true,
                ],
                [
                    'text' => "Feeling and stability work together.\nYou care deeply but express it through reliability and presence rather than intensity. Others experience you as safe, supportive, and steady.",
                    'style' => $fontStyles['italic'],
                    'placeholder' => true,
                ],
                [
                    'text' => "The cost is emotional containment. You may suppress feelings to maintain stability, leading to unspoken weight over time.",
                    'style' => $fontStyles['italic'],
                    'placeholder' => true,
                ],
            ],
        ],
    ],

    // FUSION 10 – AIR × WATER
    'Air_Water' => [
        'screen6' => [
            'segments' => [
                [
                    'text' => "With Air and Water combined, your [RISING_SIGN] Rising gives language to your [SUN_SIGN] Sun's emotional world.\n",
                    'style' => $fontStyles['yellowBig'],
                    'placeholder' => true,
                ],
                [
                    'text' => "You feel deeply and think about what you feel.\nYou bridge emotion and understanding, helping others make sense of complex inner states. Your communication carries sensitivity and insight.",
                    'style' => $fontStyles['italic'],
                    'placeholder' => true,
                ],
                [
                    'text' => "The cost is internal tension. Thoughts and feelings don't always align, creating mental loops or emotional confusion when clarity is needed.",
                    'style' => $fontStyles['italic'],
                    'placeholder' => true,
                ],
            ],
        ],
    ],

];
