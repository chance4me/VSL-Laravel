<style>
    li {
        position: relative;
        text-align: left;
        padding-left: 12px;
    }

    .p-5 {
        padding-top: 5px !important;
    }

    #default li:before, #defaultThankYouPage li:before, .commonBullets li:before {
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

    #Seraphine .bottom-image {
        width: 400px;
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

    #Thalia p, #Thalia li{
        font-size: 14px;
        margin-top: 10px;
    }
    .mobileFirst #Thalia li:before{
        top: 6px;
    }
    #Thalia img{
        width: 130px;
    }
    .mobileFirst #Thalia p:first-of-type {
        margin-top: 0px;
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
    <div class="row justify-content-center mx-0 w-100 d-none" id="default">
        <div class="col-12 col-md-6 col-xxl-7">
            <div class="d-flex justify-content-start align-items-center">
                <img src="/landers/sets/brandface/blank.png" class="img-fluid brandImg">
                <img src="/landers/sets/brandlogo/blank.png" class="img-fluid brandLogo">
                <h3 class="times fw-normal text-white text-start mb-4 pb-0 px-2 " style="margin-left: 20px;" >
                    Your trust touches <span class="multi_me">me</span> deeply <span class="configName">[Name]</span>,
                </h3>
            </div>
      
            <p class="font-16 fw-normal text-white text-start">
                <span class="multi_i">I</span> will immediately get to work for you! In the next few hours you will receive<span class="multi_lang"> my </span> gift:
                <span class="configProductName">[ProductName]</span>.
                <br><br>
                To make sure you receive <span class="multi_lang">my</span> free gift please follow the steps below :
            </p>
            <br>
            <ul class="text-start text-white mb-3 mt-3">
                <li>Open your inbox</li>
                <li>Confirm your email address in the validation email <span class="multi_ive">I’ve</span> just sent</li>
                <li>Receive your gift: <span class="configProductName">[ProductName]</span></li>
                <li>Make sure to check your spam folder as emails sometimes get lost there</li>
            </ul>
            <br>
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

    <!-- Serena -->
    <div class="row justify-content-center mx-0 w-100 commonBullets d-none" id="Serena">
        <div class="col-12 col-md-6 col-xxl-7">
            <div class="d-flex justify-content-start align-items-center">
                <img src="/landers/sets/brandface/blank.png" class="img-fluid brandImg">
                <img src="/landers/sets/brandlogo/blank.png" class="img-fluid brandLogo">
                <h3 class="times fw-normal text-white text-start mb-4 pb-0 px-2 " style="margin-left: 20px;" >
                    Your trust touches <span class="multi_me">me</span> deeply <span class="configName">[Name]</span>,
                </h3>
            </div>
      
            <p class="font-16 fw-normal text-white text-start">
                I'd like to offer you <span class="configProductName">[ProductName]</span>, but first I will send you an email just to confirm I have to right email address.
                <br><br>
                Please confirm your email address according to the instructions in this email.
                <br><br>
                To make sure you receive my free gift please follow the steps below!
            </p>
            <br>
            <ul class="text-start text-white mb-3 mt-3">
                <li>Open your inbox</li>
                <li>Confirm your email address</li>
                <li>Receive your free gift: <span class="configProductName">[ProductName]</span></li>
                <li>Follow me on social media for more gifts</li>
            </ul>
            <br>
            <p class="font-16 fw-normal text-white text-start">
                Please keep an eye on your inbox. I’m looking forward to talk to you.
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

    <!-- Astronet -->
    <div class="row justify-content-center mx-0 w-100 commonBullets d-none" id="Astronet">
        <div class="col-12 col-md-6 col-xxl-7">
            <div class="d-flex justify-content-start">
                <h3 class="times fw-normal text-white text-start mb-4 pb-0">
                    Your trust touches <span class="multi_me">me</span> deeply <span class="configName">[Name]</span>,
                </h3>
            </div>
      
            <p class="font-16 fw-normal text-white text-start">
                I will immediately get work for you! In the next few hours we will reach out to you.
                <br><br>
                First we will send you an email just to confirm I have to right email address. Please confirm your email address according to the instructions in this email. 
                <br><br>
                To make sure you receive our email free gift please follow the steps below!
            </p>
            <br>
            <ul class="text-start text-white mb-3 mt-3">
                <li>Open your inbox</li>
                <li>Confirm your email address</li>
                <li>Receive your free gift</li>
            </ul>
            <br>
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

    <!-- Lydia -->
    <div class="row justify-content-center mx-0 w-100 d-none" id="Lydia">
        <div class="col-12 col-md-10 col-xxl-9">
            <div class="d-flex justify-content-start align-items-center">
                <img src="/landers/sets/brandface/blank.png" class="img-fluid brandImg">
                <img src="/landers/sets/brandlogo/blank.png" class="img-fluid brandLogo">
                <h3 class="times fw-normal text-white text-start mb-4 pb-0 px-2 " style="margin-left: 20px;" >
                    Your trust touches <span class="multi_me">me</span> deeply <span class="configName">[Name]</span>,
                </h3>
            </div>
      
            <p class="font-16 fw-normal text-white text-start">
                I wil immediately get to work you and start preparing your astrology reading, however as you can imagine I get a lot of requests everyday
                <br><br>
                To make sure you receive your astrology reading please follow the steps below:
            </p>

              <ul class="text-start text-white mb-3 mt-3">
                  <li style="padding-left: 0px !important;"><b class="mr-30">1. </b>Go to your inbox</li>
                  <li style="padding-left: 0px !important;"><b class="mr-30">2. </b>Go the primary inbox, promotional tab or the spam folder</li>
                  <li style="padding-left: 0px !important;"><b class="mr-30">3. </b>Open the email with the subject "I've received your request <span class="configName">[Name]</span></li>
                  <li style="padding-left: 0px !important;"><b class="mr-30">4. </b>Click on the confirmation link</li>
                  <li style="padding-left: 0px !important;"><b class="mr-30">5. </b>Whitelist my email address info@mail.lydia-astro.com. <a href="https://shop.lydia-astro.com/instruction/en/whitelist-instruction" class="whitelist-link fw-normal">Follow the instructions to whitelist an email address here.</a></li>
                  <li style="padding-left: 0px !important;"><b class="mr-30">6. </b>Star my email</li>
              </ul>


            <p class="font-16 fw-normal text-white text-start mt-3">
                Following these steps, you will be able to receive messages from me. It is recommended to regularly check for messages from me, as they contain important information.
                <br><br>
                Please keep an eye on your inbox. <span class="multi_iam">I’m</span> sure you will love <span class="configProductName">[ProductName]</span>.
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
    <div class="row justify-content-center mx-0 w-100 commonBullets d-none" id="Chris">
        <div class="col-12 col-md-6 col-xxl-7">
            <div class="d-flex justify-content-start align-items-center">
                <img src="/landers/sets/brandface/blank.png" class="img-fluid brandImg">
                <img src="/landers/sets/brandlogo/blank.png" class="img-fluid brandLogo">
                <h3 class="times fw-normal text-white text-start mb-4 pb-0 px-2 " style="margin-left: 20px;" >
                    I am deeply touched by your trust, <span class="configName">[Name]</span>,
                </h3>
            </div>
      
            <p class="font-16 fw-normal text-white text-start">
                I will get to work for you immediately! In the next few hours you will receive your gift: <span class="configProductName">[ProductName]</span>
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
                Keep an eye on your inbox. I am sure you will like your <span class="configProductName">[ProductName]</span> very much.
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

    <!-- Thalia -->
    <div class="row justify-content-center mx-0 w-100 commonBullets d-none" id="Thalia">
        <div class="col-12 col-md-6 col-xxl-7">
        
            <div class="d-flex justify-content-start align-items-center">
                <img src="/landers/sets/brandface/Thalia.webp" class="img-fluid">    
                <h3 class="times fw-normal text-white text-start ms-3">
                    Your trust touches me deeply <span class="configName">[Name]</span>,
                </h3>
            </div>

            <p class="font-16 fw-normal text-white text-start mt-2 mt-md-3">
                I will immediately get work for you! In the next few hours you will receive my free gift as promised, in your inbox.
            </p>
            <p class="font-16 fw-normal text-white text-start mt-2 mt-md-3">
                First I will send you an email just to confirm I have to right email address. Please confirm your email address according to the instructions in this email. It might take up to 24 hours to prepare your gift.
            </p>
            <p class="font-16 fw-normal text-white text-start mt-2 mt-md-3">
                To make sure you receive my free gift please follow the steps below!
            </p>
            <ul class="text-start text-white mt-2 mt-md-3">
                <li>Open your inbox</li>
                <li>Confirm your email address</li>
                <li>Receive your free gift</li>
                <li>Follow me on social media for more gifts</li>
            </ul>
            <p class="font-16 fw-normal text-white text-start mt-2 mt-md-3">
                Please keep an eye on your inbox. I’m sure you will love your gift.
            </p>
            <p class="font-16 fw-normal text-white text-start mt-2 mt-md-3">
                Love,<br>
                <span class="brandName fw-bold">[Brand name]</span>
            </p>
            <p class="font-16 fw-normal text-white text-start mt-3">
                    PS: Click <a href="https://www.instagram.com/the_celestial_connection" target="_blank" class="text-decoration-none fw-bold">here</a> to follow us on Instagram for daily inspiration
            </p>
        </div>
    </div>

    <!-- Athena -->
    <div class="row justify-content-center mx-0 w-100 commonBullets d-none" id="Athena">
        <div class="col-12 col-md-6 col-xxl-7">
            <div class="d-flex justify-content-start align-items-center">
                <img src="/landers/sets/brandface/blank.png" class="img-fluid brandImg">
                <img src="/landers/sets/brandlogo/blank.png" class="img-fluid brandLogo">
                <h3 class="times fw-normal text-white text-start mb-4 pb-0 px-2 " style="margin-left: 20px;" >
                    Your trust touches <span class="multi_me">me</span> deeply <span class="configName">[Name]</span>,
                </h3>
            </div>
      
            <p class="font-16 fw-normal text-white text-start">
                I'd like to offer you <span class="configProductName">[ProductName]</span>, but first I will send you an email just to confirm I have to right email address.
                <br><br>
                Please confirm your email address according to the instructions in this email.
                <br><br>
                To make sure you receive my free gift please follow the steps below!
            </p>
            <br>
            <ul class="text-start text-white mb-3 mt-3">
                <li>Open your inbox</li>
                <li>Confirm your email address</li>
                <li>Receive your free gift: <span class="configProductName">[ProductName]</span></li>
                <li>Follow me on social media for more gifts</li>
            </ul>
            <br>
            <p class="font-16 fw-normal text-white text-start">
                Please keep an eye on your inbox. I’m looking forward to talk to you.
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
    
    <!-- Seraphine -->
    <div class="row justify-content-center mx-0 w-100 commonBullets d-none" id="Seraphine">
        <div class="col-12 col-md-6 col-xxl-7">
            <div class="d-flex justify-content-start align-items-center">
                <h3 class="times fw-normal text-white text-start mb-4 pb-0">
                    Your trust touches <span class="multi_me">me</span> deeply <span class="configName">[Name]</span>,
                </h3>
            </div>
      
            <p class="font-16 fw-normal text-white text-start">
                <span class="multi_i">I</span> will immediately get to work for you! In the next few hours you will receive<span class="multi_lang"> my </span> gift: <b class="zodiacSign">Aries</b>
                <span class="configProductName">[ProductName]</span><b> {{date('F', strtotime('first day of next month')) .' '.date('Y') }}</b>.
                <br><br>
                To make sure you receive <span class="multi_lang">my</span> free gift please follow the steps below:
            </p>
            <br>
            <ul class="text-start text-white mb-3 mt-3">
                <li>Open your inbox</li>
                <li>Confirm your email address in the validation email <span class="multi_ive">I’ve</span> just sent</li>
                <li>Receive your gift: <b class="zodiacSign">Aries</b>
                <span class="configProductName">[ProductName]</span><b> {{date('F', strtotime('first day of next month')) .' '.date('Y') }}</b></li>
                <li>Make sure to check your spam folder as emails sometimes get lost there</li>
            </ul>
            <br>
            <p class="font-16 fw-normal text-white text-start">
                Please keep an eye on your inbox. <span class="multi_iam">I’m</span> sure you will love <b class="zodiacSign">Aries</b>
                <span class="configProductName">[ProductName]</span><b> {{date('F', strtotime('first day of next month')) .' '.date('Y') }}</b>.
                <br><br>
                Love,
                <br><br>
                <img src="/landers/sets/brandface/seraphine-2.png" class="img-fluid bottom-image">
                <br><br>
            </p>
            <p class="font-16 fw-normal text-white text-start mt-3">
                    PS: Click <a href="https://www.instagram.com/the_celestial_connection" target="_blank" class="text-decoration-none fw-bold">here</a> to follow us on Instagram for daily inspiration
            </p>
        </div>
    </div>

</div>

<div class="container d-none" id="defaultThankYouPage">
    <div class="row justify-content-center mx-0 w-100">
        <div class="col-12 col-md-6 col-xxl-7">
            <div class="justify-content-start align-items-start text-align-left">
                <h3 class="times fw-normal text-white text-start mb-4 pb-0">
                    Your trust touches me deeply <span class="configName">[Name]</span>,
                </h3>
            </div>
            <p class="font-16 fw-normal text-white text-start">
                I will immediately get work for you! In the next few hours you will receive my free gift as promised, in your inbox.
               <br><br>
               First I will send you an email just to confirm I have to right email address. Please confirm your email address according to the instructions in this email. It might take up to 24 hours to prepare your gift.
               <br><br>
               To make sure you receive my free gift please follow the steps below!
               <br>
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

@include("landers.landingpages.thankyou.en.secondary-buyer-2")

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
