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
        width: 420px;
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
        border: 2px solid #9FB789;
        background: rgba(246, 243, 239, 1);
        border-radius: 20px;
        text-align: center;
    }
    #consent-confirmation .continue_btn {
        width: 450px;
    }
    #consent-confirmation .step_title {
        font-size: 22px;
    }

    @media screen and (max-width: 768px) {
        .content-manager-step .continue_btn {
            width: 330px;
            font-size: 11px;
        }
        .content-manager-step p {
            font-size: 14px;
            line-height: 21px;
        }
        #consent-confirmation .continue_btn {
            width: 350px;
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
                    <span class="customerName">[Name]</span>, deine persönliche Lesung ist fast fertig! 🔮 ✨
                </h3>
                
                <p>
                    Basierend auf deinen Antworten verbinden wir dich mit dem besten Astrologie-Experten, um dir deine kosmischen Einsichten zu enthüllen.
                </p>
                <p>
                    Möchtest du deine kostenlose Lesung und exklusive Beratung von unseren Astrologie-Partnern erhalten?
                </p>

                <div class="col-12 pt-20 text-center">
                    <ul class="list-unstyled list-inline mt-2 ms-0">
                        <li class="list-inline-item">
                            <a href="javascript:void(0);" class="{{$buttonClasses}} isAccept" data-value="accept">
                                Ja, ich möchte meine kostenlose Lesung!
                            </a>
                        </li>
                        <li class="list-inline-item">
                            <a href="javascript:void(0);" class="{{$buttonClasses}} isAccept" data-value="confirmation">
                                Nein, ich möchte meine kostenlose Lesung nicht.
                            </a>
                        </li>
                    </ul>
                </div>

                <p>
                    Durch die Auswahl einer Option stimmst du unserer <a href="javascript:void(0)" class="text-decoration-none fw-bold privacy-consent">Datenschutzrichtlinie </a> zu. Du kannst dich jederzeit abmelden.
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
                    Warte! Bist du sicher, dass du deine kostenlose personalisierte astrologische Lesung nicht möchtest?
                </h3>
                <div class="col-12 pt-20 text-center">
                    <ul class="list-unstyled list-inline mt-2 ms-0">
                        <li class="list-inline-item">
                            <a href="javascript:void(0);" class="{{$buttonClasses}} isAccept" data-value="accept">
                                Ja, ich möchte meine kostenlose Lesung!
                            </a>
                        </li>
                        <li class="list-inline-item">
                            <a href="javascript:void(0);" class="{{$buttonClasses}} isAccept" data-value="denied">
                                Nein, ich bin sicher.
                            </a>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </div>
</div>

@include('landers.terms.astro-palace.de.privacy-policy')

<script type="text/javascript">
    $('.privacy-consent').on('click',function(){
        $('#include_privacy_policy').modal('show');
    });
</script>