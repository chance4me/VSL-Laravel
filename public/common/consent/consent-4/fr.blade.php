<style>
    .content-manager-step p {
        color: #b7b3b3;
        font-size: 14px;
    }
    .content-manager-step p:nth-child(2) {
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
<input name="second_terms_accept" type="hidden" value="false">
<input name="accept_terms" type="hidden" id="accept_terms" value="">

<div class="content-manager-step mt-5" style="display: none;">
    <div class="consentFirst">
        <h3 class="{{$titleClasses}}">
            DERNIÈRE ÉTAPE POUR COMMENCER MA LECTURE !
        </h3>
        <div class="row justify-content-center">
            <div class="col-12 text-center mb-3">
                <p class="{{$contentClasses}}">
                    En acceptant les <a href="{{$terms_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none fw-bold">conditions générales</a> et <a href="{{$terms_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none fw-bold">Politique de confidentialité</a>, je confirme que je recevrai ma lecture personnalisée et des offres ou mises à jour supplémentaires des partenaires de ce site.
                </p>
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
                            Ne Pas Accepter
                        </a>
                    </li>
                    <span class="error termsError" style="display: none;">Veuillez accepter les Termes et Conditions ainsi que la Politique de Confidentialité pour recevoir votre lecture.</span>
                </ul>
            </div>
        </div>
    </div>

    <div class="consentSecond d-none">
        <h3 class="{{$titleClasses}}">
            Confirmez pour Débloquer Votre Lecture Personnalisée
        </h3>
        <div class="row justify-content-center">
            <div class="col-12 text-center mb-3">
                <p class="{{$contentClasses}}">
                    J'accepte de recevoir des newsletters et des offres de ce site par e-mail.
                    <br><br>
                    J'accepte que mes données puissent être partagées avec des partenaires de confiance de ce site web dans le but de fournir des offres et des services pertinents.
                </p>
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
                            Ne Pas Accepter
                        </a>
                    </li>
                    <span class="error termsError" style="display: none;">Veuillez accepter les Termes et Conditions ainsi que la Politique de Confidentialité pour recevoir votre lecture.</span>
                </ul>
            </div>
        </div>
    </div>
</div>

