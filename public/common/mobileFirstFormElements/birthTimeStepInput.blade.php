<div class="birth_new-step d-flex justify-content-center gap-3">
    <div class="d-flex flex-column text-center">
        <label for="hour" class="mb-1 text-start birth_label">{{$texts->hours}}</label>
        <input type="text" name="hour" id="hour" class="form-control text-center birth_box" inputmode="numeric" pattern="\d*" maxlength="2" placeholder="{{$texts->hours}}">
    </div>

    <div class="d-flex flex-column text-center">
        <label for="minute" class="mb-1 text-start birth_label">{{$texts->minutes}}</label>
        <input type="text" name="minute" id="minute" class="form-control text-center birth_box" inputmode="numeric" pattern="\d*" maxlength="2" placeholder="{{$texts->minutes}}">
    </div>
</div>