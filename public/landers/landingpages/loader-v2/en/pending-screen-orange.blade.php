@php
	$zodiacSetPath = '/astro_assets/sets/set63/';

	$data = [
		'step_1_title' => 'The Stars are getting ready to reveal your path...',
		'loading_text' => 'LOADING...',
		'element' => 'Element : ',
		'step_2_title' => 'Based on your <span class="signName">[Zodiac Sign]</span>, your <span class="elementName">[Element]</span> energy is
		being aligned with the universe...',
		'step_1_heading' => 'We are carefully selecting the best expert from our trusted partners based on your details. Your astrologer will be revealed in just a few seconds.',
		'step_2_heading' => 'To ensure the highest quality reading, we don’t provide it ourselves—instead, we connect you with the best astrologist from our partner network.',
		'step_3_heading' => 'Stay with us! Your reading will be revealed shortly',
		'step_3_title' => 'Navigating your love life....',
		'step_4_title' => 'Expect positive energy in your love life; openness will bring connection.',
		'step_5_title' => 'Your personal horoscope is ready!',
		'sticky_text' => 'Your Personal Horoscope Reading is on its way. Be sure to check your email shortly!'
	];

	$zodiacSigns = [
		'aries' => 'aries',
		'taurus' => 'taurus',
		'gemini' => 'gemini',
		'cancer' => 'cancer',
		'leo' => 'leo',
		'virgo' => 'virgo',
		'libra' => 'libra',
		'scorpio' => 'scorpio',
		'sagittarius' => 'sagittarius',
		'capricorn' => 'capricorn',
		'aquarius' => 'aquarius',
		'pisces' => 'pisces',
	];

	$elementsText = [
		'water' => 'water',
		'air' => 'air',
		'fire' => 'fire',
		'earth' => 'earth'
	];

	$concernText = [
		'love' => 'Navigating your love life...',
		'finance' => 'Analyzing your financial stars...',
		'work' => 'Mapping your career stars...',
		'general' => 'Exploring your cosmic potential...'
	];

	$concernBriefText = [
		'love' => 'Expect positive energy in your love life; openness will bring connection.',
		'finance' => 'Financial growth is in your future, but patience is key.',
		'work' => 'A career breakthrough is on the horizon; stay focused on your goals.',
		'general' => 'Cosmic energy brings opportunities for growth in many areas of your life.'
	];

	$cssVariables = [
		'sign_loader_title_text' => '#FF8F4E',
		'sign_loader_text_design_border' => '#FF8F4E',
		'sign_loader_text_design_bg' => '#fee3d4',
		'element_shadow_bg' => '#FF8F4E',
		'sign_wheel_div_bg' => '#ff8f4e00',
		'wheel_border' => '#FF8F4E',
		'wheel_div_sec_before_border' => '#FF8F4E',
		'wheel_div_sec_active' => '#fee3d4',
		'spin_bg' => '#fee3d4',
		'spin_border' => '#FF8F4E',
	];	

@endphp

@include('/landers/landingpages/loader-v2/pending-screen-animation', [
	'data' => $data, 
	'zodiacSetPath' => $zodiacSetPath, 
	'zodiacSigns' => $zodiacSigns,
	'elementsText' => $elementsText,
	'concernText' => $concernText,
	'concernBriefText' => $concernBriefText,
	'cssVariables' => $cssVariables
])