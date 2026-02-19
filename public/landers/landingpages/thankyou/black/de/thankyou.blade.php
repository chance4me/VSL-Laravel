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
        margin-left: 6px;
    }

    .configProductName {
        font-family: cursive;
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

    #dynamicThankYouPage p:first-of-type {
        margin-top: 20px;
    }

    .px-3 {
        padding-left: 2rem !important;
    }

    .social-div {
        margin: 10px 6px;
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
        margin-left: 30px;
    }
</style>

<div class="container d-none" id="dynamicThankYouPage">
    <div class="height-50"></div>
    <div class="row justify-content-center mx-0 w-100">
        <div class="col-12 col-md-6 col-xxl-7">
            <div class="m-20">
                <div class="d-flex justify-content-start align-items-center">
                    <img src="/landers/sets/brandface/blank.png" class="img-fluid brandImg">
                     <img src="/landers/sets/brandlogo/blank.png" class="img-fluid brandLogo">
                    <h3 class="step_10__title text-start text-white px-3 pt-4">
                        Ich bin tief berührt von Ihrem Vertrauen <span class="configName">[Name]</span>,
                    </h3>
                </div>
                <p class="p-10 font-16 fw-normal text-left">
                    Ich werde mich sofort an die Arbeit für Sie machen! In den nächsten Stunden werden Sie Ihr Geschenk erhalten: &nbsp;<span class="configProductName"> [ProductName]</span>.
                    <br><br>
                    Um sicherzustellen, dass Sie mein kostenloses Geschenk erhalten, befolgen Sie bitte die folgenden Schritte:
                    <br><br>

                </p>
                <ul class="font-16 fw-normal text-left">
                    <li class="">Öffnen Sie Ihren Posteingang.</li>
                    <li class="">Bestätigen Sie Ihre E-Mail-Adresse mit der Bestätigungs-E-Mail, die ich Ihnen soeben gesendet habe.</li>
                    <li class="">Erhalten Sie Ihr Geschenk: <span class="configProductName">[ProductName]</span>.</li>

                </ul>
                <br>
                <p class="p-10 font-16 fw-normal text-left">
                    Behalten Sie Ihren Posteingang im Auge. Ich bin sicher, dass Sie <span class="configProductName"> [ProductName]</span> sehr mögen werden.
                    <br><br>
                    Mit warmherzigen Grüssen,
                    <br>
                    <span class="brandName">[Brand name]</span>
                </p>
            </div>
        </div>
    </div>
</div>

<div class="container d-none" id="defaultThankYouPage">
    <div class="height-50"></div>
    <div class="row justify-content-center mx-0 w-100">
        <div class="col-12 col-md-6 col-xxl-7">
            <div class="m-20">
                <div class="d-flex justify-content-start align-items-center">
                    <h3 class="step_10__title text-start px-2 pt-4">
                        Ihr Vertrauen berührt mich <span class="configName">[Name]</span>,
                    </h3>
                </div>
                <p class="p-10 font-16 fw-normal text-left">
                    ich werde mich sofort für Sie an die Arbeit machen! In den nächsten Stunden werden Sie mein Geschenk erhalten.
                    <br><br>
                    Um sicherzugehen, dass Sie mein Geschenk erhalten, folgen Sie bitte den nachstehenden Schritten:
                    <br><br>

                </p>
                <ul class="font-16 fw-normal text-left">
                    <li class="">Öffnen Sie Ihren Posteingang</li>
                    <li class="">Bestätigen Sie Ihre E-Mail-Adresse in der Bestätigungs-E-Mail, die ich Ihnen gerade geschickt habe.</li>
                    <li class="">Empfangen Sie Ihr Geschenk.</li>
                </ul>
                <br>
                <p class="p-10 font-16 fw-normal text-left">
                    Bitte behalten Sie Ihren Posteingang im Auge. Ich bin sicher, du wirst es lieben!
                    <br><br>
                    Liebe,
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
