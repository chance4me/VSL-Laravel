@php($asset_path = '/common/')
<div class="{{$divClassesFist ?? 'col-6'}} ">
    <label class="choose_gender_btn">
        <img src="{{ $asset_path }}images/male-icon.png" class="text-center me-3 position-relative mb-2 pt-1 z-index-1 {{$imageClasses ?? ''}}">
        <span class="{{$labelClasses ?? 'position-relative z-index-1 montserrat color-c6dee8 fw-bold medium font24'}}">{{$man}}</span><br>
        <input type="radio" name="gender" class="gtm-gender" data-gtm-value="male" value="M" checked>
        <span class="checkmark"></span>
    </label>
</div>
<div class="{{$divClassesSecond ?? 'col-6'}}">
    <label class="choose_gender_btn">
        <img src="{{ $asset_path }}images/female-icon.png" class="me-2 position-relative mb-2 z-index-1 {{$imageClasses ?? ''}}">
        <span class="{{$labelClasses ?? 'position-relative z-index-1 montserrat color-c6dee8 fw-bold medium font24'}}">{{$woman}}</span><br>
        <input type="radio" name="gender" class="gtm-gender" data-gtm-value="female" value="F">
        <span class="checkmark"></span>
    </label>
</div>
