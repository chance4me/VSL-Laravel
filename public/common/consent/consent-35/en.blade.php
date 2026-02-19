<style>
    .modal-backdrop.show {
        background: rgb(0 0 0 / 10%);
        backdrop-filter: blur(4px);
        opacity: .97;
    }
    .consent-modals p {
        color: #fff;
        font-size: 15px;
        line-height: 20px;
        margin-bottom: 15px;
        text-align: center;
    }
    .consent-modals a {
        color: #fff;
        font-size: 14px;
        text-decoration: none;
    }

    .consent-modals .continue_btn {
        width: 350px;
        height: 60px;
        line-height: 60px;
        font-size: 16px;
        animation: none;
        padding-left: 10px;
        padding-right: 10px;
        margin-bottom: 20px;
    }

    .consent-modals .small-text a {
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

    .consent-modals .modal-title {
        background-color: transparent !important;
    }

    .consent-modals .modal-content {
        border: 2px solid #4556A6;
        background: rgba(26, 19, 71);
        border-radius: 20px;
        text-align: center;
    }
    .consent-modals .continue_btn {
        width: 350px;
    }
    .consent-modals .step_title {
        font-size: 22px;
    }

    /* second modal */
    .no_btn{
        background: linear-gradient(180deg,rgb(76 175 80) 0%, rgb(38 134 42) 121.79%);
    }
    .no_btn:hover{
        background: linear-gradient(180deg,rgb(76 175 80) 0%, rgb(38 134 42) 121.79%);
    }
    .modal-footer{
        border: none;
    }
  .secondModal .modal-body img.cancel_logo {
      max-width: 100px;
      margin-bottom: 20px;
  }

    @media screen and (max-width: 768px) {
        .consent-modals .continue_btn {
            width: 260px;
            font-size: 13px
        }
        .consent-modals p {
            font-size: 14px;
            line-height: 21px;
        }
    }
</style>

<input name="accept_terms_type" type="hidden" value="2">
<input name="first_terms_accept" type="hidden" value="false">
<input name="accept_terms" type="hidden" id="accept_terms" value="denied">
<input name="consent_version" type="hidden" value="2">

<div class="modal fade consent-modals content-manager-step" id="consentModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-md">
        <div class="modal-content">
            <div class="modal-body">
                <h3 class="{{$titleClasses}} step_title">
                    <span class="customerName">[Name]</span>, your personalized reading is almost ready! 🔮 ✨ Would you like to receive your free reading and exclusive guidance from our astrology partners?
                </h3>
                <div class="col-12 pt-20 text-center">
                    <ul class="list-unstyled list-inline mt-2 ms-0">
                        <li class="list-inline-item">
                            <a href="javascript:void(0);" class="{{$buttonClasses}} isAccept" data-value="accept">
                                Yes, I want my free reading
                            </a>
                        </li>
                        <li class="list-inline-item">
                            <a href="javascript:void(0);" class="{{$buttonClasses}} isnotAccept no_btn" data-value="denied">
                                No, I don’t want my free reading
                            </a>
                        </li>
                    </ul>
                </div>
                <p>
                    By selecting “Yes,” you agree to receive emails from our astrology partners. You can unsubscribe anytime. View our <a href="javascript:void(0)" class="text-decoration-none fw-bold privacy-consent">Privacy Policy</a>.
                </p>

            </div>
        </div>
    </div>
</div>

<div class="modal fade consent-modals secondModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-md">
        <div class="modal-content">
            <div class="modal-body">
                <img src="/astro_assets/common/images/cancel.png" class="cancel_logo img-fluid w-50" alt="cancel-logo">
                <h3 class="{{$titleClasses}} step_title">Are you sure?</h3>
                <p>Do you really want to delete these records? This process cannot be undone.</p>
                <div class="col-12 pt-20 text-center">
                    <ul class="list-unstyled list-inline mt-2 ms-0">
                        <li class="list-inline-item">
                            <a href="javascript:void(0);" class="{{$buttonClasses}} isAccept" data-value="accept">
                                Yes, I want my free reading
                            </a>
                        </li>
                        <li class="list-inline-item">
                            <a href="javascript:void(0);" class="{{$buttonClasses}} isAccept" data-value="denied">
                                No, I don’t want my free reading
                            </a>
                        </li>
                    </ul>
                </div>
                <p>
                    By selecting “Yes,” you agree to receive emails from our astrology partners. You can unsubscribe anytime. View our <a href="javascript:void(0)" class="text-decoration-none fw-bold privacy-consent">Privacy Policy</a>.
                </p>

            </div>
        </div>
    </div>
</div>

@include('landers.landingpages.terms-modal.abstract-astro.en.privacy-policy')

<script type="text/javascript">
    var isConsentModal = true;

    $('.privacy-consent').on('click', function () {
        $('#privacy-consent-modal').modal('show');
    });

    $(document).on('click', '.isnotAccept[data-value="denied"]', function () {
        $('#consentModal').modal('hide');
        $('.secondModal').modal('show');
    });

    $(document).on('click', '.secondModal .isAccept', function () {
        $('.secondModal').modal('hide');
    });
</script>
