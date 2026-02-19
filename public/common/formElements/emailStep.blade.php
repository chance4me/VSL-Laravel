@php($asset_path = '/common/')
<div class="email-wrapper p-0 m-0 {{$wrapperCleases}}">
    <span class="error2 emailError d-none">{{$emailError}}  </span>
    <span class="error2 emailErrorValid d-none">{{$emailErrorValid}}</span>
    <input
        type="email"
        placeholder="{{$placehoder}}"
        name="email"
        id="gtm_ap_email"
        class="{{$inputClasses}}">
    <ul id="demo-email-list" class="email-items d-none">
        <div class="option">
        </div>
    </ul>
</div>
