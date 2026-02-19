@php
	$zodiacSetPath = '/astro_assets/sets/set67/';

	$data = [
		'step_1_title' => 'Les étoiles sont prêtes à révéler votre chemin...',
		'loading_text' => 'CHARGEMENT...',
		'element' => 'Élément : ',
		'step_2_title' => 'En fonction de votre <span class="signName">[Zodiac Sign]</span>, votre énergie de <span class="elementName">[Element]</span> s\'aligne avec l\'univers...',
		'step_3_title' => 'Naviguer dans votre vie amoureuse...',
		'step_4_title' => 'Attendez-vous à une énergie positive dans votre vie amoureuse ; l’ouverture apportera connexion.',
		'step_5_title' => 'Votre horoscope personnel est prêt !',
	];

	$zodiacSigns = [
		'aries' => 'bélier',
		'taurus' => 'taureau',
		'gemini' => 'gémeaux',
		'cancer' => 'cancer',
		'leo' => 'lion',
		'virgo' => 'vierge',
		'libra' => 'balance',
		'scorpio' => 'scorpion',
		'sagittarius' => 'sagittaire',
		'capricorn' => 'capricorne',
		'aquarius' => 'verseau',
		'pisces' => 'poissons',
	];

	$elementsText = [
		'water' => 'eau',
		'air' => 'air',
		'fire' => 'feu',
		'earth' => 'terre'
	];

	$concernText = [
		'love' => 'Naviguer dans votre vie amoureuse...',
		'finance' => 'Analyser vos étoiles financières...',
		'work' => 'Cartographier vos étoiles professionnelles...',
		'general' => 'Explorer votre potentiel cosmique...'
	];

	$concernBriefText = [
		'love' => 'Attendez-vous à une énergie positive dans votre vie amoureuse ; l’ouverture apportera connexion.',
		'finance' => 'Une croissance financière est dans votre avenir, mais la patience est essentielle.',
		'work' => 'Une percée dans votre carrière est à l’horizon ; restez concentré sur vos objectifs.',
		'general' => 'L’énergie cosmique apporte des opportunités de croissance dans de nombreux domaines de votre vie.'
	];


	$cssVariables = [
		'sign_loader_title_text' => '#fff',
		'sign_loader_text_design_border' => '#00fcff',
		'sign_loader_text_design_bg' => '#020a10',
		'element_shadow_bg' => '#00fcff4a',
		'sign_wheel_div_bg' => '#ff8f4e00',
		'wheel_border' => '#00fcff',
		'wheel_div_sec_before_border' => '#00fcff',
		'wheel_div_sec_active' => '#217172',
		'spin_bg' => '#217172',
		'spin_border' => '#00fcff',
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