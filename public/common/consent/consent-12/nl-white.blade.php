<style>
    .content-manager-step p {
        color: #b7b3b3;
        font-size: 14px;
        line-height: 20px;
        margin-bottom: 10px;
    }

    .content-manager-step .termsLine {
        font-size: 11px;
    }

    .content-manager-step a {
        color: #b7b3b3;
        font-size: 14px;
        text-decoration: none;
    }

    /* .content-manager-step .continue_btn {
        width: 285px;
        height: 80px;
        line-height: 77px;
        font-size: 24px;
    } */

    .content-manager-step .continue_btn {
        width: 150px;
        height: 60px;
        line-height: 60px;
        font-size: 18px;
    }

    .continue_btn_gray{
        background: linear-gradient(180deg, rgb(205 203 203 / 65%) 0%, rgb(222 215 215) 121.79%);
        animation: shadow-pulse-gray 1.5s infinite;
        color: #333131 !important;
    }
    .continue_btn_gray:hover {
        background: linear-gradient(180deg, rgb(222 215 215) 0%, rgb(205 203 203 / 65%) 121.79%);
        color: #333131 !important;
    }

    @keyframes shadow-pulse-gray {
        0% {
            box-shadow: 0 0 0 0px rgb(169 169 169 / 70%);
        }
        50% {
            box-shadow: 0 0 7px 25px rgb(123 124 123 / 50%);
        }
    }
    .ssl_logo{
        width: 340px;
        height: 152px;
    }
    .continue_btn_red {
        animation: none;
    }

    @media only screen and (max-width: 390px) {
    .ssl_logo {
        width: 300px;
        height: 135px;
    }
}
</style>

<input name="accept_terms_type" type="hidden" value="2">
<input name="first_terms_accept" type="hidden" value="false">
<input name="accept_terms" type="hidden" id="accept_terms" value="denied">
<input name="consent_version" type="hidden" value="2">

<div class="content-manager-step mt-2" style="display: none;">
    <div class="consentSecond">
        <h3 class="{{$titleClasses}}">
            ❤️ Wij respecteren jouw privacy! Accepteer nu om je gratis gepersonaliseerde lezing te ontvangen! 😊
        </h3>
        <div class="row justify-content-center">
            <div class="col-12 text-center mb-0">
                <p class="{{$contentClasses}}">
                    Door de <a href="{{$terms_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none text-decoration-underline fw-bold">Algemene Voorwaarden</a> en het <a href="{{$privacy_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none text-decoration-underline fw-bold">Privacybeleid</a> te accepteren, bevestig ik dat ik mijn gepersonaliseerde leesmateriaal en aanvullende aanbiedingen of updates van de partners van deze site zal ontvangen.
                </p>
            </div>

            <div class="col-12 pt-20 text-center">
                <ul class="list-unstyled list-inline mt-2 ms-0">
                <li class="list-inline-item">
                        <a href="javascript:void(0);" class="isAccept" data-value="denied">
                        Nee dank je
                        </a>
                    </li>
                    <li class="list-inline-item">
                        <a href="javascript:void(0);" class="{{$buttonClasses}} isAccept continue_btn_gray" data-value="accept">
                        ACCEPTEREN
                        </a>
                    </li>
                </ul>
                <span class="error termsError" style="display: none;">Gelieve de Algemene Voorwaarden en het Privacybeleid te accepteren om uw gepersonaliseerde leesmateriaal te ontvangen.</span>
                
                <div class="mt-1">
                    <img src="/astro_assets/common/images/ssl-logo-black.png" class="ssl_logo" alt="ssl-logo">
                </div>
            </div>
        </div>
    </div>
</div>