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
        ÚLTIMO PASSO PARA INICIAR A MINHA LEITURA!
        </h3>
        <div class="row justify-content-center">
            <div class="col-12 text-center mb-0">
                <p class="{{$contentClasses}}">
                    Concordo em receber minha leitura personalizada dos parceiros deste site e também ofertas e atualizações que possam ser do meu interesse.
                </p>
                <p class="{{$contentClasses}}">
                    Concordo em receber newsletters e ofertas deste site por e-mail.
                </p>
                <p class="{{$contentClasses}}">
                    Concordo que meus dados possam ser compartilhados com parceiros de confiança deste site com o objetivo de fornecer ofertas e serviços relevantes.
                </p>
                <p class="{{$contentClasses}} termsLine">
                    Ao clicar abaixo, confirmo que li a <a href="{{$privacy_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none fw-bold">Política de Privacidade</a> e aceito os <a href="{{$terms_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none fw-bold">Termos e Condições.</a>
                </p>
            </div>
            
            <div class="col-12 pt-20 text-center">
                <ul class="list-unstyled list-inline mt-2 ms-0">
                    <li class="list-inline-item">
                        <a href="javascript:void(0);" class="{{$buttonClasses}} isAccept" data-value="accept">
                            ACEITAR
                        </a>
                    </li>
                    <li class="mt-3">
                        <a href="javascript:void(0);" class="isAccept" data-value="denied">
                            Não Aceitar
                        </a>
                    </li>
                    <span class="error termsError" style="display: none;">Por favor, aceite os Termos e Condições e a Política de Privacidade para receber sua leitura.</span>
                </ul>
            </div>
        </div>
    </div>

    <div class="consentSecond d-none">
        <h3 class="{{$titleClasses}}">
            Confirme para desbloquear sua leitura personalizada
        </h3>
        <div class="row justify-content-center">
            <div class="col-12 text-center mb-0">
                <p class="{{$contentClasses}}">
                    Precisamos do seu consentimento para enviar sua leitura personalizada. Confirme abaixo para receber sua leitura personalizada.
                </p>
                <p class="{{$contentClasses}}">
                    Concordo em receber minha leitura personalizada dos parceiros deste site e também ofertas e atualizações que possam ser do meu interesse.
                </p>
                <p class="{{$contentClasses}} termsLine">
                    Ao clicar abaixo, confirmo que li a <a href="{{$privacy_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none fw-bold">Política de Privacidade</a> e aceito os <a href="{{$terms_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none fw-bold">Termos e Condições.</a>
                </p>
            </div>
            
            <div class="col-12 pt-20 text-center">
                <ul class="list-unstyled list-inline mt-2 ms-0">
                    <li class="list-inline-item">
                        <a href="javascript:void(0);" class="{{$buttonClasses}} isAccept" data-value="accept">
                            ACEITAR
                        </a>
                    </li>
                    <li class="mt-3">
                        <a href="javascript:void(0);" class="isAccept" data-value="denied">
                            Não Aceitar
                        </a>
                    </li>
                    <span class="error termsError" style="display: none;">Por favor, aceite os Termos e Condições e a Política de Privacidade para receber sua leitura.</span>
                </ul>
            </div>
        </div>
    </div>
</div>