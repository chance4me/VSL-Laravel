@php($asset_path = '/common/')
<div class="{{$divClasses}}">
    <select
        class="{{$selectClasses}} hour"
        aria-label="Default select example"
        name="tobhr">
        <option value="" selected="selected">{{$hour}}</option>
        @for ($i = 0; $i < 24; $i++)
            <option value="{{$i}}">{{$i}}</option>
        @endfor
    </select>
</div>
<div class="{{$divClasses}}">
    <select
        class="{{$selectClasses}} min"
        aria-label="Default select example" name="tobmin">
        <option value="" selected="selected">{{$min}}</option>
        @for ($i = 0; $i < 60; $i++)
            <option value="{{$i}}">{{$i}}</option>
        @endfor
    </select>
</div>

