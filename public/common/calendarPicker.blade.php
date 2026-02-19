@php($asset_path = '/common/')
<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-ui/1.12.1/i18n/datepicker-fr.js"></script>
<style>
    .ui-datepicker {
        font-size: 20px;
    }
    .calendar-container {
        margin: 20px auto;
    }
    
</style>

<div class="{{$divClasses ?? 'col-12  col-xxl-11 mt-3 mb-0 date-div'}}" >
    <input type="hidden" name="day" id="gtm_ap_dob_day">
    <input type="hidden" name="month" id="gtp_ap_dob_month">
    <input type="hidden" name="year" id="gtm_ap_dob_year">

    <div class="calendar-container text-white {{$innerDivClasses}}">
        <input type="text" class="{{$inputClasses}} rounded-0" id="dob" name="dob" placeholder="mm/dd/yyyy" readonly>

        <div id="calendar"></div>
    </div>

</div>

<script>
    $(document).ready(function(){
        var today = new Date(),
            defaultDate = new Date(1984, today.getMonth(), today.getDate()),
            monthArray = {!! $monthArray !!},
            dateArray = {!! $dateArray !!};

        $("#calendar").datepicker({
            dateFormat: "mm/dd/yy",
            changeMonth: true,
            changeYear: true,
            yearRange: "1940:2006",
            defaultDate: defaultDate,
            showButtonPanel: false,
            inline: true,
            monthNamesShort: monthArray,
            dayNamesMin: dateArray,
            firstDay: 0,
            onSelect: function(dateText, inst) {
                $("#dob").val(dateText);

                var date = $(this).datepicker('getDate'),
                    day = date.getDate(),
                    month = date.getMonth() + 1,
                    year = date.getFullYear();
                
                $("#gtm_ap_dob_day").val(day);
                $("#gtp_ap_dob_month").val(month);
                $("#gtm_ap_dob_year").val(year);

                updateZodiacImage();
            }
        });

        var day = defaultDate.getDate(),
            month = defaultDate.getMonth() + 1,
            year = defaultDate.getFullYear(),
            formattedDate = ("0" + month).slice(-2) + "/" + ("0" + day).slice(-2) + "/" + year;

        $("#dob").val(formattedDate);
        $("#gtm_ap_dob_day").val(day);
        $("#gtp_ap_dob_month").val(month);
        $("#gtm_ap_dob_year").val(year);
    });
</script>
