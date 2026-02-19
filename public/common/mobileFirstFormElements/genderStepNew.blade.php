@php($asset_path = '/common/')
<div class="{{ $divClasses }}">
    <h6 class="inner_steptitle">{{ $texts->gender_title }}</h6>
    <div class="step_radio_row">
        <div class="{{ $innerDivClasses }}">
            <input class="form-check-input" type="radio" name="gender" id="maleradio" value="male" class="gtm-click-gender" data-gtm-value="male">
            <label class="{{ $labelClasses }}" for="maleradio">
                {{ $texts->male }} <img src="{{ asset('astro_assets/landingpages/233435/assets/images/male.png') }}" alt="male" class="img-fluid">
            </label>
        </div>
        <div class="{{ $innerDivClasses }}">
            <input class="form-check-input" type="radio" name="gender" id="femaleradio" value="female" class="gtm-click-gender" data-gtm-value="female">
            <label class="{{ $labelClasses }}" for="femaleradio">
                {{ $texts->female }} <img src="{{ asset('astro_assets/landingpages/233435/assets/images/female.png') }}" alt="female" class="img-fluid">
            </label>
        </div>
    </div>
    <p class="error gender_error text-center w-100 d-none">{{ $texts->gender_error }}</p>
</div>