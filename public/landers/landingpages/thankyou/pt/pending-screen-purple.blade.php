@php
	$zodiacSetPath = '/astro_assets/sets/set68/';

	$data = [
		'step_1_title' => 'As estrelas estão prontas para revelar o seu caminho...',
		'loading_text' => 'CARREGANDO...',
		'element' => 'Elemento: ',
		'step_2_title' => 'Com base no seu <span class="signName">[Zodiac Sign]</span>, sua energia de <span class="elementName">[Element]</span> está sendo alinhada com o universo...',
		'step_3_title' => 'Navegando pela sua vida amorosa...',
		'step_4_title' => 'Espere energia positiva na sua vida amorosa; a abertura trará conexão.',
		'step_5_title' => 'Seu horóscopo pessoal está pronto!',
	];

	$zodiacSigns = [
		'aries' => 'áries',
		'taurus' => 'touro',
		'gemini' => 'gêmeos',
		'cancer' => 'câncer',
		'leo' => 'leão',
		'virgo' => 'virgem',
		'libra' => 'libra',
		'scorpio' => 'escorpião',
		'sagittarius' => 'sagitário',
		'capricorn' => 'capricórnio',
		'aquarius' => 'aquário',
		'pisces' => 'peixes',
	];

	$elementsText = [
		'water' => 'água',
		'air' => 'ar',
		'fire' => 'fogo',
		'earth' => 'terra'
	];

	$concernText = [
		'love' => 'Navegando pela sua vida amorosa...',
		'finance' => 'Analisando suas estrelas financeiras...',
		'work' => 'Mapeando suas estrelas de carreira...',
		'general' => 'Explorando seu potencial cósmico...'
	];

	$concernBriefText = [
		'love' => 'Espere energia positiva na sua vida amorosa; a abertura trará conexão.',
		'finance' => 'O crescimento financeiro está no seu futuro, mas a paciência é fundamental.',
		'work' => 'Um avanço na carreira está a caminho; mantenha o foco em seus objetivos.',
		'general' => 'A energia cósmica traz oportunidades de crescimento em várias áreas da sua vida.'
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