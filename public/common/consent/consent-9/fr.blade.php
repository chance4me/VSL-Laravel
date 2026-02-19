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
<input name="accept_terms" type="hidden" id="accept_terms" value="">
<input name="consent_version" type="hidden" value="2">

<div class="content-manager-step mt-2" style="display: none;">
    <div class="consentFirst">
        <h3 class="{{$titleClasses}}">
            DERNIÈRE ÉTAPE POUR COMMENCER MA LECTURE !
        </h3>
        <div class="row justify-content-center">
            <div class="col-12 text-center mb-0">
                <p class="{{$contentClasses}}">
                    En acceptant les <a href="{{$terms_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none text-decoration-underline fw-bold">Conditions Générales</a> et la <a href="{{$privacy_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none text-decoration-underline fw-bold">Politique de Confidentialité</a>, je confirme que je recevrai ma lecture personnalisée ainsi que des offres supplémentaires ou des mises à jour de la part des partenaires de ce site web.
                </p>
            </div>
            
            <div class="col-12 pt-20 text-center">
                <ul class="list-unstyled list-inline mt-2 ms-0">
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
                    <span class="error termsError" style="display: none;">Veuillez accepter les Conditions Générales et la Politique de Confidentialité pour recevoir votre lecture.</span>
                </ul>
            </div>
        </div>
    </div>

    <div class="consentSecond d-none">
        <h3 class="{{$titleClasses}}">
        Confirmer pour Débloquer Votre Lecture Personnalisée
        </h3>
        <div class="row justify-content-center">
            <div class="col-12 text-center mb-0">
                <p class="{{$contentClasses}}">
                    En acceptant les <a href="{{$terms_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none text-decoration-underline fw-bold">Conditions Générales</a> et la <a href="{{$privacy_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none text-decoration-underline fw-bold">Politique de Confidentialité</a>, je confirme que je recevrai ma lecture personnalisée ainsi que des offres supplémentaires ou des mises à jour de la part des partenaires de ce site web.
                </p>
            </div>
            
            <div class="col-12 pt-20 text-center">
                <ul class="list-unstyled list-inline mt-2 ms-0">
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
                    <span class="error termsError" style="display: none;">Veuillez accepter les Conditions Générales et la Politique de Confidentialité pour recevoir votre lecture.</span>
                </ul>
            </div>
        </div>
    </div>
</div>