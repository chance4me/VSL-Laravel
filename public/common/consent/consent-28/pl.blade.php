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
        border: 2px solid rgba(190, 46, 158, 1);
        background: #f8e5ee;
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
                    <span class="customerName">[Imię]</span>, Twoje spersonalizowane czytanie jest prawie gotowe! 🔮 ✨ Czy chcesz otrzymać swoje darmowe czytanie i ekskluzywne wskazówki od naszych partnerów astrologicznych?
                </h3>
                <div class="col-12 pt-20 text-center">
                    <ul class="list-unstyled list-inline mt-2 ms-0">
                        <li class="list-inline-item">
                            <a href="javascript:void(0);" class="{{$buttonClasses}} isAccept" data-value="accept">
                                Tak, chcę moje darmowe czytanie
                            </a>
                        </li>
                        <li class="list-inline-item">
                            <a href="javascript:void(0);" class="{{$buttonClasses}} isAccept" data-value="denied">
                                Nie, nie chcę mojego darmowego czytania
                            </a>
                        </li>
                    </ul>
                </div>
                <p>
                    Wybierając „Tak”, zgadzasz się na otrzymywanie e-maili od naszych partnerów astrologicznych. Możesz zrezygnować w każdej chwili. Zobacz naszą <a href="javascript:void(0)" class="text-decoration-none fw-bold privacy-consent">Politykę Prywatności</a>.
                </p>

            </div>
        </div>
    </div>
</div>

@include('landers.terms.astroSanktuarium.pl.privacy')

<script type="text/javascript">
    var isConsentModal = true;
    $('.privacy-consent').on('click',function(){
        $('#include_privacy_policy').modal('show');
    });
</script>