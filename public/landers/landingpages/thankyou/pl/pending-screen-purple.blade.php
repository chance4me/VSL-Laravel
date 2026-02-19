@php
	$zodiacSetPath = '/astro_assets/sets/set69/';

	$data = [
		'step_1_title' => 'Gwiazdy są gotowe, aby ujawnić twoją ścieżkę...',
		'loading_text' => 'ŁADOWANIE...',
		'element' => 'Element: ',
		'step_2_title' => 'Na podstawie twojego <span class="signName">[Zodiac Sign]</span> twoja energia <span class="elementName">[Element]</span> jest dostosowywana do wszechświata...',
		'step_3_title' => 'Nawigacja po twoim życiu miłosnym...',
		'step_4_title' => 'Spodziewaj się pozytywnej energii w swoim życiu miłosnym; otwartość przyniesie połączenie.',
		'step_5_title' => 'Twoje osobiste horoskop jest gotowe!',
	];

	$zodiacSigns = [
		'aries' => 'baran',
		'taurus' => 'byk',
		'gemini' => 'bliźnięta',
		'cancer' => 'rak',
		'leo' => 'lew',
		'virgo' => 'panna',
		'libra' => 'waga',
		'scorpio' => 'skorpion',
		'sagittarius' => 'strzelec',
		'capricorn' => 'koziorożec',
		'aquarius' => 'wodnik',
		'pisces' => 'ryby',
	];

	$elementsText = [
		'water' => 'woda',
		'air' => 'powietrze',
		'fire' => 'ogień',
		'earth' => 'ziemia'
	];

	$concernText = [
		'love' => 'Nawigacja po twoim życiu miłosnym...',
		'finance' => 'Analiza twoich finansowych gwiazd...',
		'work' => 'Mapowanie twoich gwiazd zawodowych...',
		'general' => 'Eksploracja twojego kosmicznego potencjału...'
	];

	$concernBriefText = [
		'love' => 'Spodziewaj się pozytywnej energii w swoim życiu miłosnym; otwartość przyniesie połączenie.',
		'finance' => 'Wzrost finansowy jest w twojej przyszłości, ale cierpliwość jest kluczowa.',
		'work' => 'Przełom w karierze jest na horyzoncie; trzymaj się swoich celów.',
		'general' => 'Kosmiczna energia przynosi możliwości rozwoju w wielu obszarach twojego życia.'
	];


	$cssVariables = [
		'sign_loader_title_text' => '#BE2E9E',
		'sign_loader_text_design_border' => '#BE2E9E',
		'sign_loader_text_design_bg' => '#f8e5ee',
		'element_shadow_bg' => '#f8e5ee',
		'sign_wheel_div_bg' => '#ff8f4e00',
		'wheel_border' => '#BE2E9E',
		'wheel_div_sec_before_border' => '#BE2E9E',
		'wheel_div_sec_active' => '#f8e5ee',
		'spin_bg' => '#f8e5ee',
		'spin_border' => '#BE2E9E',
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