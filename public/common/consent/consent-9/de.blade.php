<style>
    .content-manager-step p {
        color: #b7b3b3;
        font-size: 14px;
        line-height: 20px;
        margin-bottom: 10px;
    }
    .content-manager-step .termsLine {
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
<input name="accept_terms" type="hidden" id="accept_terms" value="">
<input name="consent_version" type="hidden" value="2">

<div class="content-manager-step mt-2" style="display: none;">
    <div class="consentFirst">
        <h3 class="{{$titleClasses}}">
            LETZTER SCHRITT, UM MEINE LESUNG ZU BEGINNEN!
        </h3>
        <div class="row justify-content-center">
            <div class="col-12 text-center mb-0">
                <p class="{{$contentClasses}}">
                    Durch die Zustimmung zu den <a href="{{$terms_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none text-decoration-underline fw-bold"> Allgemeinen Geschäftsbedingungen</a> und der <a href="{{$privacy_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none text-decoration-underline fw-bold">Datenschutzrichtlinie</a> bestätige ich, dass ich meine personalisierte Lesung sowie zusätzliche Angebote oder Updates von den Partnern dieser Website erhalten werde.
                </p>
            </div>
            
            <div class="col-12 pt-20 text-center">
                <ul class="list-unstyled list-inline mt-2 ms-0">
                    <li class="list-inline-item">
                        <a href="javascript:void(0);" class="{{$buttonClasses}} isAccept" data-value="accept">
                            AKZEPTIEREN
                        </a>
                    </li>
                    <li class="mt-3">
                        <a href="javascript:void(0);" class="isAccept" data-value="denied">
                            Nicht Akzeptieren
                        </a>
                    </li>
                    <span class="error termsError" style="display: none;">Bitte akzeptieren Sie die Allgemeinen Geschäftsbedingungen und die Datenschutzerklärung, um Ihre Lesung zu erhalten.</span>
                </ul>
            </div>
        </div>
    </div>

    <div class="consentSecond d-none">
        <h3 class="{{$titleClasses}}">
            Bestätigen, um Ihre personalisierte Lesung freizuschalten
        </h3>
        <div class="row justify-content-center">
            <div class="col-12 text-center mb-0">
                <p class="{{$contentClasses}}">
                    Durch die Zustimmung zu den <a href="{{$terms_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none text-decoration-underline fw-bold"> Allgemeinen Geschäftsbedingungen</a> und der <a href="{{$privacy_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none text-decoration-underline fw-bold">Datenschutzrichtlinie</a> bestätige ich, dass ich meine personalisierte Lesung sowie zusätzliche Angebote oder Updates von den Partnern dieser Website erhalten werde.
                </p>
            </div>
            
            <div class="col-12 pt-20 text-center">
                <ul class="list-unstyled list-inline mt-2 ms-0">
                    <li class="list-inline-item">
                        <a href="javascript:void(0);" class="{{$buttonClasses}} isAccept" data-value="accept">
                        AKZEPTIEREN
                        </a>
                    </li>
                    <li class="mt-3">
                        <a href="javascript:void(0);" class="isAccept" data-value="denied">
                        Nicht Akzeptieren
                        </a>
                    </li>
                    <span class="error termsError" style="display: none;">Bitte akzeptieren Sie die Allgemeinen Geschäftsbedingungen und die Datenschutzerklärung, um Ihre Lesung zu erhalten.</span>
                </ul>
            </div>
        </div>
    </div>
</div>