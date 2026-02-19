@php
	$zodiacSetPath = '/astro_assets/sets/set63/';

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

	$cssVariables = [
		'sign_loader_title_text' => '#FF8F4E',
		'sign_loader_text_design_border' => '#FF8F4E',
		'sign_loader_text_design_bg' => '#fee3d4',
		'element_shadow_bg' => '#FF8F4E',
		'sign_wheel_div_bg' => '#ff8f4e00',
		'wheel_border' => '#FF8F4E',
		'wheel_div_sec_before_border' => '#FF8F4E',
		'wheel_div_sec_active' => '#fee3d4',
		'spin_bg' => '#fee3d4',
		'spin_border' => '#FF8F4E',
	];	

@endphp

@php
function generateZodiacWheel($zodiacSigns, $zodiacSetPath, $rotate=false) {
    $html = '<div class="sign_wheel_div">
                <div id="wheel">
                    <div id="inner-wheel" class="' . $rotate . '">';

    foreach ($zodiacSigns as $sign => $image) {
        $html .= '<div class="sec ' . $sign . '">
                      <span>
                          <img src="'. $zodiacSetPath . $sign . '.png" class="img-fluid" alt="' . $sign . '.png">
                      </span>
                  </div>';
    }

    $html .= '    </div>
                    <div id="spin">
                        <div id="inner-spin">
                            <img src="' . $zodiacSetPath . '/wheel_middle_img.png" class="img-fluid selectedSign" alt="' . $zodiacSetPath . '/wheel_middle_img.png">
                        </div>
                    </div>
                </div>
            </div>';
    return $html;
}

@endphp

@include('/astro_assets/common/css/loader-animation/style', $cssVariables)

<style>
	.loader-progress-bar-container {
		width: 70%;
		height: 20px;
		background-color: rgb(115 71 71 / 20%);
		border-radius: 50px;
		overflow: hidden;
		margin: 20px auto;
	}

	.loader-progress-bar {
		width: 0%;
		height: 100%;
		background: linear-gradient(45deg, #FF8F4E, #FF8F4E);
		transition: width 1.2s ease-in-out;
		border-radius: 50px;
	}

	.dynamic-loader-text {
		font-size: 18px;
		font-weight: 500;
		padding: 10px;
		max-width: 700px;
		margin: 0 auto;
	}
</style>


<div class="sign_rotate_step_2 text-center wheel-container loader_step_1">
	<div class="row justify-content-between">
		<div class="col-12 col-md-7 left-section">
			<div class="loader-progress-bar-container">
				<div class="loader-progress-bar" id="loader-progress-bar"></div>
			</div>

			<div class="dynamic-loader-text mt-4 text-dark" id="dynamic-loader-text">
				<!-- Text will be injected here -->
			</div>
			{!! generateZodiacWheel($zodiacSigns, $zodiacSetPath, 'rotate_wheel') !!}
		</div>
	</div>
</div>

<script type="text/javascript">
	let currentText = 0;
	let progressStep = 0;
	let texts = [];
	let textElement;
	let loaderProgressBar;
	let sign;
	let executedAnimationLoader = false;

	function getZodiacSignForLoader(month, day) {
		let zodiacSigns = {
			
			1: {startMonth: 3, startDay: 21, endMonth: 4, endDay: 19, sign: 'aries'},
			2: {startMonth: 4, startDay: 20, endMonth: 5, endDay: 20, sign: 'taurus'},
			3: {startMonth: 5, startDay: 21, endMonth: 6, endDay: 21, sign: 'gemini'},
			4: {startMonth: 6, startDay: 22, endMonth: 7, endDay: 22, sign: 'cancer'},
			5: {startMonth: 7, startDay: 23, endMonth: 8, endDay: 22, sign: 'leo'},
			6: {startMonth: 8, startDay: 23, endMonth: 9, endDay: 22, sign: 'virgo'},
			7: {startMonth: 9, startDay: 23, endMonth: 10, endDay: 23, sign: 'libra'},
			8: {startMonth: 10, startDay: 24, endMonth: 11, endDay: 21, sign: 'scorpio'},
			9: {startMonth: 11, startDay: 22, endMonth: 12, endDay: 21, sign: 'sagittarius'},
			10: {startMonth: 12, startDay: 22, endMonth: 1, endDay: 19, sign: 'capricorn'},
			11: {startMonth: 1, startDay: 20, endMonth: 2, endDay: 18, sign: 'aquarius'},
			12: {startMonth: 2, startDay: 19, endMonth: 3, endDay: 20, sign: 'pisces'}
		};

		for (let key in zodiacSigns) {
			let signInfo = zodiacSigns[key];
			if ((month === signInfo.startMonth && day >= signInfo.startDay) ||
				(month === signInfo.endMonth && day <= signInfo.endDay)) {
				return signInfo.sign;
			}
		}
		return null;
	}

	function showNextText() {
		if (currentText < texts.length) {
			textElement.classList.remove("visible");

			setTimeout(() => {
				textElement.innerHTML = texts[currentText];
				textElement.classList.add("visible");

				loaderProgressBar.style.width = `${(currentText + 1) * progressStep}%`;

				if (currentText === 2) {
					$(`.${sign}`).not('.loader_step_1').addClass('active');
					$('#inner-wheel').removeClass('rotate_wheel');
				}

				currentText++;
				setTimeout(showNextText, 1200);
			}, 100);
		}

		if (currentText === texts.length) {
			executedAnimationLoader = true;
		}
	}

	function initiateLoader() {
		const month = parseInt($('#gtp_ap_dob_month').val()) || new Date().getMonth() + 1;
		const day = parseInt($('#gtm_ap_dob_day').val()) || new Date().getDate();
		sign = getZodiacSignForLoader(month, day);
		const concern = $('input[name="concerns"]:checked').val() || 'love';
		const name = $('input[name="first_name"]').val() || 'You';

		if(concern == "general"){
			concern == "your concerns";
		}
		texts = [
			`Calculating Your 2025 Horoscope, <b>${name}</b>.`,
			`Aligning your sign with this year’s planetary movements and your concern about <b>${concern}</b>...`,
			`This takes just a few seconds. We're mapping your zodiac sign to upcoming transits, moon phases, and planetary influences — to prepare your personalized insight.`,
			`This is a <b>high-impact year</b> for <b>${sign}</b>.`,
			`Just aligned! Your personalized 2025 horoscope is ready`
		];

		currentText = 0;
		textElement = document.getElementById("dynamic-loader-text");
		loaderProgressBar = document.getElementById("loader-progress-bar");
		progressStep = 100 / texts.length;
		// $('.progressBar .style_line__9VJjG').addClass('d-none');

		showNextText();
	}

</script>