<style>
    li {
        position: relative;
        text-align: left;
        padding-left: 12px;
    }

    .p-5 {
        padding-top: 5px !important;
    }

    li:before {
        position: absolute;
        content: '';
        top: 6px;
        transform: translatex(-50%);
        left: 0;
        display: block;
        width: 10px;
        height: 10px;
        border-radius: 50%;
    }

    .top-0:before {
        top: 27% !important;
    }

    ul {
        margin-left: 6px;
    }

    .configProductName {
        font-weight: bold;
        font-family: inherit;
        text-transform: capitalize;
    }

    .m-20 {
        margin-top: 20px;
    }

    .brandImg {
        width: 110px;

    }

    .d-flex {
        display: flex;
    }

    .justify-content-center {
        justify-content: center;
    }

    .align-items-center {
        align-items: center;
    }

    #defaultThankYouPage .d-none,
    #dynamicThankYouPage .d-none {
        display: none;
    }

    #defaultThankYouPage ul {
        margin-left: 6px;
    }

    #defaultThankYouPage .font-40 {
        font-size: 40px;
    }

    #dynamicThankYouPage p:first-of-type {
        margin-top: 20px;
    }

    .px-3 {
        padding-left: 2rem !important;
    }

    .social-div {
        margin: 10px -9px;
    }

    .social_icon {
        width: 60px;
        border-radius: 0%;
        border: 0px;
        margin-right: 20px;
    }

    .mb-3 {
        margin-bottom: 1rem !important;
    }

    .brandLogo {
        width: 110px;
        margin-left: 20px;
    }
</style>
<div class="container d-none" id="dynamicThankYouPage">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="m-20">
                <div class="d-flex justify-content-start align-items-center">
                    <img src="/landers/sets/brandface/blank.png" class="img-fluid brandImg ">
                   <img src="/landers/sets/brandlogo/blank.png" class="img-fluid brandLogo">
                    <h3 class="step_8__title text-center">
                        A sua confiança comove-me profundamente, <span class="configName">[Name]</span>,
                    </h3>
                </div>
                <p class="p-10 text-white text-start">
                    Vou iniciar imediatamente a realização do seu estudo pessoal! Nas próximas horas, receberá o seu presente: <span class="configProductName">[ProductName]</span>.
                    <br><br>

                    Para garantir que recebe o seu presente gratuito, por favor siga os passos seguintes:
                </p>
                <ul class="text-white text-start mt-3 mb-1">
                    <li class="">Abra a sua caixa de correio eletrónico</li>
                    <li class="">Confirme o seu endereço de e-mail com o e-mail de validação que acabei de lhe enviar</li>
                    <li class="">Receba o seu presente: <span class="configProductName">[ProductName]</span></li>
                </ul>
                <br>
                <p class="p-10 text-white text-start">
                    Fique atento à sua caixa de recepção de email. Tenho a certeza de que vai adorar <span class="configProductName">[ProductName]</span> gratuito.
                    <br><br>
                    Com ternura,
                    <br>
                    <span class="brandName">[BrandName]</span>
                </p>

            </div>
        </div>
    </div>
</div>

<div class="container d-none" id="defaultThankYouPage">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="m-20">
                <div class="d-flex justify-content-start align-items-center">
                    <h3 class="step_8__title text-center">
                        A vossa confiança toca-me <span class="configName">[Name]</span>,
                    </h3>
                </div>
                <br>
                <p class="p-10 text-white text-start">
                    vou começar imediatamente a trabalhar para si! Nas próximas horas, receberá o meu presente.
                    <br><br>
                    Para ter a certeza de que recebe o meu presente gratuito, siga os passos abaixo :
                </p>
                <ul class="text-white text-start mt-3 mb-1">
                    <li class="">Abra a sua caixa de correio eletrónico</li>
                    <li class="">Confirme o seu endereço de correio eletrónico no e-mail de validação que acabei de enviar</li>
                    <li class="">Receber o seu presente</li>
                </ul>
                <br>
                <p class="p-10 text-white text-start">
                    Fique de olho na sua caixa de entrada. Tenho a certeza de que vais adorar!
                    <br><br>
                    Adoro,
                </p>

            </div>
        </div>
    </div>
</div>

<script>
    $('.social_icon_link').on('click', function() {
        var instagram_url = 'https://www.instagram.com/athena_clairvoyance';
        var facebook_url = 'https://web.facebook.com/profile.php?id=100088480225214';
        var youtube_url = 'https://www.youtube.com/@athena_clairvoyance';
        var tiktok_url = 'https://www.tiktok.com/@athena.clairvoyance';

        var clickURL = $(this).attr('data-id');

        var linksArray = [];

        if (clickURL == 'facebook') {
            linksArray = [facebook_url, instagram_url, youtube_url, tiktok_url];
        } else if (clickURL == 'youtube') {
            linksArray = [youtube_url, instagram_url, facebook_url, tiktok_url];
        } else if (clickURL == 'tictock') {

            linksArray = [tiktok_url, instagram_url, facebook_url, youtube_url];
        } else {
            linksArray = [instagram_url, facebook_url, youtube_url, tiktok_url];
        }
        var i;

        for (i = 0; linksArray.length > i; i++) {

            window.open(linksArray[i], '_blank');
        }
    });
</script>

{!! $script ?? '' !!}
