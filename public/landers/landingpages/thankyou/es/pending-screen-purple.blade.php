@php
	$zodiacSetPath = '/astro_assets/sets/set68/';

	$data = [
		'step_1_title' => 'Las estrellas están listas para revelar tu camino...',
		'loading_text' => 'CARGANDO...',
		'element' => 'Elemento: ',
		'step_2_title' => 'Basado en tu <span class="signName">[Zodiac Sign]</span>, tu energía de <span class="elementName">[Element]</span> se está alineando con el universo...',
		'step_3_title' => 'Navegando por tu vida amorosa...',
		'step_4_title' => 'Espera energía positiva en tu vida amorosa; la apertura traerá conexión.',
		'step_5_title' => '¡Tu horóscopo personal está listo!',
	];

	$zodiacSigns = [
		'aries' => 'aries',
		'taurus' => 'tauro',
		'gemini' => 'géminis',
		'cancer' => 'cáncer',
		'leo' => 'leo',
		'virgo' => 'virgo',
		'libra' => 'libra',
		'scorpio' => 'escorpio',
		'sagittarius' => 'sagitario',
		'capricorn' => 'capricornio',
		'aquarius' => 'acuario',
		'pisces' => 'piscis',
	];

	$elementsText = [
		'water' => 'agua',
		'air' => 'aire',
		'fire' => 'fuego',
		'earth' => 'tierra'
	];

	$concernText = [
		'love' => 'Navegando por tu vida amorosa...',
		'finance' => 'Analizando tus estrellas financieras...',
		'work' => 'Mapeando tus estrellas laborales...',
		'general' => 'Explorando tu potencial cósmico...'
	];

	$concernBriefText = [
		'love' => 'Espera energía positiva en tu vida amorosa; la apertura traerá conexión.',
		'finance' => 'El crecimiento financiero está en tu futuro, pero la paciencia es clave.',
		'work' => 'Un avance en la carrera está en el horizonte; mantente enfocado en tus objetivos.',
		'general' => 'La energía cósmica trae oportunidades de crecimiento en muchas áreas de tu vida.'
	];

	$cssVariables = [
		'sign_loader_title_text' => '#e33afc',
		'sign_loader_text_design_border' => '#e33afc',
		'sign_loader_text_design_bg' => 'rgb(83 64 86)',
		'element_shadow_bg' => '#781a87',
		'sign_wheel_div_bg' => '#ff8f4e00',
		'wheel_border' => '#e33afc',
		'wheel_div_sec_before_border' => '#e33afc',
		'wheel_div_sec_active' => '#734a79',
		'spin_bg' => '#734a79',
		'spin_border' => '#e33afc',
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