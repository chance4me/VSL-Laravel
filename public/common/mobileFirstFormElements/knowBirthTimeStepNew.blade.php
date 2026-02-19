<div class="{{ $divClasses?? '' }}">
    <input class="form-check-input know-birth-time" type="radio" name="know_birth_time" id="rightradio" value="Yes" data-gtm-value="yes" data-value="yes">
    <label class="form-check-label " for="rightradio">
        {{ $texts->yes }} <img src="{{ $asset_path }}assets/images/right.png" alt="right" class="img-fluid">
    </label>
</div>
<div class="{{ $divClasses?? '' }}">
    <input class="form-check-input know-birth-time" type="radio" name="know_birth_time" id="wrongradio" value="no" data-gtm-value="no" data-value="no">
    <label class="form-check-label" for="wrongradio">
        {{ $texts->no }} <img src="{{ $asset_path }}assets/images/wrong.png" alt="wrong" class="img-fluid">
    </label>
</div>