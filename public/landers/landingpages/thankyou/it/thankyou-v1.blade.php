<style>
    li {
        position: relative;
        text-align: left;
        padding-left: 12px;
    }

    .p-5 {
        padding-top: 5px !important;
    }

    #default li:before, #defaultThankYouPage li:before {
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
    .whitelist-link{
        color: #82c5ff;
    }
    .whitelist-link:hover{
        color: #fff;
    }
    .mr-30{
        margin-right: 10px;
    }
    .top-0:before {
        top: 27% !important;
    }

    ul {
        margin-left: -10px;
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
    .mb-4{
        margin-top: 20px;
        margin-bottom: 20px;
    }
    .text-align-left{
        text-align: left;
    }
    .brandLogo{
        width: 110px;
        margin-left:20px;
    }
    #dynamicThankYouPage a{
        font-weight: bold;
    }
    #dynamicThankYouPage a:hover{
        color: #bcb7b7;
    }

    /********************* confirm_req_div*****************************************/
    @import url('https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&display=swap');
    .lato{font-family: 'Lato', sans-serif;}
    .confirm_req_div{
        padding: 20px 0px;
        margin-left: 20px;
    }
    .confirm_req_div .confirm_req_title{
        font-family: 'Lato', sans-serif;
        text-align: center;
        font-weight: 700;
        font-size: 30px;
        line-height: normal;
        padding-bottom: 28px;
        color: #fff;
    }
    .confirm_req_div .confirm_req_title_rever{
        font-family: 'Lato', sans-serif;
        text-align: center;
        font-weight: 700;
        font-size: 30px;
        line-height: normal;
        padding-bottom: 28px;
        color: #fff;
    }
    .confirm_req_div .req_box{
        display: flex;
        align-items: center;
        background: url(/landers/sets/socialMedia/req_box_bg.png) no-repeat;
        background-size: cover;
        padding: 7px 8px 4px 47px;
        text-align: left;
        min-height: 100px;
        background-position: center;
    }

    .confirm_req_div .req_box_rever{
        display: flex;
        align-items: center;
        background: url(/landers/sets/socialMedia/req_box_rever.png) no-repeat;
        background-size: cover;
        padding: 7px 8px 4px 47px;
        text-align: left;
        min-height: 100px;
        background-position: center;
    }
    .confirm_req_div .number_title{
        color: #fff;
        position: relative;
        font-family: 'Lato', sans-serif;
        font-size: 19px;
        font-weight: normal;
        z-index: 1;
    }
    .confirm_req_div .number_title_rever{
        color: #fff;
        position: relative;
        font-family: 'Lato', sans-serif;
        font-size: 19px;
        font-weight: normal;
        z-index: 1;
    }
    .confirm_req_div .number_title:before{
        content: "";
        position: absolute;
        background-color: #60225d;
        height: 33px;
        width: 33px;
        z-index: -1;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        border-radius: 50%;
    }
    .confirm_req_div .number_title_rever:before{
        content: "";
        position: absolute;
        background-color: #60225d;
        height: 33px;
        width: 33px;
        z-index: -1;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        border-radius: 50%;
    }


    .confirm_req_div .req_box .req_box_text a{
        font-size: 12px;
        color: #82c5ff;
        font-family: 'Lato', sans-serif;
        font-weight: normal;
    }
    .confirm_req_div .req_box_rever .req_box_text_rever a{
        font-size: 12px;
        color: #82c5ff;
        font-family: 'Lato', sans-serif;
        font-weight: normal;
    }
    .req_box_text a:hover, .req_box_text a:hover{
        color: #fff !important;
    }
    .confirm_req_div .req_box .req_box_text{
        font-size: 10px;

        padding-left: 18px;
        font-family: 'Lato', sans-serif;
        font-size: 13px;
        font-weight: normal;
        color: #fff;
        line-height: 19px;
    }
    .confirm_req_div .req_box_rever .req_box_text_rever{
        font-size: 10px;
        padding-left: 18px;
        font-family: 'Lato', sans-serif;
        font-size: 13px;
        font-weight: normal;
        color: #fff;
        line-height: 19px;
    }


    @media (max-width: 1366px) {
        .confirm_req_div .req_box_rever {
            padding: 7px 8px 4px 35px;
        }
        .confirm_req_div .req_box_rever, .confirm_req_div .req_box{
            min-height: 95px;
        }
    }
    @media (max-width: 1099px) {
        .confirm_req_div .req_box_rever {
            padding: 7px 8px 4px 30px;
        }
        .confirm_req_div .req_box_rever, .confirm_req_div .req_box{
            min-height: 80px;
        }
        .confirm_req_div .req_box .req_box_text{
            font-size: 9px;
        }
    }
    @media (max-width: 768px) {
        .confirm_req_div .confirm_req_title{font-size: 22px;}
        .confirm_req_div .req_box{
            min-height: 108px;
            margin-bottom: 10px;
            padding: 10px 40px 10px 60px;
        }
        .confirm_req_div .req_box .req_box_text {
            font-size: 13px;
        }
        .confirm_req_div .req_box_rever{
            font-size: 13px;
            min-height: 108px;
            margin-bottom: 10px;
            padding: 10px 40px 10px 60px;
            background: url(/landers/sets/socialMedia/req_box_bg.png) no-repeat;
        }
        .confirm_req_div .req_box .req_box_text a {
            font-size: 10px;
        }

    }
    @media (max-width: 375px) {
        .confirm_req_div .req_box{
            min-height: 97px;
        }
        .confirm_req_div .req_box .req_box_text {
            font-size: 10px;
        }
        .confirm_req_div .req_box .req_box_text {
            line-height: 16px;
        }
    }
    @media (max-width: 360px) {
        .confirm_req_div .req_box{
            min-height: 93px;
            padding: 10px 40px 10px 42px;
        }
        .confirm_req_div .req_box .req_box_text {
            line-height: 16px;
        }
        }
    }
