<?php

/**
 * FONT STYLES
 * Reusable font style definitions for subtitle content
 * 6 font types: yellowBig, big, yellowNormal, normal, yellowItalic, italic
 */

// Yellow color used for highlights
$yellowColor = '#FAED7D';
$whiteColor = '#FFFFFF';

// Font family (system font stack)
$fontFamily = '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif';

// Text shadow for glow effect
$faintGlow = '0 0 6px rgba(255, 255, 255, 0.25), 0 0 3px rgba(255, 255, 255, 0.15)';
$strongGlow = '0 2px 8px rgba(0,0,0,0.8), 0 0 6px rgba(255, 255, 255, 0.25), 0 0 3px rgba(255, 255, 255, 0.15)';

// 1. yellowBig - Large yellow text with strong glow
$yellowBig = [
    'color' => $yellowColor,
    'fontSize' => '2.75rem',
    'fontWeight' => '900', // Black/heaviest weight for maximum thickness
    'textShadow' => $strongGlow,
    'fontFamily' => $fontFamily,
    'textStroke' => '1.5px', // Thicker stroke to make text appear much thicker
    'textStrokeColor' => $yellowColor,
];

// 2. big - Large white text with strong glow
$big = [
    'color' => $whiteColor,
    'fontSize' => '2.75rem',
    'fontWeight' => '900', // Black/heaviest weight for maximum thickness
    'textShadow' => $strongGlow,
    'fontFamily' => $fontFamily,
    'textStroke' => '1.5px', // Thicker stroke to make text appear much thicker
    'textStrokeColor' => $whiteColor,
];

// 3. yellowNormal - Normal size yellow text with faint glow
$yellowNormal = [
    'color' => $yellowColor,
    'fontSize' => '1.125rem',
    'fontWeight' => 'normal',
    'textShadow' => $faintGlow,
    'fontFamily' => $fontFamily,
];

// 4. normal - Normal size white text with faint glow
$normal = [
    'color' => $whiteColor,
    'fontSize' => '1.5rem',
    'fontWeight' => 'normal',
    'textShadow' => $faintGlow,
    'fontFamily' => $fontFamily,
];

// 5. yellowItalic - Normal size yellow italic text with faint glow
$yellowItalic = [
    'color' => $yellowColor,
    'fontSize' => '1.125rem',
    'fontWeight' => 'normal',
    'fontStyle' => 'italic',
    'textShadow' => $faintGlow,
    'fontFamily' => $fontFamily,
];

// 6. italic - Normal size white italic text with faint glow
$italic = [
    'color' => $whiteColor,
    'fontSize' => '1.125rem',
    'fontWeight' => 'normal',
    'fontStyle' => 'italic',
    'textShadow' => $faintGlow,
    'fontFamily' => $fontFamily,
];

return [
    'yellowBig' => $yellowBig,
    'big' => $big,
    'yellowNormal' => $yellowNormal,
    'normal' => $normal,
    'yellowItalic' => $yellowItalic,
    'italic' => $italic,
];
