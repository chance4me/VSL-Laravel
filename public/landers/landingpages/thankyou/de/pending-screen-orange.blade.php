@php
	$zodiacSetPath = '/astro_assets/sets/set63/';

	$data = [
		'step_1_title' => 'Die Sterne sind bereit, deinen Weg zu offenbaren...',
		'loading_text' => 'LADEN...',
		'element' => 'Element: ',
		'step_2_title' => 'Basierend auf deinem <span class="signName">[Zodiac Sign]</span> wird deine <span class="elementName">[Element]</span>-Energie mit dem Universum ausgerichtet...',
		'step_3_title' => 'Navigiere durch dein Liebesleben...',
		'step_4_title' => 'Erwarte positive Energie in deinem Liebesleben; Offenheit wird Verbindung bringen.',
		'step_5_title' => 'Dein persönliches Horoskop ist bereit!',
	];

	$zodiacSigns = [
		'aries' => 'widder',
		'taurus' => 'stier',
		'gemini' => 'zwillinge',
		'cancer' => 'krebs',
		'leo' => 'löwe',
		'virgo' => 'jungfrau',
		'libra' => 'waage',
		'scorpio' => 'skorpion',
		'sagittarius' => 'schütze',
		'capricorn' => 'steinalt',
		'aquarius' => 'wassermann',
		'pisces' => 'fische',
	];

	$elementsText = [
		'water' => 'wasser',
		'air' => 'luft',
		'fire' => 'feuer',
		'earth' => 'erde'
	];

	$concernText = [
		'love' => 'Navigiere durch dein Liebesleben...',
		'finance' => 'Analysiere deine finanziellen Sterne...',
		'work' => 'Kartiere deine Karriere-Sterne...',
		'general' => 'Erforsche dein kosmisches Potenzial...'
	];

	$concernBriefText = [
		'love' => 'Erwarte positive Energie in deinem Liebesleben; Offenheit wird Verbindung bringen.',
		'finance' => 'Finanzielles Wachstum liegt in deiner Zukunft, aber Geduld ist der Schlüssel.',
		'work' => 'Ein Karriere-Durchbruch steht bevor; bleibe fokussiert auf deine Ziele.',
		'general' => 'Kosmische Energie bringt Möglichkeiten für Wachstum in vielen Bereichen deines Lebens.'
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