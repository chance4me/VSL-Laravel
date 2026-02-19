<div class="{{ $divClasses }} d-flex justify-content-center">
    <div class="select-wrapper">
        <label for="{{ getDynamicVariables('gtm_dob_day_id') }}" class="label_text">{{$texts->day}}</label>
        <select name="day" id="{{ getDynamicVariables('gtm_dob_day_id') }}" class="{{$selectClasses}} day" aria-label="Default select example ">
            <option value="" selected="selected">{{$texts->day}}</option>
            @for ($i = 1; $i < 32; $i++) 
                <option value="{{$i}}">{{$i}}</option>
            @endfor
        </select>
    </div>

    <div class="select-wrapper">
        <label for="{{ getDynamicVariables('gtm_dob_month_id') }}" class="label_text">{{$texts->month}}</label>
        <select name="month" id="{{ getDynamicVariables('gtm_dob_month_id') }}" class="{{$selectClasses}} month" aria-label="Default select example ">
            <option value="" selected="selected">{{$texts->month}}</option>
            @for ($i = 1; $i < 13; $i++) 
                <option value="{{$i}}">{{$i}}</option>
            @endfor
        </select>
    </div>

    <div class="select-wrapper">
        <label for="{{ getDynamicVariables('gtm_dob_year_id') }}" class="label_text">{{$texts->year}}</label>
        <select name="year" id="{{ getDynamicVariables('gtm_dob_year_id') }}" class="{{$selectClasses}} year" aria-label="Default select example ">
            <option value="" selected="selected">{{$texts->year}}</option>
            @for ($i = date('Y')-100 ; $i <= date('Y')-18; $i++) 
                <option value="{{$i}}">{{$i}}</option>
            @endfor
        </select>
    </div>
</div>
