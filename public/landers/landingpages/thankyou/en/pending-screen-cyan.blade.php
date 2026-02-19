@php
	$zodiacSetPath = '/astro_assets/sets/set76/';

	$data = [
		'step_1_title' => 'The Stars are getting ready to reveal your path...',
		'loading_text' => 'LOADING...',
		'element' => 'Element : ',
		'step_2_title' => 'Based on your <span class="signName">[Zodiac Sign]</span>, your <span class="elementName">[Element]</span> energy is
		being aligned with the universe...',
		'step_3_title' => 'Navigating your love life....',
		'step_4_title' => 'Expect positive energy in your love life; openness will bring connection.',
		'step_5_title' => 'Your personal horoscope is ready!',
		'sticky_text' => 'Your Personal Horoscope Reading is on its way. Be sure to check your email shortly!',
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
		'sign_loader_title_text' => '#000',
		'sign_loader_text_design_border' => '#54C7D8',
		'sign_loader_text_design_bg' => 'rgb(88 203 220 / 33%)',
		'element_shadow_bg' => 'rgb(88 203 220 / 39%)',
		'sign_wheel_div_bg' => 'rgba(246, 243, 239, 0.8)',
		'wheel_border' => '#54C7D8',
		'wheel_div_sec_before_border' => '#54C7D8',
		'wheel_div_sec_active' => 'rgb(88 203 220 / 33%) transparent',
		'spin_bg' => 'rgb(88 203 220)',
		'spin_border' => '#54C7D8',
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