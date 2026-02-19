<style>
    .content-manager-step p {
        color: #fff;
        font-size: 14px;
        line-height: 20px;
        margin-bottom: 10px;
    }
    .content-manager-step a {
        color: #fff;
        font-size: 14px;
        text-decoration: none;
    }
    .content-manager-step-div {
        background: url(/astro_assets/common/images/horoscope-faded.png);
        border: 2px solid #534cb1;
        border-radius: 20px;
        padding: 60px 60px;
        background-size: cover;
        background-position: center;
    }

    .content-manager-step-bg {
        box-shadow: 0 0 3em 5px #ffffff30;
        border-radius: 24px;
        background-color: #4f00ce6b;
        border: 1px solid #4b34a5;
        padding: 34px 24px;
    }

    .content-manager-small-text,
    .content-manager-small-text a {
        color: #fff;
        font-size: 16px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        text-align: center;
    }

    .continue_btn_green{
        background: linear-gradient(180deg,rgb(76 175 80) 0%, rgb(38 134 42) 121.79%);
        animation: none;
        color: #ffffff !important;
    }
    .continue_btn_green:hover {
        background: linear-gradient(180deg,rgb(38 134 42) 0%, rgb(76 175 80) 121.79%);        
        color: #ffffff !important;
    }

    @keyframes shadow-pulse-gray {
        0% {
            box-shadow: 0 0 0 0px rgb(169 169 169 / 70%);
        }
        50% {
            box-shadow: 0 0 7px 25px rgb(123 124 123 / 50%);
        }
    }

    .hed_font{
        font-size: 42px;
    }

    /* Style for the checkbox */
    .content-manager-step input[type=checkbox] {
        display: inline-block;
        vertical-align: middle;
        width: 20px;
        height: 20px;
        border: 2px solid #ccc;
        border-radius: 4px;
        position: relative;
        cursor: pointer;
        transition: all 0.3s ease;
        background-color: transparent;
    }
    .content-manager-step input[type=checkbox]:checked {
        background-color: #4CAF50;
        border-color: #4CAF50;
        box-shadow: 0 0 5px rgba(0, 255, 0, 0.5);
    }
    .content-manager-step label {
        display: inline;
        vertical-align: middle;
        padding-left: 8px;
        font-size: 14px;
        cursor: pointer;
    }

    @media screen and (max-width: 1390px) {
        .ssl_logo {
            max-width: 35% !important;
        }
    }

    @media screen and (max-width: 768px) {
        .content-manager-step-div {
            padding: 23px 34px;
        }

        .ssl_logo {
            max-width: 100% !important;
        }
        .content-manager-step .continue_btn {
            width: 230px;
        }

        .hed_font {
            font-size: 24px;
        }
        .content-manager-step p{
            font-size: 12px;
        }
        .content-manager-step a{
            font-size: 12px;
        }
    }
</style>

<input name="accept_terms_type" type="hidden" value="2">
<input name="first_terms_accept" type="hidden" value="false">
<input name="accept_terms" type="hidden" id="accept_terms" value="denied">
<input name="consent_version" type="hidden" value="2">

<div class="content-manager-step mt-2" style="display: none;">
    <h3 class="step_title text-center pb-2 {{$textDanger}}">{{ $texts->title_1 }}</h3>
    <div class="content-manager-step-div">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-8 content-manager-step-bg">
                <div class="consentSecond">
                    <h3 class="{{$titleClasses}} step_title hed_font">
                        Wir schätzen <br> Ihre Privatsphäre 📧🔒
                    </h3>
                    <div class="row justify-content-center">
                        <div class="col-12 text-center mb-0">
                            <p class="{{$contentClasses}}">
                                Wir schätzen Ihr Vertrauen und sind verpflichtet, Ihre Privatsphäre zu schützen. Durch die Zustimmung zu der <a href="{{$terms_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none text-decoration-underline fw-bold">Allgemeine Geschäftsbedingungen </a> und <a href="{{$privacy_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none text-decoration-underline fw-bold">Datenschutzrichtlinie </a> Ich bestätige, dass ich meine personalisierte Lesung sowie zusätzliche Angebote oder Updates von den Partnern dieser Website erhalte, die alle darauf ausgerichtet sind, mir zu helfen, meinen Lebensweg mit Klarheit zu gestalten.
                            </p>
                            <p class="{{$contentClasses}}">
                            Sie haben stets die Kontrolle, und wenn Sie Ihre Meinung ändern, können Sie sich mit nur einem Klick abmelden. Kein Aufwand – nur Erkenntnisse, die mit Ihrem Schicksal im Einklang stehen!
                            </p>
                            <p class="{{$contentClasses}}">
                                ✨ Erhalten Sie noch heute Ihr kostenloses Horoskop!
                            </p>
                            <p class="{{$contentClasses}}">
                                🔒 Ihre Daten werden stets mit Sorgfalt behandelt.
                            </p>

                            <div class="">
                                <input class="form-check-input" type="checkbox" id="acceptCheckbox" name="terms_accept">
                                <label class="form-check-label text-white" for="acceptCheckbox">
                                    Ich stimme den <a href="{{$terms_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none text-decoration-underline fw-bold">Geschäftsbedingungen</a> und der <a href="{{$privacy_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none text-decoration-underline fw-bold">Datenschutzrichtlinie</a> zu.
                                </label>
                            </div>

                            <span class="error termsError" style="display: none;">Bitte akzeptieren Sie die Allgemeinen Geschäftsbedingungen und die Datenschutzerklärung, um Ihre Lesung zu erhalten.</span>
                        </div>

                        <div class="col-12 pt-20 text-center">
                            <ul class="list-unstyled list-inline mt-4 ms-0">              
                                <li class="mt-0 list-inline-item button_before">
                                    <a href="javascript:void(0);" class="{{$buttonClasses}} isAccept continue_btn_green  text-capitalize" data-value="denied">
                                        Weiter
                                    </a>
                                </li>
                            </ul>

                            <div class="mt-1">
                                <img src="/astro_assets/common/images/ssl-logo-white.png" class="ssl_logo img-fluid w-50" alt="ssl-logo">
                            </div>

                            <div class="style_progress__ym3Ja progressBar-below mt-0 pt-0">
                                <div class="style_container__2SlEL">
                                    <p class="style_text__5JYBx style_counter__lpxxh stepCounter">0/10</p>
                                </div>
                                <div class="style_line__9VJjG"><span class="style_feeling__JPd4P"
                                        style="width: 90%;"></span></div>

                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>  
</div>