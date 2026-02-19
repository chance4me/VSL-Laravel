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
            LAST STEP TO START MY READING!
        </h3>
        <div class="row justify-content-center">
            <div class="col-12 text-center mb-0">
                <p class="{{$contentClasses}}">
                    I agree to receive my personalized reading from the partners of this website and may also receive offers and updates that could be of interest to me.
                </p>
                <p class="{{$contentClasses}}">
                    I agree to receive newsletters and offers from this site by email
                </p>
                <p class="{{$contentClasses}}">
                    I agree that my data may be shared with trusted partners of this website for the purpose of providing relevant offers and services
                </p>
                <p class="{{$contentClasses}} termsLine">
                    By clicking below, I confirm that I have read the <a href="{{$privacy_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none fw-bold">Privacy Policy</a> and I accept the <a href="{{$terms_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none fw-bold">Terms and Conditions.</a>
                </p>
            </div>
            
            <div class="col-12 pt-20 text-center">
                <ul class="list-unstyled list-inline mt-2 ms-0">
                    <li class="list-inline-item">
                        <a href="javascript:void(0);" class="{{$buttonClasses}} isAccept" data-value="accept">
                            ACCEPT
                        </a>
                    </li>
                    <li class="mt-3">
                        <a href="javascript:void(0);" class="isAccept" data-value="denied">
                            Don't Accept
                        </a>
                    </li>
                    <span class="error termsError" style="display: none;">Please accept the Terms and Conditions and the Privacy Policy to receive your reading.</span>
                </ul>
            </div>
        </div>
    </div>

    <div class="consentSecond d-none">
        <h3 class="{{$titleClasses}}">
            Confirm to Unlock Your Personalized Reading
        </h3>
        <div class="row justify-content-center">
            <div class="col-12 text-center mb-0">
                <p class="{{$contentClasses}}">
                    We need your consent to send your personal reading. Confirm below to receive your personalized reading
                </p>
                <p class="{{$contentClasses}}">
                    I agree to receive my personalized reading from the partners of this website and may also receive offers and updates that could be of interest to me.
                </p>
                <p class="{{$contentClasses}} termsLine">
                    By clicking below, I confirm that I have read the <a href="{{$privacy_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none fw-bold">Privacy Policy</a> and I accept the <a href="{{$terms_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none fw-bold">Terms and Conditions.</a>
                </p>
            </div>
            
            <div class="col-12 pt-20 text-center">
                <ul class="list-unstyled list-inline mt-2 ms-0">
                    <li class="list-inline-item">
                        <a href="javascript:void(0);" class="{{$buttonClasses}} isAccept" data-value="accept">
                            ACCEPT
                        </a>
                    </li>
                    <li class="mt-3">
                        <a href="javascript:void(0);" class="isAccept" data-value="denied">
                            Don't Accept
                        </a>
                    </li>
                    <span class="error termsError" style="display: none;">Please accept the Terms and Conditions and the Privacy Policy to receive your reading.</span>
                </ul>
            </div>
        </div>
    </div>
</div>