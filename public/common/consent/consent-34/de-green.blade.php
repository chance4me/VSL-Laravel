<style>
    .modal-backdrop.show {
        background: rgb(0 0 0 / 10%);
        backdrop-filter: blur(4px);
        opacity: .97;
    }
    .content-manager-step p {
        color: #000;
        font-size: 15px;
        line-height: 20px;
        margin-bottom: 15px;
        text-align: center;
    }
    .content-manager-step a {
        color: #000;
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
        border: 2px solid rgba(86, 85, 82, 0.5);
        background: rgba(246, 243, 239, 1) ;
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
            width: 260px;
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
                    <span class="customerName">[Name]</span>, deine personalisierte Lektüre ist fast fertig! 🔮 ✨ Möchtest du deine kostenlose Lektüre und exklusive Anleitung von unseren Astrologie-Partnern erhalten?
                </h3>
                <div class="col-12 pt-20 text-center">
                    <ul class="list-unstyled list-inline mt-2 ms-0">
                        <li class="list-inline-item">
                            <a href="javascript:void(0);" class="{{$buttonClasses}} isAccept" data-value="accept">
                                Ja, ich möchte meine kostenlose Lektüre
                            </a>
                        </li>
                        <li class="list-inline-item">
                            <a href="javascript:void(0);" class="{{$buttonClasses}} isAccept" data-value="denied">
                                Nein, ich möchte meine kostenlose Lektüre nicht
                            </a>
                        </li>
                    </ul>
                </div>
                <p>
                    Wenn du „Ja“ auswählst, stimmst du zu, E-Mails von unseren Astrologie-Partnern zu erhalten. Du kannst dich jederzeit abmelden. Sieh dir unsere <a href="javascript:void(0)" class="text-decoration-none fw-bold privacy-modal-open">Datenschutzerklärung</a> an.
                </p>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    var isConsentModal = true;
</script>