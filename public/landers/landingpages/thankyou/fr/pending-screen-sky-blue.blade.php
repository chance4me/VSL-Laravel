@php
	$zodiacSetPath = '/astro_assets/sets/set72/';

	$data = [
		'step_1_title' => 'Les étoiles se préparent à révéler votre chemin...',
		'loading_text' => 'CHARGEMENT...',
		'element' => 'Élément : ',
		'step_2_title' => 'Selon votre <span class="signName">[Signe du zodiaque]</span>, votre énergie <span class="elementName">[Élément]</span> est
		en train de s’aligner avec l’univers...',
		'step_3_title' => 'Explorer votre vie amoureuse...',
		'step_4_title' => 'Attendez-vous à une énergie positive dans votre vie amoureuse ; l’ouverture apportera la connexion.',
		'step_5_title' => 'Votre horoscope personnel est prêt !',
		'sticky_text' => 'Votre lecture d’horoscope personnel est en route. Vérifiez bientôt votre e-mail !',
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
		'love' => 'Explorer votre vie amoureuse...',
		'finance' => 'Analyser vos étoiles financières...',
		'work' => 'Cartographier vos étoiles de carrière...',
		'general' => 'Explorer votre potentiel cosmique...'
	];

	$concernBriefText = [
		'love' => 'Attendez-vous à une énergie positive dans votre vie amoureuse ; l’ouverture apportera la connexion.',
		'finance' => 'Une croissance financière est à venir, mais la patience est essentielle.',
		'work' => 'Une percée professionnelle est à l’horizon ; restez concentré sur vos objectifs.',
		'general' => 'L’énergie cosmique apporte des opportunités de croissance dans de nombreux domaines de votre vie.'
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
