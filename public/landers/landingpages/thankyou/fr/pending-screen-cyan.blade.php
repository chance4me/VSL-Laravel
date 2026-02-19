@php
	$zodiacSetPath = '/landers/sets/set76/';

	$data = [
		'step_1_title' => 'Les étoiles se préparent à révéler votre chemin...',
		'loading_text' => 'CHARGEMENT...',
		'element' => 'Élément : ',
		'step_2_title' => 'En fonction de votre <span class="signName">[Zodiac Sign]</span>, votre énergie <span class="elementName">[Element]</span> est en harmonie avec l\'univers...',
		'step_3_title' => 'Naviguer dans votre vie amoureuse....',
		'step_4_title' => 'Attendez-vous à une énergie positive dans votre vie amoureuse ; l\'ouverture apportera la connexion.',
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
		'finance' => 'Analyser les étoiles de vos finances...',
		'work' => 'Cartographier les étoiles de votre carrière...',
		'general' => 'Explorer votre potentiel cosmique...'
	];

	$concernBriefText = [
		'love' => 'Attendez-vous à une énergie positive dans votre vie amoureuse ; l\'ouverture apportera la connexion.',
		'finance' => 'La croissance financière est dans votre avenir, mais la patience est essentielle.',
		'work' => 'Une percée dans votre carrière est à l\'horizon ; restez concentré sur vos objectifs.',
		'general' => 'L\'énergie cosmique apporte des opportunités de croissance dans de nombreux domaines de votre vie.'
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