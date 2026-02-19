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

	<div>
		<div id="particles-js"></div>

		<!-- sign loader step2 -->
		<div class="sign_rotate_step_2  text-center wheel-container loader_step_1">
			<h6 class="display_sign_title step_1_title">{{$data['step_1_title']}}</h6>
			

			<div class="row justify-content-between zoom-in" >
				<div class="col-12 col-md-7 left-section">
					{!! generateZodiacWheel($zodiacSigns, $zodiacSetPath, 'rotate_wheel') !!}
				</div>
				<div class="col-12 col-md-5 my-auto text-center text-md-start right-section loader_steps"  style="display: none;">
					<div class=" sign_loader_text_design">

						<!-- Step 2 Box -->
						<div class="sign_display_text opacity_ani flex_style step_2_box">
							<img src="/astro_assets/sets/set62/colored_set/aquarius.png" class="img-fluid selectedSign"
								alt="aquarius.png">
							<div>
								<h4 class="text-capitalize Aurora signName">[Zodiac Sign]</h4>
								<p>{{$data['element']}}<span class="elementName">[Element]</span></p>
							</div>
						</div>

						<!-- Step 3 Box -->
						<div class="display_element_text opacity_ani flex_style step_3_box" style="display: none;">
							<img src="/astro_assets/sets/set62/love.png" class="img-fluid concernImg"
								alt="heart_element.png">
							<div class="element_shadow"></div>
							<p class="concernMsg">{{$data['step_3_title']}}</p>
						</div>

						<!-- Step 4 Box -->
						<div class="display_lovelife_text opacity_ani flex_style step_4_box" style="display: none;">
							<p class="mt-0 w-70 concernBriefText">{{$data['step_4_title']}}</p>
						</div>

						<!-- Step 5 Box -->
						<div class="display_horscope_text opacity_ani flex_style step_5_box" style="display: none;">
							<p class="mt-0 w-70">{{$data['step_5_title']}}</p>
						</div>

					</div>
				</div>
			</div>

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

		<!-- sign loader step3 -->
		<div class="sign_rotate_step_3 disply_selected_sign mt-3 loader_step_2" style="display: none;">
			<div class="d-flex align-items-center justify-content-between bottom_loading_div">
				<div class="loader_counter">
					<h6>30%</h6>
				</div>
				<div class="loading right_loading_text">
					@foreach (str_split($data['loading_text']) as $char)
						<span>{{ $char }}</span>
					@endforeach
				</div>
			</div>
		</div>

	</div>

    <!-- JS -->
    <script src="/astro_assets/common/js/particles.min.js"></script>
    <script src="/astro_assets/common/js/animation-loader-v2.js"></script>

    <script type="text/javascript">
		var zodiacSetPath = '{{$zodiacSetPath}}';
		var zodiacSignsText = {!! json_encode($zodiacSigns) !!};
		var elementsText = {!! json_encode($elementsText) !!};
		var concernText = {!! json_encode($concernText) !!};
		var concernBriefText = {!! json_encode($concernBriefText) !!};
		var step_2_title = {!! json_encode($data['step_2_title']) !!};
		var step_1_heading = {!! json_encode($data['step_1_heading']) !!};
		var step_2_heading = {!! json_encode($data['step_2_heading']) !!};
		var step_3_heading = {!! json_encode($data['step_3_heading']) !!};
    </script>