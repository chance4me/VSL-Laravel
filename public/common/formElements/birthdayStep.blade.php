@php($asset_path = '/common/')
<div class="row justify-content-center">
    <div class="col-4 {{$needMdClass ?? 'col-md-3'}}">
        <select name="day" id="gtm_ap_dob_day" class="{{$selectClasses}} day" aria-label="Default select example ">
            <option value="" selected="selected">{{$day}}</option>
            @for ($i = 1; $i < 32; $i++) <option value="{{$i}}">{{$i}}</option>
            @endfor
        </select>
    </div>
    <div class="col-4 {{$needMdClass ?? 'col-md-3'}}">
        <select name="month" id="gtp_ap_dob_month" class="{{$selectClasses}} month" aria-label="Default select example ">
            <option value="" selected="selected">{{$month}}</option>
            @for ($i = 1; $i < 13; $i++) <option value="{{$i}}">{{$i}}</option>
            @endfor
        </select>
    </div>
    <div class="col-4 {{$needMdClass ?? 'col-md-3'}} ">
        <select name="year" id="gtm_ap_dob_year" class="{{$selectClasses}} year" aria-label="Default select example ">
            <option value="" selected="selected">{{$year}}</option>
            @for ($i = 1940; $i < 2003; $i++) <option value="{{$i}}">{{$i}}</option>
            @endfor
        </select>
    </div>
    <span class="error" id="step_3_error"></span>
</div>
