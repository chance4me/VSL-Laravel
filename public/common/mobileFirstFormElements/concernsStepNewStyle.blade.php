<div class="{{$divClasses}}">
    <label class="choose_concerns_btn radio_concerns_btn {{$labelClasses}}" data-value="work">
        <span class=" position-relative z-index-1  font-18 ">{{ $texts->work }}</span><br>
        <input type="radio" name="concerns" value="work" class="gtm-click-concern"
            data-gtm-value="1">
        <span class="checkmark"></span>
    </label>
</div>
<div class="{{$divClasses}}">
    <label class="choose_concerns_btn radio_concerns_btn {{$labelClasses}}" data-value="finance">
        <span class=" position-relative z-index-1  font-18 ">{{ $texts->finance }}</span><br>
        <input type="radio" name="concerns" value="finance" class="gtm-click-concern"
            data-gtm-value="2">
        <span class="checkmark"></span>
    </label>
</div>
<div class="{{$divClasses}}">
    <label class="choose_concerns_btn radio_concerns_btn {{$labelClasses}}"  data-value="love">
        <span class=" position-relative z-index-1  font-18">{{ $texts->love }}</span><br>
        <input type="radio" name="concerns" value="love" class="gtm-click-concern"
            data-gtm-value="3">
        <span class="checkmark"></span>
    </label>
</div>
<div class="{{$divClasses}}">
    <label class="choose_concerns_btn radio_concerns_btn {{$labelClasses}}"  data-value="general">
        <span class=" position-relative z-index-1 font-18">{{ $texts->general }}</span><br>
        <input type="radio" name="concerns" value="general" class="gtm-click-concern"
            data-gtm-value="4">
        <span class="checkmark"></span>
    </label>
</div>
<p class="error concerns_error text-center d-none">{{ $texts->concern_error??'' }}</p>


