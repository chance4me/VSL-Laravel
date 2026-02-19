@php
	$zodiacSetPath = '/astro_assets/sets/set79/';

	$data = [
		'step_1_title' => 'The stars are ready to reveal your path...',
		'loading_text' => 'LOADING...',
		'element' => 'Element: ',
		'step_2_title' => 'Based on your <span class="signName">[Zodiac Sign]</span>, your <span class="elementName">[Element]</span> energy is being aligned with the universe...',
		'step_3_title' => 'Navigating through your love life...',
		'step_4_title' => 'Expect positive energy in your love life; openness will bring connection.',
		'step_5_title' => 'Your personal horoscope is ready!',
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
		'love' => 'Navigating through your love life...',
		'finance' => 'Analyzing your financial stars...',
		'work' => 'Mapping your career stars...',
		'general' => 'Exploring your cosmic potential...'
	];

	$concernBriefText = [
		'love' => 'Expect positive energy in your love life; openness will bring connection.',
		'finance' => 'Financial growth is in your future, but patience is key.',
		'work' => 'A career breakthrough is on the way; stay focused on your goals.',
		'general' => 'Cosmic energy brings opportunities for growth in various areas of your life.'
	];

	$cssVariables = [
		'sign_loader_title_text' => '#3D3A35',
		'sign_loader_text_design_border' => '#3D3A35',
		'sign_loader_text_design_bg' => '#f4e3de',
		'element_shadow_bg' => '#f4e3de',
		'sign_wheel_div_bg' => '#ff8f4e00',
		'wheel_border' => '#3D3A35',
		'wheel_div_sec_before_border' => '#3D3A35',
		'wheel_div_sec_active' => '#f4e3de',
		'spin_bg' => '#f4e3de',
		'spin_border' => '#3D3A35',
	];	

@endphp

@include('/landers/landingpages/thankyou/loader/pending-screen-animation', [
	'data' => $data, 
	'zodiacSetPath' => $zodiacSetPath, 
	'zodiacSigns' => $zodiacSigns,
	'elementsText' => $elementsText,
	'concernText' => $concernText,
	'concernBriefText' => $concernBriefText,
	'cssVariables' => $cssVariables
])