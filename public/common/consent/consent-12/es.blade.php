<style>
    .content-manager-step p {
        color: #ffecec;
        font-size: 14px;
    }
    .content-manager-step p:nth-child(2) {
        font-size: 11px;
    }
    .content-manager-step a {
        color: #ffecec;
        font-size: 14px;
        text-decoration: none;
    }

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

<div class="content-manager-step mt-5" style="display: none;">
    <div class="consentSecond">
        <h3 class="{{$titleClasses}}">
            ❤️ Respetamos tu privacidad! Acepta ahora para recibir tu lectura personalizada gratuita! 😊
        </h3>
        <div class="row justify-content-center">
            <div class="col-12 text-center mb-3">
                <p class="{{$contentClasses}}">
                    Al aceptar los <a href="{{$terms_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none text-decoration-underline fw-bold">Términos y Condiciones</a> y la <a href="{{$privacy_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none text-decoration-underline fw-bold">Política de Privacidad</a>, confirmo que recibiré mi lectura personalizada y ofertas o actualizaciones adicionales de los socios de este sitio web. 
                </p>
            </div>
            
            <div class="col-12 pt-20 text-center">
                <ul class="list-unstyled list-inline mt-4 ms-0">
                    <li class="list-inline-item">
                        <a href="javascript:void(0);" class="isAccept" data-value="denied">
                        No gracias
                        </a>
                    </li>
                    <li class="list-inline-item">
                        <a href="javascript:void(0);" class="{{$buttonClasses}} isAccept continue_btn_gray" data-value="accept">
                        ACEPTAR
                        </a>
                    </li>
                </ul>
                <span class="error termsError" style="display: none;">Por favor, acepte los Términos y Condiciones y la Política de Privacidad para recibir su lectura.</span>
                <div class="mt-1">
                    <img src="/astro_assets/common/images/ssl-logo-white.png" class="ssl_logo" alt="ssl-logo">
                </div>
            </div>
        </div>
    </div>
</div>

