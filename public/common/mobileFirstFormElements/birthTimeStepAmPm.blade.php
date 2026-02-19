<div class="{{ $divClasses }} d-flex justify-content-center">
    <select
        class="{{$selectClasses}} hour"
        aria-label="Default select example"
        name="tobhr">
        <option value="" selected="selected">{{$texts->hours}}</option>
        @for ($i = 0; $i < 24; $i++)
            <option value="{{$i}}">{{$i}}</option>
        @endfor
    </select>
    <select
        class="{{$selectClasses}} min"
        aria-label="Default select example" name="tobmin">
        <option value="" selected="selected">{{$texts->minutes}}</option>
        @for ($i = 0; $i < 60; $i++)
            <option value="{{$i}}">{{$i}}</option>
        @endfor
    </select>
    <select
        class="{{$selectClasses}} timeType" aria-label="Default select example" name="timeType">
        <option value="0" selected="selected">AM</option>
        <option value="1">PM</option>
    </select>
</div>
