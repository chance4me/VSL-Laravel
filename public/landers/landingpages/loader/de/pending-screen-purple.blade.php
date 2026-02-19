@php
	$zodiacSetPath = '/astro_assets/sets/set62/';

	$data = [
		'step_1_title' => 'Die Sterne bereiten sich darauf vor, deinen Weg zu enthüllen...',
		'loading_text' => 'LÄDT...',
		'element' => 'Element : ',
		'step_2_title' => 'Basierend auf deinem <span class="signName">[Sternzeichen]</span> wird deine <span class="elementName">[Element]</span>-Energie
		mit dem Universum in Einklang gebracht...',
		'step_3_title' => 'Dein Liebesleben wird analysiert....',
		'step_4_title' => 'Erwarte positive Energie in deinem Liebesleben; Offenheit bringt Verbindung.',
		'step_5_title' => 'Dein persönliches Horoskop ist bereit!',
		'sticky_text' => 'Dein persönliches Horoskop ist unterwegs. Bitte überprüfe in Kürze dein E-Mail-Postfach!'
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
		'capricorn' => 'steinbock',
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
		'love' => 'Dein Liebesleben wird analysiert...',
		'finance' => 'Deine finanziellen Sterne werden analysiert...',
		'work' => 'Deine Karriere-Sterne werden kartiert...',
		'general' => 'Dein kosmisches Potenzial wird erforscht...'
	];

	$concernBriefText = [
		'love' => 'Erwarte positive Energie in deinem Liebesleben; Offenheit bringt Verbindung.',
		'finance' => 'Finanzielles Wachstum liegt vor dir, doch Geduld ist entscheidend.',
		'work' => 'Ein beruflicher Durchbruch zeichnet sich ab; bleibe fokussiert auf deine Ziele.',
		'general' => 'Kosmische Energie bringt Chancen für Wachstum in vielen Bereichen deines Lebens.'
	];

	$domain = request()->getHost();

	switch ($domain) {
		case 'lp.all-universe.com':
			$zodiacSetPath = '/astro_assets/sets/set63/';

			$cssVariables = [
				'sign_loader_title_text' => '#FF8F4E',
				'sign_loader_text_design_border' => '#FF8F4E',
				'sign_loader_text_design_bg' => '#fee3d4',
				'element_shadow_bg' => '#FF8F4E',
				'sign_wheel_div_bg' => '#FF8F4E',
				'wheel_border' => '#FF8F4E',
				'wheel_div_sec_before_border' => '#FF8F4E',
				'wheel_div_sec_active' => '#fee3d4',
				'spin_bg' => '#fee3d4',
				'spin_border' => '#FF8F4E',
			];
			break;

		default:
			$cssVariables = [
				'sign_loader_title_text' => '#fff',
				'sign_loader_text_design_border' => '#64337d',
				'sign_loader_text_design_bg' => '#372558',
				'element_shadow_bg' => '#572a9e2b',
				'sign_wheel_div_bg' => '#fff',
				'wheel_border' => '#fff',
				'wheel_div_sec_before_border' => '#fff',
				'wheel_div_sec_active' => '#FFC436',
				'spin_bg' => '#372558',
				'spin_border' => '#fff',
			];
			break;
	}
@endphp

@include('/landers/landingpages/loader/pending-screen-animation', [
	'data' => $data, 
	'zodiacSetPath' => $zodiacSetPath, 
	'zodiacSigns' => $zodiacSigns,
	'elementsText' => $elementsText,
	'concernText' => $concernText,
	'concernBriefText' => $concernBriefText,
	'cssVariables' => $cssVariables
])