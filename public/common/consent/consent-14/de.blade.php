<style>
    .content-manager-small-text,
    .content-manager-small-text a {
        color: #b7b7ba;
        font-size: 16px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        text-align: center;
    }

    .accept_btn {
        width: 250px;
        padding: 10px 40px;
        border-radius: 4px;
        border: 1px solid transparent;
        font-weight: bolder;
        font-size: 16px;
        font-family: "Philosopher", sans-serif;
        position: relative;
        background: linear-gradient(180deg, rgb(205 203 203 / 65%) 0%, rgb(222 215 215) 121.79%);
        color: #333131 !important;
    }

    .accept_btn:hover {
        background: linear-gradient(180deg, rgb(222 215 215) 0%, rgb(205 203 203 / 65%) 121.79%);
        color: #333131 !important;
    }

    .gray-button {
        color: #fff;
    }

    .gray-button:hover {
        color: #fff;
    }

    .ssl_logo {
        max-width: 40% !important;
        margin-bottom: 20px;
    }

    .Seraphine_img {
        max-width: 20%;
        margin-bottom: 15px;
    }

    @media screen and (max-width: 768px) {
        .Seraphine_img {
            max-width: 50%;
        }

        .ssl_logo {
            max-width: 85% !important;
            margin-bottom: 10px;
        }

        .acc_rej_btn_div {
            position: fixed;
            bottom: 0;
            width: 100%;
            background: transparent;
            left: 0;
            z-index: 1;
            margin: 0px;
            padding: 0px;
        }

        .acc_rej_btn_div li {
            width: 50%;
            margin: 0px !important;
        }

        .gray-button,
        .accept_btn {
            padding: 10px 10px;
            margin: 0px;
            width: 100%;
            border-radius: 0px;
        }
    }
</style>

<input name="accept_terms_type" type="hidden" value="2">
<input name="first_terms_accept" type="hidden" value="false">
<input name="accept_terms" type="hidden" id="accept_terms" value="denied">
<input name="consent_version" type="hidden" value="2">

<div class="content-manager-step mt-2" style="display: none;">
    <div class="row justify-content-center">
        <div class="col-12  content-manager-step-bg">
            <div class="consentSecond">

                <div class="text-center">
                    <img src="/landers/sets/brandface/Seraphine.png" class="Seraphine_img img-fluid" alt="Seraphine">
                </div>

                <h3 class="{{$titleClasses}} step_title">
                    ❤️ Wir respektieren deine Privatsphäre! Akzeptiere jetzt, um deine kostenlose personalisierte Lesung zu erhalten! 😊
                </h3>
                <div class="row justify-content-center">

                    <div class="col-12 text-center mb-0">
                        <p class="{{$contentClasses}} content-manager-small-text">
                        Durch die Zustimmung zu den <a href="{{$terms_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none text-decoration-underline fw-bold">Allgemeinen Geschäftsbedingungen </a> und der <a href="{{$privacy_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none text-decoration-underline fw-bold">Datenschutzrichtlinie</a> bestätige ich, dass ich meine personalisierte Lesung sowie zusätzliche Angebote oder Updates von den Partnern dieser Website erhalten werde.
                        </p>
                    </div>
                    <div class="mt-1 text-center">
                        <img src="/astro_assets/common/images/ssl-logo-white.png" class="ssl_logo img-fluid " alt="ssl-logo-white">
                    </div>
                    <span class="error termsError text-center mb-4" style="display: none;">Bitte akzeptieren Sie die Allgemeinen Geschäftsbedingungen und die Datenschutzerklärung, um Ihre Lesung zu erhalten.</span>

                    <div class="text-md-end">
                        <ul class="d-flex d-md-block acc_rej_btn_div">
                            <li class=" list-inline-item">
                                <a href="javascript:void(0);" class="isAccept gray-button text-decoration-none text-center d-inline-block" data-value="denied">
                                    Nein danke
                                </a>
                            </li>
                            <li class="list-inline-item button_before">
                                <a href="javascript:void(0);" class="accept_btn hvr-pulse font-18 text-decoration-none text-center d-inline-block isAccept" data-value="accept">
                                    AKZEPTIEREN
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>