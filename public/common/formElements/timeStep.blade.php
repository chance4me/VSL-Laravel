@php($asset_path = '/common/')
<div class="col-12 text-center {{$divClasses}}">
    <ul class="list-inline list-unstyled flex-columb {{$ulClasses}}">
        <li class="list-inline-item">
            <label class="choose_yesno_btn choose_yesno_btn_yes">
                <span class="{{$spanClasses}}">{{$yes}}</span><br>
                <input type="radio" name="yesno" value="1" class="gtm-birthtime" data-gtm-value="yes" checked>
                <span class="checkmark"></span>
            </label>
        </li>
        <li class="list-inline-item">
            <label class="choose_yesno_btn choose_yesno_btn_no">
                <span class="{{$spanClasses}}">{{$no}}</span><br>
                <input type="radio" name="yesno" value="2" class="gtm-birthtime" data-gtm-value="no">
                <span class="checkmark"></span>
            </label>
        </li>
    </ul>
    <p class="{{$hasTextUnder ? '' : 'd-none'}} {{$textClasses}}">{{$textUnder}}</p>
</div>


