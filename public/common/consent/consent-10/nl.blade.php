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

    .content-manager-step .continue_btn {
        width: 285px;
        height: 80px;
        line-height: 77px;
        font-size: 24px;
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
                        <a href="javascript:void(0);" class="{{$buttonClasses}} isAccept" data-value="accept">
                            ACCEPTEREN  
                        </a>
                    </li>
                    <li class="mt-3">
                        <a href="javascript:void(0);" class="isAccept" data-value="denied">
                            Niet Accepteren
                        </a>
                    </li>
                    <span class="error termsError" style="display: none;">Gelieve de Algemene Voorwaarden en het Privacybeleid te accepteren om uw gepersonaliseerde leesmateriaal te ontvangen.</span>
                </ul>
            </div>
        </div>
    </div>
</div>