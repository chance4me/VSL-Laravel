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

    .brandImg2 {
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

    .w150 {
        width: 150%;
        margin-top: 400px;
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
    .font28 {
        font-size: 28px;
    }
    @media (max-width: 768px) {
        .confirm_req_div .confirm_req_title{font-size: 22px;}
        .confirm_req_div .req_box{min-height: 70px;margin-bottom: 10px;padding: 10px 40px 10px 60px;}
        .w150 {
            width: 100% !important;
            margin-top: -200px;
        }
        .disclaimer_cnt {
            padding-top: 400px;
        }
        .font36 {
            font-size: 24px;
        }
        .font28 {
            font-size: 22px;
        }
    }
    @media screen and (min-width: 1920px) {
        .w150 {
            width: 150%;
            margin-top: 0;
        }
    }
</style>
<div class="d-none" id="dynamicThankYouPage">
    <div class="" id="default">
        <div class="d-flex justify-content-start align-items-center name">
            <img class="img-fluid brandImg2" src="https://dev.lydia-astro.com/landers/landingpages/800001/assets/images/christin.png" alt="christin" title="christin">
            <h3 class="times fw-normal text-white text-center mb-4 pb-0 px-2 mt-5">
                Dear <span class="configName">[Name]</span>,
            </h3>
        </div>
        <p class="fw-normal text-white text-start">
            <span class="font28"><b><span id="selected-first-name">[first name]</span>, Your free psychic reading is waiting for you in your email inbox!</b></span>
            <br>
            <br>
            <b>…And since your concern is <span id="selected-concern">[concern]</span></b> I have another <b>Immediate Help</b> for you: Your <span id="selected-product-name" class="text-capitalize fw-bold">[product_name]</span> for only <b>£ 0.99!</b>
            <br>
            <br>
            <a href="#" class="continue_btn purchase-now font-18 text-decoration-none text-center d-inline-block w-100 continue_btn-border px-lg-2 px-xxl-3  text-white"><b>Purchase Now</b></a>
        </p>
        <p class="font-16 fw-normal text-white text-start mt-3">
            PS: Click <a href="https://www.instagram.com/the_celestial_connection" target="_blank" class="text-decoration-none fw-bold">here</a> to follow us on Instagram for daily inspiration
        </p>
    </div>
</div>

{!! $script ?? '' !!}
