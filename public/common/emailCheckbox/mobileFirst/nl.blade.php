<style>
    .color-ff0000 {
        color: #DE3163 !important;
    }
</style>

<input name="accept_terms_type" type="hidden" value="1">
<input name="accept_terms" type="hidden" id="accept_terms" value="">
<div class=" mt-2 mx-2">
    <div class="row d-flex mt-3">
        <div class="col-1 accept_input">
            <input type="checkbox" name="terms_accept" id="get_offers" value="accept" class="">
        </div>
        <div class="col-11 accept_label">
            <label for="get_offers"  class="terms_accept_lable {{ $divClass ?? 'text-white' }}">
                Ik heb de algemene 
                <a href="{{ $terms }}" class="cartonbox {{ $termsClass }}" data-cb-type="inline" data-cb-hash="text" {{ $target }}> 
                    voorwaarden 
                </a> 
                en het 
                <a href="{{ $privacy }}" class="cartonbox fw-400 {{ $privacyClass }}" data-cb-type="inline" data-cb-hash="text" {{ $target }}> 
                    privacybeleid gelezen
                </a>  
                en ga ermee akkoord. Ik ben meerderjarig en accepteer het ontvangen van aanbiedingen van partners van Astroveo.
            </label>

               
        </div>
    </div>
    <span class="accept_input mt-3 text-start fw-bold accpetTermsError d-none color-ff0000"><p class="text-uppercase text-center mt-3">Vink dit vakje aan om uw lezing te ontvangen</p></span>
</div>