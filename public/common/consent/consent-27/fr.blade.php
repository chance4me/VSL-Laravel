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
    #consent-confirmation .modal-title {
        background-color: transparent !important;
    }

    #consent-confirmation .modal-content {
        border: 2px solid #00fcff;
        background: #020a10;
        border-radius: 20px;
        text-align: center;
    }
    #consent-confirmation .continue_btn {
        width: 350px;
    }
    #consent-confirmation .step_title {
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

<div class="content-manager-step mt-2" style="display: none;">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="consentSecond">
                <h3 class="{{$titleClasses}} step_title">
                    <span class="customerName">[Name]</span>, votre lecture personnalisée est presque prête! 🔮 ✨
                </h3>
                
                <p>
                    En fonction de vos réponses, nous vous connectons avec le meilleur expert en astrologie pour vous révéler vos secrets cosmiques.
                </p>
                <p>
                    Souhaitez-vous recevoir votre lecture gratuite et des conseils exclusifs de nos partenaires astrologiques ?
                </p>

                <div class="col-12 pt-20 text-center">
                    <ul class="list-unstyled list-inline mt-2 ms-0">
                        <li class="list-inline-item">
                            <a href="javascript:void(0);" class="{{$buttonClasses}} isAccept" data-value="accept">
                                Oui, je veux ma lecture gratuite !
                            </a>
                        </li>
                        <li class="list-inline-item">
                            <a href="javascript:void(0);" class="{{$buttonClasses}} isAccept" data-value="confirmation">
                                Non, je ne veux pas ma lecture gratuite.
                            </a>
                        </li>
                    </ul>
                </div>

                <p>
                    En sélectionnant une option, vous acceptez notre <a href="javascript:void(0)" class="text-decoration-none fw-bold privacy-consent">Politique de confidentialité</a>. Vous pouvez vous désinscrire à tout moment.
                </p>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="consent-confirmation" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-md">
        <div class="modal-content">
            <div class="modal-body">
                <h3 class="{{$titleClasses}} step_title">
                    Attendez! Êtes-vous sûr de ne pas vouloir votre lecture astrologique personnalisée gratuite?
                </h3>
                <div class="col-12 pt-20 text-center">
                    <ul class="list-unstyled list-inline mt-2 ms-0">
                        <li class="list-inline-item">
                            <a href="javascript:void(0);" class="{{$buttonClasses}} isAccept" data-value="accept">
                                Oui, je veux ma lecture gratuite!
                            </a>
                        </li>
                        <li class="list-inline-item">
                            <a href="javascript:void(0);" class="{{$buttonClasses}} isAccept" data-value="denied">
                                Non, j'en suis sûr.
                            </a>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </div>
</div>

@include('landers.landingpages.terms-modal.astrology-lotus.fr.privacy-policy')

<script type="text/javascript">
    $('.privacy-consent').on('click',function(){
        $('#privacy-consent-modal').modal('show');
    });
</script>