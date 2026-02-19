<div class="{{ $divClasses }} d-flex justify-content-center">
    <div class="select-wrapper label_text">
        <span>{{$texts->hours}}</span>
        <select class="{{$selectClasses}} hour" aria-label="Default select example" name="tobhr">
            <option value="" selected="selected">{{$texts->hours}}</option>
            @for ($i = 0; $i < 24; $i++)
                <option value="{{$i}}">{{$i}}</option>
            @endfor
        </select>
    </div>

    <div class="select-wrapper label_text">
        <span>{{$texts->minutes}}</span>
        <select class="{{$selectClasses}} min" aria-label="Default select example" name="tobmin">
            <option value="" selected="selected">{{$texts->minutes}}</option>
            @for ($i = 0; $i < 60; $i++)
                <option value="{{$i}}">{{$i}}</option>
            @endfor
        </select>
    </div>
</div>
