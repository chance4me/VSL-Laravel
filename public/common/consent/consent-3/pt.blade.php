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

<div class="content-manager-step mt-5" style="display: none;">
    <div class="consentFirst">
        <h3 class="{{$titleClasses}}">
            ÚLTIMO PASSO PARA INICIAR A MINHA LEITURA!
        </h3>
        <div class="row justify-content-center">
            <div class="col-12 text-center mb-3">
                <p class="{{$contentClasses}}">
                    Concordo em receber minha leitura personalizada dos parceiros deste site e também ofertas e atualizações que possam ser do meu interesse.
                </p>
            </div>
            
            <div class="col-12 pt-20 text-center">
                <ul class="list-unstyled list-inline mt-4 ms-0">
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
            <div class="col-12 text-center mb-3">
                <p class="{{$contentClasses}}">
                    Concordo em receber newsletters e ofertas deste site por email.
                    <br><br>
                    Concordo que os meus dados possam ser partilhados com parceiros de confiança deste site para fins de ofertas e serviços relevantes.
                </p>
            </div>
            
            <div class="col-12 pt-20 text-center">
                <ul class="list-unstyled list-inline mt-4 ms-0">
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
