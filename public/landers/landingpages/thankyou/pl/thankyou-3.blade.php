<style>
    .mobileFirst li {
        position: relative;
        text-align: left;
        padding-left: 12px;
    }

    .p-5 {
        padding-top: 5px !important;
    }

    .mobileFirst li:before {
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

    .mobileFirst ul {
        margin: 10px 0px 10px 12px;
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
        width: 100px;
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

    .mobileFirst p:first-of-type {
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
        width: 80px;
        margin-left: 20px;
    }
    #dynamicThankYouPage a{
        font-weight: bold;
    }
    #dynamicThankYouPage a:hover{
        color: #bcb7b7;
    }
    .mobileFirst h3{
        font-size: 20px;
    }

</style>
<div class="mobileFirst d-none" id="dynamicThankYouPage">
    <div class="justify-content-center mx-0 w-100 d-none" id="default">
        <div class="col-12">
            <div class="d-flex justify-content-start align-items-center">
                <img src="/landers/sets/brandface/blank.png" class="img-fluid brandImg">
                <img src="/landers/sets/brandlogo/blank.png" class="img-fluid brandLogo">
                <h3 class="times fw-normal text-white text-start mb-4 pb-0 px-2 " style="margin-left: 20px;" >
                    Twoje zaufanie głęboko mnie wzrusza, <span class="configName">[Name]</span>,
                </h3>
            </div>

            <p class="font-16 fw-normal text-white text-start">
                Natychmiast zabiorę się do pracy dla Ciebie! W ciągu kolejnych kilku godzin otrzymasz mój prezent:
                <span class="configProductName">[ProductName]</span>.
                <br><br>
                Aby upewnić się, że otrzymasz mój darmowy prezent, wypełnij kroki podane poniżej:
            </p>
            <br>
            <ul class="text-start text-white mb-3 mt-3">
                <li>Otwórz swoją skrzynkę mailową</li>
                <li>Potwierdź swój adres e-mail w wiadomości potwierdzającej, którą właśnie wysłałem</li>
                <li>Otrzymaj swój prezent: <span class="configProductName">[ProductName]</span></li>

            </ul>
            <br>
            <p class="font-16 fw-normal text-white text-start">
                Miej swoją skrzynkę na oku. Jestem pewien, że spodoba Ci się <span class="configProductName">[ProductName]</span>.
                <br><br>
                Pozdrawiam,
                <br>
                <span class="brandName">[Brand name]</span>
            </p>
        </div>
    </div>

</div>

<div class="mobileFirst d-none" id="defaultThankYouPage">
    <div class="justify-content-center mx-0 w-100">
        <div class="col-12">
            <div class="justify-content-start align-items-start text-align-left">
                <h3 class="times fw-normal text-white text-start mb-4 pb-0">
                    Twoje zaufanie głęboko mnie wzrusza, <span class="configName">[Name]</span>,
                </h3>
            </div>
            <p class="font-16 fw-normal text-white text-start">
                Natychmiast zabiorę się do pracy dla Ciebie! W ciągu kolejnych kilku godzin otrzymasz mój prezent;
               <br><br>
               Aby upewnić się, że otrzymasz mój darmowy prezent, wypełnij kroki podane poniżej:
               <br>
            </p>
            <ul class="text-start text-white mb-3 mt-3">
                <li>Otwórz swoją skrzynkę mailową</li>
                <li>Potwierdź swój adres e-mail w wiadomości potwierdzającej, którą właśnie wysłałem</li>
                <li>Otrzymaj swój prezent</li>

            </ul>
            <p class="font-16 fw-normal text-white text-start">
                Miej swoją skrzynkę na oku. Jestem pewien, że spodoba Ci się
                <br><br>
                Pozdrawiam,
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
