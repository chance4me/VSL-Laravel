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
        DERNIÈRE ÉTAPE POUR COMMENCER MA LECTURE !
    </h3>
    <div class="row justify-content-center">
        <div class="col-12 text-center mb-2">
            @if($newConsentLessTC??false)
            <p class="{{$contentClasses}}">
                J'accepte les Termes et Conditions...
            </p>
            @else
            <p class="{{$contentClasses}}">
                J'accepte les <a href="{{$terms_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none fw-bold">Termes et Conditions</a> et la <a href="{{$privacy_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none fw-bold">Politique de Confidentialité</a> du site.
                <br>
                Je consens à recevoir des newsletters et des offres de ce site par e-mail.
            </p>
            <p class="{{$contentClasses}} mt-3">
                Je consens à recevoir des offres par e-mail des partenaires de ce site.
            </p>
            @endif
        </div>
        
        <div class="col-12 pt-20 text-center">
            <ul class="list-unstyled list-inline mt-4 ms-0">
                <li class="list-inline-item">
                    <a href="javascript:void(0);" class="{{$buttonClasses}} isAccept" data-value="accept">
                        ACCEPTER
                    </a>
                </li>
                <li class="mt-3">
                    <a href="javascript:void(0);" class="isAccept" data-value="denied">
                        Ne pas accepter
                    </a>
                </li>
                <span class="error termsError" style="display: none;">Veuillez accepter les Termes et Conditions et la Politique de Confidentialité pour continuer.</span>
            </ul>
        </div>
    </div>
</div>