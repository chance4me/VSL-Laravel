@php
	$zodiacSetPath = '/astro_assets/sets/set62/';

	$data = [
		'step_1_title' => 'The Stars are getting ready to reveal your path...',
		'loading_text' => 'LOADING...',
		'element' => 'Element : ',
		'step_2_title' => 'Based on your <span class="signName">[Zodiac Sign]</span>, your <span class="elementName">[Element]</span> energy is
		being aligned with the universe...',
		'step_3_title' => 'Navigating your love life....',
		'step_4_title' => 'Expect positive energy in your love life; openness will bring connection.',
		'step_5_title' => 'Your personal horoscope is ready!',
	];

	$zodiacSigns = [
		'aries' => 'aries',
		'taurus' => 'taurus',
		'gemini' => 'gemini',
		'cancer' => 'cancer',
		'leo' => 'leo',
		'virgo' => 'virgo',
		'libra' => 'libra',
		'scorpio' => 'scorpio',
		'sagittarius' => 'sagittarius',
		'capricorn' => 'capricorn',
		'aquarius' => 'aquarius',
		'pisces' => 'pisces',
	];

	$elementsText = [
		'water' => 'water',
		'air' => 'air',
		'fire' => 'fire',
		'earth' => 'earth'
	];

	$concernText = [
		'love' => 'Navigating your love life...',
		'finance' => 'Analyzing your financial stars...',
		'work' => 'Mapping your career stars...',
		'general' => 'Exploring your cosmic potential...'
	];

	$concernBriefText = [
		'love' => 'Expect positive energy in your love life; openness will bring connection.',
		'finance' => 'Financial growth is in your future, but patience is key.',
		'work' => 'A career breakthrough is on the horizon; stay focused on your goals.',
		'general' => 'Cosmic energy brings opportunities for growth in many areas of your life.'
	];

	$domain = request()->getHost();

	switch ($domain) {
		case 'lp.all-universe.com':
			$zodiacSetPath = '/astro_assets/sets/set63/';

			$cssVariables = [
				'sign_loader_title_text' => '#fff',
				'sign_loader_text_design_border' => '#5E4784',
				'sign_loader_text_design_bg' => '#443360',
				'element_shadow_bg' => '#3E2D5A',
				'sign_wheel_div_bg' => '#3E2D5A',
				'wheel_border' => '#5E4784',
				'wheel_div_sec_before_border' => '#5E4784',
				'wheel_div_sec_active' => '#5E4784',
				'spin_bg' => '#443360',
				'spin_border' => '#5E4784',
			];
			break;

		default:
			$cssVariables = [
				'sign_loader_title_text' => '#fff',
				'sign_loader_text_design_border' => '#4556A6',
				'sign_loader_text_design_bg' => '#1a1347b4',
				'element_shadow_bg' => '#4556a62b',
				'sign_wheel_div_bg' => '#fff',
				'wheel_border' => '#fff',
				'wheel_div_sec_before_border' => '#fff',
				'wheel_div_sec_active' => '#FFC436',
				'spin_bg' => '#393766',
				'spin_border' => '#fff',
			];
			break;
	}


	

@endphp

@include('/astro_assets/common/css/loader-animation/style', $cssVariables)

	<div>
		<div id="particles-js"></div>

		<!-- sign loader step2 -->
		<div class="sign_rotate_step_2  text-center wheel-container loader_step_1">
			<div class="d-flex align-items-center justify-content-between bottom_loading_div">
				<div class="loader_counter">
					<h6 class="progressValue">10%</h6>
				</div>
				<div class="loading right_loading_text loadingText">
					@foreach (str_split($data['loading_text']) as $char)
						<span>{{ $char }}</span>
					@endforeach
				</div>
			</div>
		</div>

	</div>

    <!-- JS -->
    <script src="/astro_assets/common/js/particles.min.js"></script>
    <script src="/astro_assets/common/js/animation-loader-progressbar.js"></script>

    <script type="text/javascript">
		var zodiacSetPath = '{{$zodiacSetPath}}';
		var zodiacSignsText = {!! json_encode($zodiacSigns) !!};
		var elementsText = {!! json_encode($elementsText) !!};
		var concernText = {!! json_encode($concernText) !!};
		var concernBriefText = {!! json_encode($concernBriefText) !!};
		var step_2_title = {!! json_encode($data['step_2_title']) !!};
    </script>