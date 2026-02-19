<div class="{{ $divClasses }} d-flex justify-content-center">
    <select name="day" id="{{ getDynamicVariables('gtm_dob_day_id') }}" class="{{$selectClasses}} day" aria-label="Default select example">
        <option value="" disabled>{{$texts->day}}</option>
        @for ($i = 1; $i < 32; $i++)
            <option value="{{$i}}" {{ $i == date('d') ? 'selected' : '' }}>{{$i}}</option>
        @endfor
    </select>
    <select name="month" id="{{ getDynamicVariables('gtm_dob_month_id') }}" class="{{$selectClasses}} month" aria-label="Default select example">
        <option value="" disabled>{{$texts->month}}</option>
        @for ($i = 1; $i < 13; $i++)
            <option value="{{$i}}" {{ $i == date('m') ? 'selected' : '' }}>{{$i}}</option>
        @endfor
    </select>
    <select name="year" id="{{ getDynamicVariables('gtm_dob_year_id') }}" class="{{$selectClasses}} year" aria-label="Default select example">
        <option value="" disabled>{{$texts->year}}</option>
        @for ($i = date('Y') - 100; $i <= date('Y') - 18; $i++)
            <option value="{{$i}}" {{ $i == 1984 ? 'selected' : '' }}>{{$i}}</option>
        @endfor
    </select>
</div>
