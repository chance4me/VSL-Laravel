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
            ULTIMO PASSO PER INIZIARE LA MIA LETTURA!
        </h3>
        <div class="row justify-content-center">
            <div class="col-12 text-center mb-0">
                <p class="{{$contentClasses}}">
                    Accetto di ricevere la mia lettura personalizzata dai partner di questo sito web e potrei anche ricevere offerte e aggiornamenti che potrebbero essere di mio interesse.
                </p>
                <p class="{{$contentClasses}}">
                    Accetto di ricevere newsletter e offerte da questo sito via e-mail.
                </p>
                <p class="{{$contentClasses}}">
                    Accetto che i miei dati possano essere condivisi con partner fidati di questo sito web al fine di fornire offerte e servizi rilevanti.
                </p>
                <p class="{{$contentClasses}} termsLine">
                    Cliccando qui sotto, confermo di aver letto la <a href="{{$privacy_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none fw-bold">Informativa sulla Privacy</a> e di accettare i <a href="{{$terms_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none fw-bold">termini e condizioni.</a>
                </p>
            </div>

            <div class="col-12 pt-20 text-center">
                <ul class="list-unstyled list-inline mt-2 ms-0">
                    <li class="list-inline-item">
                        <a href="javascript:void(0);" class="{{$buttonClasses}} isAccept" data-value="accept">
                            ACCETTA
                        </a>
                    </li>
                    <li class="mt-3">
                        <a href="javascript:void(0);" class="isAccept" data-value="denied">
                            Non Accettare
                        </a>
                    </li>
                    <span class="error termsError" style="display: none;">Per favore, accetta i Termini e le Condizioni e l'Informativa sulla Privacy per ricevere la tua lettura.</span>
                </ul>
            </div>
        </div>
    </div>

    <div class="consentSecond d-none">
        <h3 class="{{$titleClasses}}">
            Conferma per Sbloccare la Tua Lettura Personalizzata
        </h3>
        <div class="row justify-content-center">
            <div class="col-12 text-center mb-0">
                <p class="{{$contentClasses}}">
                    Abbiamo bisogno del tuo consenso per inviare la tua lettura personalizzata. Conferma qui sotto per ricevere la tua lettura personalizzata.
                </p>
                <p class="{{$contentClasses}}">
                    Accetto di ricevere la mia lettura personalizzata dai partner di questo sito web e potrei anche ricevere offerte e aggiornamenti che potrebbero essere di mio interesse.
                </p>
                <p class="{{$contentClasses}} termsLine">
                    Cliccando qui sotto, confermo di aver letto la <a href="{{$privacy_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none fw-bold">Informativa sulla Privacy</a> e di accettare i <a href="{{$terms_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none fw-bold">termini e condizioni.</a>
                </p>
            </div>

            <div class="col-12 pt-20 text-center">
                <ul class="list-unstyled list-inline mt-2 ms-0">
                    <li class="list-inline-item">
                        <a href="javascript:void(0);" class="{{$buttonClasses}} isAccept" data-value="accept">
                            ACCETTA
                        </a>
                    </li>
                    <li class="mt-3">
                        <a href="javascript:void(0);" class="isAccept" data-value="denied">
                            Non Accettare
                        </a>
                    </li>
                    <span class="error termsError" style="display: none;">Per favore, accetta i Termini e le Condizioni e l'Informativa sulla Privacy per ricevere la tua lettura.</span>
                </ul>
            </div>
        </div>
    </div>
</div>