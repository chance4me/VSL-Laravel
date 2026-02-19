@php($asset_path = '/common/')
<style>

</style>

<div class="{{$divClasses ?? 'col-12 mt-3 mb-0 date-div time-div'}} ">
    <div class="date-selector" style="">
        <input type="hidden" name="tobhr" id="hour">
        <input type="hidden" name="tobmin" id="moment">
        <input type="hidden" name="timeType" id="timeType">
        <div class="hour" id="hour1"></div>
        <div class="moment" id="moment1"></div>
        <div class="timeType" id="timeType1"></div>
    </div>

</div>

