@php
	$zodiacSetPath = '/astro_assets/sets/set66/';

	$data = [
		'step_1_title' => 'Le stelle si stanno preparando a rivelare il tuo cammino...',
		'loading_text' => 'CARICAMENTO...',
		'element' => 'Elemento: ',
		'step_2_title' => 'Basato sul tuo <span class="signName">[Zodiac Sign]</span>, la tua energia di <span class="elementName">[Element]</span> si sta allineando con l\'universo...',
		'step_3_title' => 'Navigando nella tua vita amorosa...',
		'step_4_title' => 'Aspettati energia positiva nella tua vita amorosa; l’apertura porterà connessione.',
		'step_5_title' => 'Il tuo oroscopo personale è pronto!',
	];

	$zodiacSigns = [
		'aries' => 'ariete',
		'taurus' => 'toro',
		'gemini' => 'gemelli',
		'cancer' => 'cancro',
		'leo' => 'leone',
		'virgo' => 'vergine',
		'libra' => 'bilancia',
		'scorpio' => 'scorpione',
		'sagittarius' => 'sagittario',
		'capricorn' => 'capricorno',
		'aquarius' => 'acquario',
		'pisces' => 'pesci',
	];

	$elementsText = [
		'water' => 'acqua',
		'air' => 'aria',
		'fire' => 'fuoco',
		'earth' => 'terra'
	];

	$concernText = [
		'love' => 'Navigando nella tua vita amorosa...',
		'finance' => 'Analizzando le tue stelle finanziarie...',
		'work' => 'Mappando le tue stelle lavorative...',
		'general' => 'Esplorando il tuo potenziale cosmico...'
	];

	$concernBriefText = [
		'love' => 'Aspettati energia positiva nella tua vita amorosa; l’apertura porterà connessione.',
		'finance' => 'La crescita finanziaria è nel tuo futuro, ma la pazienza è fondamentale.',
		'work' => 'Una svolta nella carriera è all\'orizzonte; rimani concentrato sui tuoi obiettivi.',
		'general' => 'L’energia cosmica porta opportunità di crescita in molte aree della tua vita.'
	];


	$cssVariables = [
		'sign_loader_title_text' => '#000',
		'sign_loader_text_design_border' => '#061629',
		'sign_loader_text_design_bg' => '#dde3ee',
		'element_shadow_bg' => '#061629',
		'sign_wheel_div_bg' => '#ff8f4e00',
		'wheel_border' => '#061629',
		'wheel_div_sec_before_border' => '#061629',
		'wheel_div_sec_active' => '#bdcada',
		'spin_bg' => '#bdcada',
		'spin_border' => '#061629',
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