</style>
<div class="container d-none" id="dynamicThankYouPage">
    <div class="row justify-content-center mx-0 w-100" id="default">
        <div class="col-12 col-md-6 col-xxl-7">
            <div class="d-flex justify-content-start align-items-center">
                <img src="/landers/sets/brandface/blank.png" class="img-fluid brandImg">
                <img src="/landers/sets/brandlogo/blank.png" class="img-fluid brandLogo">
                <h3 class="times fw-normal text-start mb-4 pb-0 px-2 " style="margin-left: 20px;" >
                    La tua fiducia tocca <span class="multi_me">me</span> profondamente <span class="configName">[Name]</span>,
                </h3>
            </div>

            <p class="font-16 fw-normal text-start">
                Mi metterò subito al lavoro per te! Nelle prossime ore riceverai il regalo:
                <span class="configProductName">[ProductName]</span>.
                <br><br>
                Per assicurarti di ricevere il mio regalo gratuito, segui i passaggi seguenti:
            </p>
            <ul class="text-start mb-3 mt-3">
                <li>Apri la tua casella di posta;</li>
                <li>Controlla la casella spam;</li>
                <li>Aggiungi il mio indirizzo tra i contatti preferiti per essere certo di ricevere sempre in casella le mie comunicazioni.</li>
            </ul>
            <p class="font-16 fw-normal text-start">
                Sono sicuro che apprezzerai la mia <span class="configProductName">[ProductName]</span>.
                <br><br>
                Saluti,
                <br>
                <span class="brandName">[Brand name]</span>
            </p>
        </div>
    </div>

    <!-- Esmeralda -->
    <div class="row justify-content-center mx-0 w-100  d-none" id="Esmeralda">
        <div class="col-12 col-md-6 col-xxl-7">
            <div class="d-flex justify-content-start align-items-center">
                <img src="/landers/sets/brandface/blank.png" class="img-fluid brandImg">
                <img src="/landers/sets/brandlogo/blank.png" class="img-fluid brandLogo">
                <h3 class="times fw-normal text-start mb-4 pb-0 px-2 " style="margin-left: 20px;" >
                    Sono onorata della sua fiducia e profondamente grata, <span class="configName">[Name]</span>.
                </h3>
            </div>

            <p class="font-16 fw-normal text-start">
                Mi metterò subito al lavoro per Lei! Nelle prossime ore, riceverà il suo regalo:
                <span class="configProductName">[ProductName]</span>
                <br><br>
                Per assicurarsi di ricevere il suo regalo, segua i passi indicati di seguito:
            </p>
            <ul class="text-start mb-3 mt-3">
                <li>Apra la sua casella di posta.</li>
                <li>Inserisca il suo indirizzo email:</li>
                <li>Clicchi sull'email di conferma che le ho inviato.</li>
                <li>Riceverà il suo Regalo esclusivo: <span class="configProductName">[ProductName]</span></li>
                <li>La aggiornerò con le mie emai lin cui riceverà delle rivelazioni sorprendenti.</li>
            </ul>
            <p class="font-16 fw-normal text-start">
                Non perda di vista la sua casella di posta. Sono sicura che adorerà  <span class="configProductName">[ProductName]</span>
                <br><br>
                Con tutto il mio affetto,
                <br>
                <span class="brandName">[Brand name]</span>
            </p>
        </div>
    </div>
</div>

<div class="container d-none" id="defaultThankYouPage">
    <div class="row justify-content-center mx-0 w-100">
        <div class="col-12 col-md-6 col-xxl-7">
            <div class="justify-content-start align-items-start text-align-left">
                <h3 class="times fw-normal text-start mb-4 pb-0">
                    La tua fiducia ci tocca profondamente <span class="configName">[Name]</span>,
                </h3>
            </div>
            <p class="font-16 fw-normal text-start">
                Ti troveremo subito del lavoro! Nelle prossime ore riceverai il nostro omaggio come promesso, nella tua casella di posta.
               <br><br>
               Per prima cosa ti invieremo un'e-mail solo per confermare che tu abbia inserito l'indirizzo e-mail corretto. Ti preghiamo di confermare il tuo indirizzo e-mail seguendo le istruzioni contenute in questa e-mail. Potrebbero essere necessarie fino a 24 ore per preparare il tuo regalo.
               <br><br>
               Per assicurarti di ricevere il nostro regalo gratuito, segui i passaggi seguenti!
            </p>
            <ul class="text-start mb-3 mt-3">
                <li>Apri la tua casella di posta</li>
                <li>Conferma il tuo indirizzo email</li>
                <li>Ricevi il tuo regalo gratuito</li>

            </ul>
            <p class="font-16 fw-normal text-start">
                Tieni d'occhio la tua casella di posta. Sono sicuro che adorerai il tuo regalo.
                <br><br>
                Con amore,
            </p>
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
