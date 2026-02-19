<div class="{{$divClass}}">
    <input type="text" placeholder="{{ $texts->city_placeholder }}" name="city" id="{{ getDynamicVariables('gtm_city_id') }}"
        class="{{$inputClasses}}" onkeypress="validateInputName(event)">
</div>