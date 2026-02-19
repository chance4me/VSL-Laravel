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

    .thumb{
        fill: #000;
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
                                <svg width="35" height="25" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" id="Layer_1" x="0px" y="0px" viewBox="0 0 317.3 278.4" style="enable-background:new 0 0 317.3 278.4;" xml:space="preserve">
                                    <g>
                                        <path class="thumb" d="M202.7,111.6c9.1,0,17.8,0,26.5,0c17.5,0,34.9,0,52.4,0c10.4,0,18.7,4,23.9,13.2c5.1,9.2,4.4,18.4-1.6,27.1   c-1.2,1.7-0.5,2.1,0.7,3.1c15.8,12.4,13.6,34.3-4.4,43.6c-1.5,0.8-1.9,1.1-1.1,2.9c6.9,14.5,2.5,27.7-11.9,35.5   c-1.6,0.9-1.6,1.4-0.8,2.7c9.6,17.4-3.3,38.4-24.5,38.1c-37.2-0.6-74.3-0.2-111.5-0.1c-15.8,0.1-30.6-3.3-44.1-11.7   c-5.7-3.6-11.9-6.2-18.7-7c-2-0.2-3.2-0.1-4.1,2.3c-4,10.3-13,16.3-24,16.4c-10.3,0.1-20.7,0.1-31.1,0c-14.9-0.1-26-11.1-26-26   c-0.1-42.3-0.1-84.6,0-126.8c0-14.9,11.2-25.8,26.2-25.9c10.3-0.1,20.7-0.2,31,0c11.3,0.2,19.4,5.7,23.8,16.1   c0.9,2.2,2,2.7,4.1,2.3c5.9-1,11.8-2.2,17.1-5.1c19.1-10.2,36.3-22.8,48.5-41.1c6.8-10.1,9.4-21.2,6.4-33.4   c-1.6-6.2-2.2-12.5-0.4-18.9c4-14.2,21.4-22.3,35.7-16.3c13.3,5.6,20.2,16.5,23.7,29.9c4,14.9,2,29.7-1.9,44.3   c-2.9,10.9-7.1,21.2-12.1,31.3C203.8,109.1,203.3,110.2,202.7,111.6z M203.9,264.9c19.7,0,39.4,0,59.1,0c8,0,13.7-5.3,13.7-12.7   c0-7.4-5.5-12.7-13.5-12.8c-5.4,0-10.7,0-16.1,0c-5.7,0-8.6-2.2-8.6-6.5c0-4.2,2.8-6.2,8.4-6.3c9.6,0,19.2,0,28.8,0   c8.2-0.1,13.9-5.5,13.8-13c-0.1-7.4-5.6-12.5-13.8-12.5c-9.5-0.1-19,0-28.4,0c-1.4,0-2.8,0-4.1-0.4c-3.2-0.9-4.8-3.1-4.6-6.4   c0.2-3.3,2-5.3,5.2-5.9c1.2-0.2,2.5-0.2,3.7-0.2c13.3,0,26.7,0,40,0c2.2,0,4.5-0.1,6.6-0.9c5.7-2.3,9-8,7.9-14.1   c-1-6.1-6.3-10.4-13.1-10.5c-12.3-0.1-24.7,0-37,0c-2.4,0-4.7,0.1-7.1-0.1c-3.8-0.2-6.2-2.6-6.3-6c-0.1-3.4,2.2-6.1,5.8-6.6   c1.1-0.2,2.2-0.1,3.4-0.1c11.8,0,23.7,0.1,35.5-0.1c8.9-0.1,14.7-8.3,12.1-16.6c-1.7-5.6-6.7-8.9-13.6-8.9   c-29.4,0-58.9-0.2-88.3,0.1c-7.2,0.1-9.9-5.7-6.5-11.5c9.7-16.2,16.9-33.5,19.8-52.3c1.8-11.7,1.3-23.2-4.2-33.9   c-2.8-5.3-6.6-9.7-12.2-12.1c-10.5-4.4-20.7,3.1-19.3,14.4c0.3,2.1,0.6,4.2,1,6.3c1.1,5.8,1.9,11.5,1.2,17.4   c-1.4,11.7-6.3,21.9-13.5,31.1c-11.6,15-26.5,26.2-42.5,36.1c-8.7,5.4-18.2,8.7-28.3,10c-3.1,0.4-3.7,1.3-3.7,4.3   c0.1,35.9,0.1,71.8,0.1,107.7c0,0.6,0.1,1.3,0,1.9c-0.2,1.5,0.4,2.2,2,2.3c10,0.6,18.8,4.6,27.1,9.7c10.5,6.4,22,9,34.2,9   C167,264.9,185.5,264.9,203.9,264.9z M72.5,188.3c0-20.8,0-41.7,0-62.5c0-9-5.1-14.2-14.1-14.2c-9.7,0-19.5,0-29.2,0   c-9,0-14.2,5.2-14.2,14.1c0,41.7,0,83.3,0,125c0,9,5.2,14.2,14.1,14.2c9.6,0,19.2,0,28.8,0c9.5,0,14.6-5,14.6-14.5   C72.5,229.7,72.5,209,72.5,188.3z"/>
                                    </g>
                                </svg>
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