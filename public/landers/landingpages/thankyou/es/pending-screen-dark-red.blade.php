@php
	$zodiacSetPath = '/astro_assets/sets/set74/';

	$data = [
		'step_1_title' => 'Las estrellas se están preparando para revelar tu camino...',
		'loading_text' => 'CARGANDO...',
		'element' => 'Elemento: ',
		'step_2_title' => 'Según tu <span class="signName">[Signo del Zodiaco]</span>, tu energía de <span class="elementName">[Elemento]</span> se está alineando con el universo...',
		'step_3_title' => 'Navegando tu vida amorosa...',
		'step_4_title' => 'Espera energía positiva en tu vida amorosa; la apertura traerá conexión.',
		'step_5_title' => '¡Tu horóscopo personal está listo!',
		'sticky_text' => 'Tu lectura de horóscopo personal está en camino. ¡Asegúrate de revisar tu correo electrónico pronto!',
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
		'love' => 'Navegando tu vida amorosa...',
		'finance' => 'Analizando tus estrellas financieras...',
		'work' => 'Trazando tu camino profesional...',
		'general' => 'Explorando tu potencial cósmico...'
	];

	$concernBriefText = [
		'love' => 'Espera energía positiva en tu vida amorosa; la apertura traerá conexión.',
		'finance' => 'El crecimiento financiero está en tu futuro, pero la paciencia es clave.',
		'work' => 'Un avance profesional está en el horizonte; mantén el enfoque en tus metas.',
		'general' => 'La energía cósmica trae oportunidades de crecimiento en muchas áreas de tu vida.'
	];


	$cssVariables = [
		'sign_loader_title_text' => '#000',
		'sign_loader_text_design_border' => '#AB3130',
		'sign_loader_text_design_bg' => 'rgba(246, 243, 239, 0.8)',
		'element_shadow_bg' => 'rgb(213 223 206)',
		'sign_wheel_div_bg' => 'rgba(246, 243, 239, 0.8)',
		'wheel_border' => '#AB3130',
		'wheel_div_sec_before_border' => '#AB3130',
		'wheel_div_sec_active' => 'rgb(247 244 241)',
		'spin_bg' => 'rgba(246, 243, 239, 0.8)',
		'spin_border' => '#AB3130',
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