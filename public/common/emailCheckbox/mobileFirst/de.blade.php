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
                Ich habe die Allgemeinen
                <a href="{{ $terms }}" class="cartonbox {{ $termsClass }}" data-cb-type="inline" data-cb-hash="text" {{ $target }}> 
                    Geschäftsbedingungen
                </a> 
                und die
                <a href="{{ $privacy }}" class="cartonbox fw-400 {{ $privacyClass }}" data-cb-type="inline" data-cb-hash="text" {{ $target }}> 
                    Datenschutzbestimmungen
                </a>  
                gelesen und bin damit einverstanden.
                Ich bin volljährig und akzeptiere, Angebote von Astroveo-Partnern zu erhalten.
            </label>

               
        </div>
    </div>
    <span class="accept_input mt-3 text-start fw-bold accpetTermsError d-none color-ff0000"><p class="text-uppercase text-center mt-3">Aktivieren Sie dieses Kontrollkästchen, um Ihre Lektüre zu erhalten</p></span>
</div>