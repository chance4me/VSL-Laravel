<style>
    .content-manager-step p {
        color: #b7b3b3;
        font-size: 14px;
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
<input name="accept_terms" type="hidden" id="accept_terms" value="">

<div class="content-manager-step" style="display: none;">
    <h3 class="{{$titleClasses}}">
        LAATSTE STAP OM MET LEZEN TE BEGINNEN!
    </h3>
    <div class="row justify-content-center">
        <div class="col-12 text-center mb-2">
            @if($newConsentLessTC??false)
            <p class="{{$contentClasses}}">
                Ik accepteer de Algemene Voorwaarden...
            </p>
            @else
            <p class="{{$contentClasses}}">
                Ik accepteer de <a href="{{$terms_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none fw-bold">Algemene Voorwaarden</a> en het <a href="{{$privacy_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none fw-bold">Privacybeleid</a> van de site.
                <br>
                Ik ga akkoord om nieuwsbrieven en aanbiedingen van deze site per e-mail te ontvangen.
            </p>
            <p class="{{$contentClasses}} mt-3">
                Ik ga akkoord om e-mailaanbiedingen van de partners van deze site te ontvangen.
            </p>
            @endif
        </div>
        
        <div class="col-12 pt-20 text-center">
            <ul class="list-unstyled list-inline mt-4 ms-0">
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
                <span class="error termsError" style="display: none;">Accepteer de voorwaarden om door te gaan.</span>
            </ul>
        </div>
    </div>
</div>