@php($asset_path = '/common/')
<style>

</style>

<div class="{{$divClasses ?? 'col-12 mt-3 mb-0 date-div time-div'}}" >
    <div class="date-selector" style="">
        <input type="hidden" name="day" id="gtm_ap_dob_day">
        <input type="hidden" name="month" id="gtp_ap_dob_month">
        <input type="hidden" name="year" id="gtm_ap_dob_year">
        <div class="month" id="month1"></div>
        <div class="day" id="day1"></div>
        <div class="year" id="year1"></div>
    </div>

</div>
