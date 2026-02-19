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
        ÚLTIMO PASSO PARA INICIAR A MINHA LEITURA!
    </h3>
    <div class="row justify-content-center">
        <div class="col-12 text-center mb-2">
            @if($newConsentLessTC??false)
            <p class="{{$contentClasses}}">
                Eu aceito os Termos e Condições...
            </p>
            @else
            <p class="{{$contentClasses}}">
                Eu aceito os <a href="{{$terms_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none fw-bold">Termos e Condições</a> e a Política de <a href="{{$privacy_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none fw-bold">Privacidade</a> do site.
                <br>
                Eu concordo em receber newsletters e ofertas deste site por e-mail.
            </p>
            <p class="{{$contentClasses}} mt-3">
                Eu concordo em receber ofertas por e-mail dos parceiros deste site.
            </p>
            @endif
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
                <span class="error termsError" style="display: none;">Por favor, aceite os Termos e Condições e a Política de Privacidade para prosseguir.</span>
            </ul>
        </div>
    </div>
</div>