<div class="{{ $divClasses }}">
    <div class="{{$wrapperClasses}}">
        <span class="color-ff0000 emailError d-none">{{ $texts->email_error }} </span>
        <span class="color-ff0000 emailErrorValid d-none">{{ $texts->email_error_valid }}</span>
        <input type="email" placeholder="{{ $texts->email_text }}" name="email" id="gtm_ap_email" class="{{$inputClasses}}" required="">
        <ul id="demo-email-list" class="email-items d-none">
            <div class="option">
            </div>
        </ul>
    </div>
</div>

@if(isset($dynamicConsent))
@include('common.emailCheckbox.emailValidationWithCorrectEmailWithDynamicConsent')
@elseif($design_id == '933811')
    @include('common.emailCheckbox.emailValidationWithCorrectEmailStatic')
@else
@include('common.emailCheckbox.emailValidationWithCorrectEmail')
@endif