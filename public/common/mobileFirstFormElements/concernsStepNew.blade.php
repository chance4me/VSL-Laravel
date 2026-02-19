<div class="{{ $divClasses }}">
    <input class="form-check-input choose_concerns_btn gtm-click-concern" value="work" data-gtm-value="1" type="radio" name="concerns" id="concernsadio1" data-value="work">
    <label class="form-check-label" for="concernsadio1">
        {{ $texts->work }} <img src="{{ $asset_path }}assets/images/work.png" alt="work" class="img-fluid">
    </label>
</div>
<div class="{{ $divClasses }}">
    <input class="form-check-input choose_concerns_btn gtm-click-concern" value="finance" data-gtm-value="2" type="radio" name="concerns" id="concernsadio2" data-value="finance">
    <label class="form-check-label" for="concernsadio2">
        {{ $texts->finance }} <img src="{{ $asset_path }}assets/images/finance.png" alt="finance" class="img-fluid">
    </label>
</div>
<div class="{{ $divClasses }}">
    <input class="form-check-input choose_concerns_btn gtm-click-concern" value="love" data-gtm-value="3" type="radio" name="concerns" id="concernsadio3" data-value="love">
    <label class="form-check-label" for="concernsadio3">
        {{ $texts->love }} <img src="{{ $asset_path }}assets/images/love.png" alt="love" class="img-fluid">
    </label>
</div>
<div class="{{ $divClasses }}">
    <input class="form-check-input choose_concerns_btn gtm-click-concern" value="general" data-gtm-value="4" type="radio" name="concerns" id="concernsadio4" data-value="general">
    <label class="form-check-label" for="concernsadio4">
        {{ $texts->general }} <img src="{{ $asset_path }}assets/images/general.png" alt="general" class="img-fluid">
    </label>
</div>
<p class="error concerns_error text-center d-none">{{ $texts->concern_error??'' }}</p>