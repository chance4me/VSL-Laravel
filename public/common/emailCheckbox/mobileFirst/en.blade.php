<input name="accept_terms_type" type="hidden" value="1">
<input name="accept_terms" type="hidden" id="accept_terms" value="">
<div class=" text-white mt-2 mx-2">
    <style>
        .accept_input{
             width: 1px; 
            text-align: center;

        }
        .checkbox-border{
            outline: 2px solid #c00;
        }
        a{
            font-weight: bold;
            text-decoration: underline;
        }
        a:hover{
            color: #fff;
        }
    </style>
    <div class="row d-flex mt-3">
        <div class="col-2 accept_input px-3">
            <input type="checkbox" name="terms_accept" id="get_offers" value="accept" class="">
        </div>
        <div class="col-10 accept_label">
            <label for="get_offers"  class="terms_accept_lable">
                I've read and agree to the 
                <a href="{{ $terms }}" class="text-white cartonbox {{ $termsClass }}" data-cb-type="inline" data-cb-hash="text" {{ $target }}> 
                    terms and conditions 
                </a> 
                and the  
                <a href="{{ $privacy }}" class="text-white cartonbox fw-400 {{ $privacyClass }}" data-cb-type="inline" data-cb-hash="text" {{ $target }}> 
                    privacy policy.
                </a>  
                I am of legal age and accept to receive Astroveo partner’s offers.
            </label>
        </div>
    </div>
    <span class="accept_input mt-3 text-start fw-bold accpetTermsError d-none color-ff0000"><p class="text-uppercase text-center mt-3">Check this box to receive your reading</p></span>
</div>