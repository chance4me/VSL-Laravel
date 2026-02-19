<style>
    .modal-backdrop.show {
        background: rgb(0 0 0 / 10%);
        backdrop-filter: blur(4px);
        opacity: .97;
    }
    .content-manager-step p {
        color: #fff;
        font-size: 15px;
        line-height: 20px;
        margin-bottom: 15px;
        text-align: center;
    }
    .content-manager-step a {
        color: #fff;
        font-size: 14px;
        text-decoration: none;
    }

    .content-manager-step .continue_btn {
        width: 350px;
        height: 60px;
        line-height: 60px;
        font-size: 16px;
        animation: none;
        padding-left: 10px;
        padding-right: 10px;
        margin-bottom: 20px;
    }

    .content-manager-step .small-text a {
        font-size: 12px;
    }
    .isAccept {
        background: linear-gradient(180deg,rgb(76 175 80) 0%, rgb(38 134 42) 121.79%);
        animation: none;
        color: #ffffff !important;
    }
    .isAccept:hover {
        background: linear-gradient(180deg,rgb(38 134 42) 0%, rgb(76 175 80) 121.79%);        
        color: #ffffff !important;
    }
    #consentModal .modal-title {
        background-color: transparent !important;
    }

    #consentModal .modal-content {
        border: 2px solid #00fcff;
        background: #020a10;
        border-radius: 20px;
        text-align: center;
    }
    #consentModal .continue_btn {
        width: 350px;
    }
    #consentModal .step_title {
        font-size: 22px;
    }

    @media screen and (max-width: 768px) {
        .content-manager-step .continue_btn {
            font-size: 13px
        }
        .content-manager-step p {
            font-size: 14px;
            line-height: 21px;
        }
    }
</style>

<input name="accept_terms_type" type="hidden" value="2">
<input name="first_terms_accept" type="hidden" value="false">
<input name="accept_terms" type="hidden" id="accept_terms" value="denied">
<input name="consent_version" type="hidden" value="2">

<div class="modal fade content-manager-step" id="consentModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-md">
        <div class="modal-content">
            <div class="modal-body">
                <h3 class="{{$titleClasses}} step_title">
                    <span class="customerName">[Name]</span>, votre lecture personnalisée est presque prête! 🔮 ✨ Souhaitez-vous recevoir votre lecture gratuite et des conseils exclusifs de nos partenaires astrologiques?
                </h3>
                <div class="col-12 pt-20 text-center">
                    <ul class="list-unstyled list-inline mt-2 ms-0">
                        <li class="list-inline-item">
                            <a href="javascript:void(0);" class="{{$buttonClasses}} isAccept" data-value="accept">
                                Oui, je veux ma lecture gratuite
                            </a>
                        </li>
                        <li class="list-inline-item">
                            <a href="javascript:void(0);" class="{{$buttonClasses}} isAccept" data-value="denied">
                                Non, je ne veux pas ma lecture gratuite
                            </a>
                        </li>
                    </ul>
                </div>
                <p>
                    En sélectionnant "Oui", vous acceptez de recevoir des e-mails de nos partenaires astrologiques. Vous pouvez vous désinscrire à tout moment. Consultez notre <a href="javascript:void(0)" class="text-decoration-none fw-bold privacy-consent">Politique de Confidentialité</a>.
                </p>

            </div>
        </div>
    </div>
</div>

@include('landers.landingpages.terms-modal.astrology-lotus.fr.privacy-policy')

<script type="text/javascript">
    var isConsentModal = true;
    $('.privacy-consent').on('click',function(){
        $('#privacy-consent-modal').modal('show');
    });
</script>