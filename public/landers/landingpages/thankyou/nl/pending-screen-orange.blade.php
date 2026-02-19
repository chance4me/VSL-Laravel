@php
	$zodiacSetPath = '/astro_assets/sets/set63/';

	$data = [
		'step_1_title' => 'De sterren zijn klaar om jouw pad te onthullen...',
		'loading_text' => 'LADEN...',
		'element' => 'Element: ',
		'step_2_title' => 'Op basis van jouw <span class="signName">[Zodiac Sign]</span> wordt jouw <span class="elementName">[Element]</span> energie afgestemd op het universum...',
		'step_3_title' => 'Navigeren door je liefdesleven...',
		'step_4_title' => 'Verwacht positieve energie in je liefdesleven; openheid zal verbinding brengen.',
		'step_5_title' => 'Jouw persoonlijke horoscoop is klaar!',
	];

	$zodiacSigns = [
		'aries' => 'ram',
		'taurus' => 'stier',
		'gemini' => 'tweelingen',
		'cancer' => 'kanker',
		'leo' => 'leeuw',
		'virgo' => 'maagd',
		'libra' => 'weegschaal',
		'scorpio' => 'schorpioen',
		'sagittarius' => 'boogschutter',
		'capricorn' => 'steenbok',
		'aquarius' => 'waterman',
		'pisces' => 'vissen',
	];

	$elementsText = [
		'water' => 'water',
		'air' => 'lucht',
		'fire' => 'vuur',
		'earth' => 'aarde'
	];

	$concernText = [
		'love' => 'Navigeren door je liefdesleven...',
		'finance' => 'Analyseren van je financiële sterren...',
		'work' => 'Kaarten van je carrière sterren...',
		'general' => 'Verkennen van je kosmische potentieel...'
	];

	$concernBriefText = [
		'love' => 'Verwacht positieve energie in je liefdesleven; openheid zal verbinding brengen.',
		'finance' => 'Financiële groei ligt in je toekomst, maar geduld is de sleutel.',
		'work' => 'Een doorbraak in je carrière is in aantocht; blijf gefocust op je doelen.',
		'general' => 'Kosmische energie brengt kansen voor groei in veel gebieden van je leven.'
	];

	$cssVariables = [
		'sign_loader_title_text' => '#000',
		'sign_loader_text_design_border' => '#FF8F4E',
		'sign_loader_text_design_bg' => 'rgb(255 145 81 / 27%) transparent',
		'element_shadow_bg' => 'rgb(213 223 206)',
		'sign_wheel_div_bg' => 'rgb(255 145 81 / 27%) transparent',
		'wheel_border' => '#FF8F4E',
		'wheel_div_sec_before_border' => '#FF8F4E',
		'wheel_div_sec_active' => 'rgb(255 145 81 / 27%) transparent',
		'spin_bg' => '#fee3d4',
		'spin_border' => '#FF8F4E',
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