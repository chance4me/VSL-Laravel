<style>
    .content-manager-step p {
        color: #b7b3b3;
        font-size: 14px;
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

<div class="content-manager-step" style="display: none;">
    <h3 class="{{$titleClasses}}">
        LETZTER SCHRITT, UM MEINE LESUNG ZU STARTEN!
    </h3>
    <div class="row justify-content-center">
        <div class="col-12 text-center mb-2">
            @if($newConsentLessTC??false)
            <p class="{{$contentClasses}}">
                Ich akzeptiere die Allgemeinen...
            </p>
            @else
            <p class="{{$contentClasses}}">
                Ich akzeptiere die <a href="{{$terms_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none fw-bold">Allgemeinen Geschäftsbedingungen</a> und die <a href="{{$privacy_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none fw-bold">Datenschutzrichtlinie</a> der Seite.
                <br>
                Ich stimme zu, Newsletter und Angebote von dieser Seite per E-Mail zu erhalten.
            </p>
            <p class="{{$contentClasses}} mt-3">
                Ich stimme zu, E-Mail-Angebote von den Partnern dieser Seite zu erhalten.
            </p>
            @endif
        </div>
        
        <div class="col-12 pt-20 text-center">
            <ul class="list-unstyled list-inline mt-4 ms-0">
                <li class="list-inline-item">
                    <a href="javascript:void(0);" class="{{$buttonClasses}} isAccept" data-value="accept">
                        AKZEPTIEREN
                    </a>
                </li>
                <li class="mt-3">
                    <a href="javascript:void(0);" class="isAccept" data-value="denied">
                        Nicht akzeptieren
                    </a>
                </li>
                <span class="error termsError" style="display: none;">Bitte akzeptieren Sie die Allgemeinen Geschäftsbedingungen und die Datenschutzrichtlinie, um fortzufahren.</span>
            </ul>
        </div>
    </div>
</div>