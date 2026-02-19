@php
	$zodiacSetPath = '/astro_assets/sets/set72/';

	$data = [
		'step_1_title' => 'As Estrelas estão se preparando para revelar o seu caminho...',
		'loading_text' => 'CARREGANDO...',
		'element' => 'Elemento: ',
		'step_2_title' => 'Com base no seu <span class="signName">[Signo do Zodíaco]</span>, a sua energia <span class="elementName">[Elemento]</span> está sendo alinhada com o universo...',
		'step_3_title' => 'Navegando na sua vida amorosa...',
		'step_4_title' => 'Espere energia positiva na sua vida amorosa; a abertura trará conexão.',
		'step_5_title' => 'O seu horóscopo pessoal está pronto!',
		'sticky_text' => 'A sua Leitura de Horóscopo Pessoal está a caminho. Certifique-se de verificar o seu e-mail em breve!',
	];

	$zodiacSigns = [
		'aries' => 'áries',
		'taurus' => 'touro',
		'gemini' => 'gémeos',
		'cancer' => 'caranguejo',
		'leo' => 'leão',
		'virgo' => 'virgem',
		'libra' => 'balança',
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
		'love' => 'Navegando na sua vida amorosa...',
		'finance' => 'Analisando as suas estrelas financeiras...',
		'work' => 'Mapeando as suas estrelas profissionais...',
		'general' => 'Explorando o seu potencial cósmico...'
	];

	$concernBriefText = [
		'love' => 'Espere energia positiva na sua vida amorosa; a abertura trará conexão.',
		'finance' => 'O crescimento financeiro está no seu futuro, mas a paciência é fundamental.',
		'work' => 'Uma virada na carreira está no horizonte; mantenha o foco nos seus objetivos.',
		'general' => 'A energia cósmica traz oportunidades de crescimento em várias áreas da sua vida.'
	];

	$cssVariables = [
		'sign_loader_title_text' => '#000',
		'sign_loader_text_design_border' => '#1B4B92',
		'sign_loader_text_design_bg' => 'rgba(246, 243, 239, 0.8)',
		'element_shadow_bg' => 'rgb(213 223 206)',
		'sign_wheel_div_bg' => 'rgba(246, 243, 239, 0.8)',
		'wheel_border' => '#1B4B92',
		'wheel_div_sec_before_border' => '#1B4B92',
		'wheel_div_sec_active' => 'rgb(247 244 241)',
		'spin_bg' => 'rgba(246, 243, 239, 0.8)',
		'spin_border' => '#1B4B92',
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