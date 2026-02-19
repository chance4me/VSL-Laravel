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

    #defaultThankYouPage,
    #defaultThankYouPage p,
    #defaultThankYouPage ul {
        margin-top: 20px;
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
    .confirm_req_div .req_box{
        display: flex;
        align-items: center;
        background: url(/landers/sets/socialMedia/req_box_bg.png) no-repeat;
        background-size: cover;
        padding: 10px 10px 10px 40px;
        text-align: left;
        min-height: 59px;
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
    .confirm_req_div .req_box .req_box_text a{
        color: #000;
        font-family: 'Lato', sans-serif;
        font-weight: normal;
    }
    .confirm_req_div .req_box .req_box_text{
        padding-left: 18px;
        font-family: 'Lato', sans-serif;
        font-size: 13px;
        font-weight: normal;
        color: #000;
        line-height: 16px;
    }
    @media (max-width: 768px) {
        .confirm_req_div .confirm_req_title{font-size: 22px;}
        .confirm_req_div .req_box{min-height: 70px;margin-bottom: 10px;padding: 10px 40px 10px 60px;}
    }
</style>
<div class="d-none" id="dynamicThankYouPage">
    <div class="" id="default">
        <div class="">
            <div class="d-flex justify-content-start align-items-center">
                <img src="/landers/sets/brandface/blank.png" class="img-fluid brandImg">
                    <img src="/landers/sets/brandlogo/blank.png" class="img-fluid brandLogo">
                <h3 class="times fw-normal text-white text-center mb-4 pb-0 px-2 " style="margin-left: 20px;">
                    Your trust touches <span class="multi_me">me</span> deeply <span class="configName">[Name]</span>,
                </h3>
            </div>
            <p class="font-16 fw-normal text-white text-start">
                <span class="multi_i">I</span> will immediately get to work for you! In the next few hours you will receive <span class="multi_lang"> my </span> gift:
                <span class="configProductName">[ProductName]</span>.
                <br><br>
                To make sure you receive <span class="multi_lang">my</span> free gift please follow the steps below :
            </p>
            <ul class="text-start text-white mb-3 mt-3">
                <li>Open your inbox </li>
                <li>Confirm your email address in the validation email <span class="multi_ive">I’ve</span> just sent</li>
                <li>Receive your gift: <span class="configProductName">[ProductName]</span></li>
                <li>Make sure to check your spam folder as emails sometimes get lost there</li>
            </ul>
            <p class="font-16 fw-normal text-white text-start">
                Please keep an eye on your inbox. <span class="multi_iam">I’m</span> sure you will love <span class="configProductName">[ProductName]</span>.
                <br><br>
                Love,
                <br>
                <span class="brandName">[Brand name]</span>
            </p>
            <p class="font-16 fw-normal text-white text-start mt-3">
                    PS: Click <a href="https://www.instagram.com/the_celestial_connection" target="_blank" class="text-decoration-none fw-bold">here</a> to follow us on Instagram for daily inspiration
            </p>
        </div>
    </div>

    <div class="" id="Astronet">
        <div class="">
            <div class="d-flex justify-content-start">
                <h3 class="times fw-normal text-white text-center mb-4 pb-0">
                    Your trust touches me deeply  <span class="configName">[Name]</span>,
                </h3>
            </div>
            <p class="font-16 fw-normal text-white text-start">
                I will immediately get work for you! In the next few hours we will reach out to you.
                <br><br>
                First we will send you an email just to confirm I have to right email address. Please confirm your email address according to the instructions in this email.
                <br><br>
                To make sure you receive our email free gift please follow the steps below!
            </p>
            <ul class="text-start text-white mb-3 mt-3">
                <li>Open your inbox </li>
                <li>Confirm your email address</li>
                <li>Receive your free gift</li>
            </ul>
            <p class="font-16 fw-normal text-white text-start">
                Please keep an eye on your inbox.
                <br><br>
                Love,
                <br>
                <span class="brandName">[Brand name]</span>
            </p>
            <p class="font-16 fw-normal text-white text-start mt-3">
                    PS: Click <a href="https://www.instagram.com/the_celestial_connection" target="_blank" class="text-decoration-none fw-bold">here</a> to follow us on Instagram for daily inspiration
            </p>
        </div>
    </div>

    <div class="d-none" id="Lydia">
        <div class="">
            <div class="d-flex justify-content-start align-items-center">
                <img src="/landers/sets/brandface/blank.png" class="img-fluid brandImg">
                    <img src="/landers/sets/brandlogo/blank.png" class="img-fluid brandLogo">
                <h3 class="times fw-normal text-white text-center mb-4 pb-0 px-2 " style="margin-left: 20px;">
                    Your trust touches <span class="multi_me">me</span> deeply <span class="configName">[Name]</span>,
                </h3>
            </div>
            <p class="font-16 fw-normal text-white text-start">
                I wil immediately get to work you and start preparing your astrology reading, however as you can imagine I get a lot of requests everyday
                <br><br>
                But I have to say <span class="configName">[Name]</span> I feel a strong <b>connection</b> with you. So if you would like me to <b>prioritize</b> your astrology reading please send me an email at [?] with the text <b>"Urgent"</b> and I will prepare your reading today!
                <br><br>
                To make sure you receive your astrology reading please follow the steps below:
            </p>
            <ul class="text-start text-white mb-3 mt-3">
                <li>Open your inbox and look for the email with the subject line "I've received your request <span class="configName">[Name]</span>"</li>
                <li>Confirm your email address in this email</li>
                <li>Add [?] to your contact list and star my email when you receive it</li>
            </ul>
            
            <div class="confirm_req_div">
                <h6 class="confirm_req_title">Now Please check your emails and confirm your Request <span class="configName">[Name]</span>!</h6>
                <div class="row">
                  <div class="col-12 col-md-4 px-md-0">
                    <div class="req_box">
                      <h3 class="number_title">1</h3>
                      <div class="req_box_text">
                        <b>Go to your inbox</b>
                      </div>
                    </div>
                  </div>
                  <div class="col-12 col-md-4 px-md-0">
                    <div class="req_box">
                      <h3 class="number_title">2</h3>
                      <div class="req_box_text">
                        <b>Check your Primary inbox<br> or Promotion tab</b>
                      </div>
                    </div>
                  </div>
                  <div class="col-12 col-md-4 px-md-0">
                    <div class="req_box">
                      <h3 class="number_title">3</h3>
                      <div class="req_box_text">
                        <b>Open my email and click on the confirmation link</b>
                      </div>
                    </div>
                  </div>

                </div>
              </div>
              
            <p class="font-16 fw-normal text-white text-start mt-3">
                Please keep an eye on your inbox. <span class="multi_iam">I’m</span> sure you will love <span class="configProductName">[ProductName]</span>.
                <br><br>
                Sometimes my emails might end up in the spam folder and you might not see them. To make sure you receive all my emails I've created a few simple instructions for you to follow depending on your email provider:
                <br><br>
                For Gmail users: <a class="text-decoration-none text-white" href="https://shop.lydia-astro.com/instruction/en/gmail-instruction">How to Avoid Having Your Email Go to the Spam Folder</a>
                <br>
                For Yahoo, Hotmail, Outlook and other email providers:  <a class="text-decoration-none text-white" href="https://shop.lydia-astro.com/instruction/en/outlook-instruction">How to Avoid Having Your Email Go to the Spam Folder</a>
                <br><br>
                Thanks again for your confidence,
                <br><br>
                Love,
                <br>
                <span class="brandName">[Brand name]</span>
            </p>
            <p class="font-16 fw-normal text-white text-start mt-3">
                    PS: Click <a href="https://www.instagram.com/the_celestial_connection" target="_blank" class="text-decoration-none fw-bold">here</a> to follow us on Instagram for daily inspiration
            </p>
        </div>
    </div>

    <!-- Chris -->
    <div class="d-none" id="Chris">
        <div class="">
            <div class="d-flex justify-content-start align-items-center">
                <img src="/landers/sets/brandface/blank.png" class="img-fluid brandImg">
                <img src="/landers/sets/brandlogo/blank.png" class="img-fluid brandLogo">
                <h3 class="times fw-normal text-white text-start mb-4 pb-0 px-2 " style="margin-left: 20px;" >
                    I am deeply touched by your trust, <span class="configName">[Name]</span>,
                </h3>
            </div>
      
            <p class="font-16 fw-normal text-white text-start">
                I will get to work for you immediately! In the next few hours you will receive your gift: Free Psychic Reading from <span class="brandName">[Brand name]</span>
                <br><br>
                To ensure you receive my free gift, please follow the steps below:
            </p>
            <br>
            <ul class="text-start text-white mb-3 mt-3">
                <li>Open your inbox.</li>
                <li>Confirm your email address with the confirmation email I just sent you.</li>
                <li>Receive your Gift: <span class="configProductName">[ProductName]</span></li>
                <li>Stay updated with my emails for insights into your astrological path and future.</li>
            </ul>
            <br>
            <p class="font-16 fw-normal text-white text-start">
                Keep an eye on your inbox. I am sure you will like your Free Psychic Reading from <span class="brandName">[Brand name]</span> very much.
                <br><br>
                Warm regards,
                <br>
                <span class="brandName">[Brand name]</span>
            </p>
            <p class="font-16 fw-normal text-white text-start mt-3">
                    PS: Click <a href="https://www.instagram.com/the_celestial_connection" target="_blank" class="text-decoration-none fw-bold">here</a> to follow us on Instagram for daily inspiration
            </p>
        </div>
    </div>

</div>

<div class="d-none" id="defaultThankYouPage">
    <div class="">
        <div class="">
            <div class="d-flex justify-content-start align-items-center">
                <h3 class="times fw-normal text-white text-center mb-4 pb-0 px-2 ">
                    Your trust touches me deeply <span class="configName">[Name]</span>,
                </h3>
            </div>
            <p class="font-16 fw-normal text-white text-start">
                I will immediately get work for you! In the next few hours you will receive my free gift as promised, in your inbox.
                <br><br>
                First I will send you an email just to confirm I have to right email address. Please confirm your email address according to the instructions in this email. It might take up to 24 hours to prepare your gift.
                <br><br>
                To make sure you receive my free gift please follow the steps below!
            </p>
            <ul class="text-start text-white mb-3 mt-3">
                <li>Open your inbox</li>
                <li>Confirm your email address</li>
                <li>Receive your free gift</li>
                <li>Follow me on social media for more gifts</li>
            </ul>
            <p class="font-16 fw-normal text-white text-start">
                Please keep an eye on your inbox. I’m sure you will love your gift.
                <br><br>
                Love,
            </p>
            <p class="font-16 fw-normal text-white text-start mt-3">
                    PS: Click <a href="https://www.instagram.com/the_celestial_connection" target="_blank" class="text-decoration-none fw-bold">here</a> to follow us on Instagram for daily inspiration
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
