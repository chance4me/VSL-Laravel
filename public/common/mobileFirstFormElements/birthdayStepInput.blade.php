<div class="birth_new-step d-flex justify-content-center gap-3">
    <div class="d-flex flex-column text-center">
        <label for="day" class="mb-1 text-start birth_label">{{$texts->day}}</label>
        <input type="text" name="day" id="{{ getDynamicVariables('gtm_dob_day_id') }}" class="form-control text-center birth_box" inputmode="numeric" pattern="\d*" maxlength="2" placeholder="{{$texts->day}}">
    </div>

    <div class="d-flex flex-column text-center">
        <label for="month" class="mb-1 text-start birth_label">{{$texts->month}}</label>
        <input type="text" name="month" id="{{ getDynamicVariables('gtm_dob_month_id') }}" class="form-control text-center birth_box" inputmode="numeric" pattern="\d*" maxlength="2" placeholder="{{$texts->month}}">
    </div>

    <div class="d-flex flex-column text-center">
        <label for="year" class="mb-1 text-start birth_label">{{$texts->year}}</label>
        <input type="text" name="year" id="{{ getDynamicVariables('gtm_dob_year_id') }}" class="form-control text-center birth_box" inputmode="numeric" pattern="\d*" maxlength="4" placeholder="{{$texts->year}}">
    </div>
</div>