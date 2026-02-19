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
        top: 9px;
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
        margin-left: -8px;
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
        border-radius: 0% !important;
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

    .d-none {
        display: none;
    }

    #dynamicThankYouPage p:first-of-type {
        margin-top: 20px;
    }

    .px-3 {
        padding-left: 2rem !important;
    }

    .social-div {
        margin: 10px -6px;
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
    .brandLogo{
        width: 110px;
        margin-left:20px;
    }
    .arcaneraBrandLogo{
        width: 80px;
    }
    .arcaneraLogo {
        width: 250px;
    }
    #Arcanera .font-16, #Arcanera li {
        font-size: 14px;
    }
    #Arcanera p:first-of-type {
        margin-top: 0pc;
    }

    @media only screen and (max-width: 768px) {
        #Arcanera h3 {
            font-size: 20px;
        }
        #Arcanera h4, #Arcanera h5  {
            font-size: 15px;
        }
        #Arcanera .font-16, #Arcanera li {
            font-size: 12px;
        }
    }
</style>

<div class="container d-none" id="dynamicThankYouPage">
    <!-- Default Dynamic -->
    <div class="row justify-content-center mx-0 w-100" id="default">
        <div class="col-12 col-md-6 col-xxl-7">
            <div class="d-flex justify-content-start align-items-center">   
                <img src="/landers/sets/brandface/blank.png" class="img-fluid brandImg">
                <img src="/landers/sets/brandlogo/blank.png" class="img-fluid brandLogo">
                <h3 class="times fw-normal text-dark text-start mb-4 pb-0 px-2 " style="margin-left: 20px;" >
                    Uw vertrouwen raakt mij diep <span class="configName">[Name]</span>,
                </h3>
            </div>
        
            <p class="font-16 fw-normal text-dark text-start">
                Ik ga gelijk voor u aan de slag. In de volgende uren ontvangt u mijn 
                <span class="configProductName">[ProductName]</span>.
                <br><br>
                Om zeker te zijn dat u mijn <span class="configProductName">[ProductName]</span> goed ontvangt volg deze stappen:
            </p>
            <ul class="text-start text-dark mb-3 mt-3">
                <li>Ga naar uw email inbox</li>
                <li>Bevestigt uw email adress in mijn email</li>
                <li>Ontvang uw <span class="configProductName">[ProductName]</span></li>
            </ul>
            <p class="font-16 fw-normal text-dark text-start">
                Hou uw inbox in de gaten, ik weet zeker dat u mijn <span class="configProductName">[ProductName]</span> erg interessant vind!
                <br><br>
                Mijn hartelijke groeten,
                <br>
                <span class="brandName">[Brand name]</span>
            </p>
        </div>
    </div>

    {{--Sofia NL--}}
    <div class="row justify-content-center d-none" id="Sofia">
        <div class="col-12 col-md-6">
            <div class="d-flex justify-content-start align-items-center">
                <img src="/landers/sets/brandface/blank.png" class="img-fluid brandImg">
                <h4 class="mb-4 pb-0 px-2"> bedankt voor je aanmelding. <span class="configName">[Name]</span>,</h4>
            </div>
            <p>Ik neem zo snel mogelijk contact met u op omdat ik informatie heb die ik met u wil delen.</p>
            <p style="font-weight: bold;">Let vanaf nu goed op uw berichten!</p>
            <div class="row">
                <div class="col-12 mx-sm-0 mx-md-3 mx-lg-3 mx-xxl-2"
                     style="font-weight:bold; background-color: #FF0000; color: #FFFFFF; padding: 10px; margin: 10px 0; line-height: 2;">
                    Om uw gratis geschenken te ontvangen, moet u ook uw <u>SPAM</u> -vakje controleren voor het geval
                    mijn bericht daar terechtkomt.
                    Anders loopt u het risico ze niet te ontvangen.
                </div>
            </div>
            <p><u>Belangrijke notitie:</u><br>Door mijn e-mailadres toe te voegen
                <style>
                    .link-text a:hover {
                        color: #351256;
                    }
                </style>
                <b class="link-text"><a href="mailto:sofia@car.webbluepartners.com">sofia@car.webbluepartners.com</a></b> voeg toe aan je adresboek, je ontvangt al mijn berichten zonder zorgen. Anders bestaat het risico dat de filters ze blokkeren.</p>
            <p><span class="brandName">[Brand name]</span></p>
        </div>
    </div>

    <!-- Arcanera -->
    <div class="row justify-content-center mx-0 w-100 d-none" id="Arcanera">
        <div class="col-12 col-md-6 col-xxl-7 text-center">
            <div class="justify-content-center align-items-center mb-2">
                <h3 class="times fw-bold text-dark text-center mb-2 pb-0 px-2">
                    Jouw Persoonlijke Lezing Wacht
                </h3>
                <h5 class="times fw-bold text-dark text-center mb-1 pb-0 px-2">
                    Ontdek Jouw Geheimen
                </h5>
            </div>
            
            <p class="font-16 fw-normal text-dark text-center">
                <span class="configName">[Name]</span>, De waarheid die je zoekt is hier.
                <br>
                Jouw persoonlijke lezing, een kijkje in de mysteries van je ziel, is zojuist in je INBOX aangekomen. Dit is niet zomaar een bericht – het is een wake-up call, een directe lijn naar alle antwoorden waar je op hebt gewacht.
            </p>
            <h4 class="times fw-bold text-dark text-center mb-2 pb-0 px-2">
                Open NU je e-mail en krijg je antwoorden.
            </h4>

            <p class="font-16 fw-normal text-dark text-center mb-1">
                Volg deze stappen:
            </p>

            <ul class="text-start text-dark mb-1 mt-1">
                <li>Controleer je inbox op een e-mail van <span class="fw-bold">Arcanera "Je lezing is klaar! De waarheid zal je verrassen"</span></li>
                <li>Open de e-mail</li>
                <li class="fw-bold">Wacht ongeveer 4 tot 5 minuten. Het kan een paar minuten duren voor je lezing er is.</li>
                <li>Kies een <span class="fw-bold">medium</span> en begin met chatten</li>
                <li>Geniet van je gratis lezing!</li>
            </ul>
            <p class="font-16 fw-normal text-dark text-center">
                Als je de email niet ziet, <span class="fw-bold">controleer dan je spam folder.</span> Je bestemming is te belangrijk om verloren te gaan.
            </p>
            <img src="/landers/sets/brandlogo/nl/Arcanera.png" class="img-fluid arcaneraLogo d-block text-start">
        </div>
    </div>

</div>

<div class="container d-none" id="defaultThankYouPage">
    <div class="row justify-content-center mx-0 w-100">
        <div class="col-12 col-md-6 col-xxl-7">
            <div class="justify-content-start align-items-start">
                <h3 class="times fw-normal text-dark  mb-4 pb-0">
                    Ik ben ontroerd door je vertrouwen, <span class="configName">[Name]</span>,
                </h3>
            </div>
            <p class="font-16 fw-normal text-dark text-start">
                Ik ga meteen voor je aan de slag! In de komende uren ontvang je mijn cadeau.
                <br><br>
                Volg de onderstaande stappen om er zeker van te zijn dat je mijn gratis cadeau ontvangt:
            </p>
            <ul class="text-start text-dark  mb-3 mt-3">
                <li>Open je mailbox</li>
                <li>Bevestig je e-mailadres in de validatiemail die ik je net heb gestuurd</li>
                <li>Ontvang je geschenk</li>
            </ul>
            <p class="font-16 fw-normal text-dark text-start">
                Houd je inbox in de gaten. Ik weet zeker dat je het geweldig zult vinden!
                <br><br>
                Met liefde,
            </p>
        </div>
    </div>
</div>
{!! $script ?? '' !!}
