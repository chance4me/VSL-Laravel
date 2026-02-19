@php($asset_path = '/common/')
<style>
.date-selector {
    height: 230px;
}
.date-div{
    min-height: 260px;
}
.highlight-item.animate {
    font-size: 18px;
    line-height: 30px;
}
.date-selector .select-wrap {
    font-size: 16px;
}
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