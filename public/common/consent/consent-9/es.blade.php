<style>
    .content-manager-step p {
        color: #b7b3b3;
        font-size: 14px;
    }
    .content-manager-step p:nth-child(2) {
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
<input name="second_terms_accept" type="hidden" value="false">
<input name="accept_terms" type="hidden" id="accept_terms" value="">
<input name="consent_version" type="hidden" value="2">

<div class="content-manager-step mt-5" style="display: none;">
    <div class="consentFirst">
        <h3 class="{{$titleClasses}}">
            ¡ÚLTIMO PASO PARA INICIAR MI LECTURA!
        </h3>
        <div class="row justify-content-center">
            <div class="col-12 text-center mb-3">
                <p class="{{$contentClasses}}">
                    Al aceptar los <a href="{{$terms_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none text-decoration-underline fw-bold">Términos y Condiciones</a> y la <a href="{{$privacy_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none text-decoration-underline fw-bold">Política de Privacidad</a>, confirmo que recibiré mi lectura personalizada y ofertas o actualizaciones adicionales de los socios de este sitio web. 
                </p>
            </div>
            
            <div class="col-12 pt-20 text-center">
                <ul class="list-unstyled list-inline mt-4 ms-0">
                    <li class="list-inline-item">
                        <a href="javascript:void(0);" class="{{$buttonClasses}} isAccept" data-value="accept">
                            ACEPTAR
                        </a>
                    </li>
                    <li class="mt-3">
                        <a href="javascript:void(0);" class="isAccept" data-value="denied">
                            No Aceptar
                        </a>
                    </li>
                    <span class="error termsError" style="display: none;">Por favor, acepte los Términos y Condiciones y la Política de Privacidad para recibir su lectura.</span>
                </ul>
            </div>
        </div>
    </div>

    <div class="consentSecond d-none">
        <h3 class="{{$titleClasses}}">
            Confirme para Desbloquear su Lectura Personalizada
        </h3>
        <div class="row justify-content-center">
            <div class="col-12 text-center mb-3">
                <p class="{{$contentClasses}}">
                    Al aceptar los <a href="{{$terms_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none text-decoration-underline fw-bold">Términos y Condiciones</a> y la <a href="{{$privacy_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none text-decoration-underline fw-bold">Política de Privacidad</a>, confirmo que recibiré mi lectura personalizada y ofertas o actualizaciones adicionales de los socios de este sitio web. 
                </p>
            </div>
            
            <div class="col-12 pt-20 text-center">
                <ul class="list-unstyled list-inline mt-4 ms-0">
                    <li class="list-inline-item">
                        <a href="javascript:void(0);" class="{{$buttonClasses}} isAccept" data-value="accept">
                            ACEPTAR
                        </a>
                    </li>
                    <li class="mt-3">
                        <a href="javascript:void(0);" class="isAccept" data-value="denied">
                            No Aceptar
                        </a>
                    </li>
                    <span class="error termsError" style="display: none;">Por favor, acepte los Términos y Condiciones y la Política de Privacidad para recibir su lectura.</span>
                </ul>
            </div>
        </div>
    </div>
</div>

