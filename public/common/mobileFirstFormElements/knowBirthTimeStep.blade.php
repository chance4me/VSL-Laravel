<div class="{{ $divClasses?? '' }}">
    <label class="choose_concerns_btn  {{ $labelClasses?? '' }}" >
        <span class="position-relative z-index-1 font-18">{{ $texts->yes }}</span><br>
        <input type="radio" name="know_birth_time" value="Yes"
            class="know-birth-time" data-gtm-value="yes" data-value="yes">
        <span class="checkmark"></span>
    </label>
</div>
<div class="{{ $divClasses?? '' }}">
    <label class="choose_concerns_btn know-birth-time {{ $labelClasses?? '' }}" data-value="no">
        <span class="position-relative z-index-1 font-18">{{ $texts->no }}</span><br>
        <input type="radio" name="know_birth_time" value="no"
            class="know-birth-time" data-gtm-value="no" data-value="no">
        <span class="checkmark"></span>
    </label>
</div>
<p class="error know_birth_time_error text-center d-none">{{ $texts->time_know_error??'' }}</p>
