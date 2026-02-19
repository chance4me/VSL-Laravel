<style>
    /* imp notice modal and idv styel 10/19/2024  */

.modal-backdrop{background-color: transparent;}
.imp_notice_modal.modal{
  background: rgb(32 29 82 / 71%);
  backdrop-filter: blur(3px);
}
.imp_notice_modal .modal-content .btn-close{
  background: transparent url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23fff'%3e%3cpath d='M.293.293a1 1 0 011.414 0L8 6.586 14.293.293a1 1 0 111.414 1.414L9.414 8l6.293 6.293a1 1 0 01-1.414 1.414L8 9.414l-6.293 6.293a1 1 0 01-1.414-1.414L6.586 8 .293 1.707a1 1 0 010-1.414z'/%3e%3c/svg%3e") center/1em auto no-repeat;
    right: 10px;
    top: 10px;
}

.imp_notice_modal .modal-header{border-bottom: none;}
.imp_notice_modal .modal-content{
    border: 2px solid #4556A6;
    background: rgba(26, 19, 71, 1);
    text-align: center;
}
.imp_notice_modal .modal-body{
  padding: 52px 18px 70px;
}
.imp_notice_modal .modal_heading{
  color: #fff;
  font-size: 22px;
  font-family: "Open Sans", sans-serif;
  font-weight: 600;
  text-transform: uppercase;
}
.imp_notice_modal p{
    color: #fff;
    font-size: 16px;
    font-style: normal;
    font-weight: 400;
    line-height: 26px;
    text-align: center;
    margin: 30px 100px 34px;
}

/********************* confirm_req_div*****************************************/

.cornfirm_new_div .div_header{margin-bottom: 30px;}
.cornfirm_new_div .div_header h3{font-size: 20px;}
.brandLogo {
    width: 145px;
    margin-left: 20px;
}
.confirm_req_div{padding: 0px 0px 100px;}
.confirm_req_div .confirm_req_title{
   /* font-family: 'Lato', sans-serif;*/
    text-align: center;
    font-weight: 700;
    font-size: 26px;
    line-height: normal;
    padding-bottom: 32px;
    color: #fff;
}
.confirm_req_div .req_box{
    display: flex;
    align-items: center;
    background: url(/landers/sets/brandlogo/req_box_white_bg.png) no-repeat;
    background-size: cover;
    padding: 30px 20px 30px 50px;
    text-align: left;
    min-height: 59px;
    background-position: center;
    height: 100%;
}
.confirm_req_div .number_title{
    position: relative;
    font-family: "Open Sans", sans-serif;
    font-size: 16px;
    font-weight: normal;
    z-index: 1;
    color: #fff;
}
.confirm_req_div .number_title:before{
    content: "";
    position: absolute;
    background-color: #4556a6;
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
    /*font-family: 'Lato', sans-serif;*/
    font-weight: normal;
    text-decoration: none;
}
.confirm_req_div .req_box .req_box_text{
    padding-left: 18px;
    font-family: "Philosopher", sans-serif;
    font-size: 14px;
    font-weight: normal;
    color: #000;
    line-height: 16px;
}
.cornfirm_div_bottom{
    border: 2px solid #4556A6;
    background: rgba(26, 19, 71, 0.706);
    border-radius: 20px;
    text-align: center;
    padding: 0px 30px 34px;
}
.cornfirm_div_bottom h6{
    font-size: 21px;
    font-weight: 700;
    color: #fff;
    padding: 0px 20px;
    width: max-content;
    margin: auto;
    margin-top: -14px;
    background: #201d52;
    backdrop-filter: blur(100px);
    margin-bottom: 12px;
}
.cornfirm_div_bottom p{
  color: #fff;
    font-size: 16px;
    font-style: normal;
    font-weight: 400;
    line-height: normal;
    text-align: center;
}

.new_design_thankyou p{
    color: #fff;
    font-size: 16px;
    font-style: normal;
    font-weight: 400;
}
.new_design_thankyou .thnku_main_title{
  color: #fff;
    font-size: 26px;
    font-weight: 700;
    font-family: "Open Sans", sans-serif;
    margin-bottom: 42px;
}
.new_design_thankyou ul{
  border-radius: 20px;
    border: 2px solid #4556A6;
    background: rgba(26, 19, 71, 0.706);
    padding: 20px 24px;
    margin: 24px 0px;
}
.new_design_thankyou ul li{
  color: #fff;
    font-size: 15px;
    font-style: normal;
    font-weight: 400;
    display: flex;
    align-items: center;
    
}
.new_design_thankyou ul li:not(:last-child){
  margin-bottom: 10px;
}
.new_design_thankyou ul li span{
    color: #fff;
    font-size: 15px;
    font-style: normal;
    font-weight: 400;
    background-color: #4556A6;
    width: 28px;
    height: 28px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    flex-shrink: 0;
    margin-right: 12px;
}
.new_design_thankyou .thankyou_sign{
  margin-top: 52px;
}

@media (max-width: 1610px){
  .new_design_thankyou .thnku_main_title{
    font-size: 26px;
    margin-bottom: 32px;
  }
  .new_design_thankyou ul li{font-size: 14px;}
  .new_design_thankyou ul li span{width: 24px;height: 24px;font-size: 14px;}
  .new_design_thankyou .thankyou_sign {margin-top: 42px;}
}
@media (max-width: 1450px){
  .confirm_req_div {padding: 20px 0px 80px;}
}

@media (max-width: 1450px){
  .confirm_req_div .confirm_req_title{font-size: 24px;}
  .confirm_req_div .req_box{padding: 20px 20px 20px 50px;}
}

@media (max-width: 1020px){
  .w-450{width: 100%;}
  .imp_notice_modal p{margin: 30px 50px 34px;}
  .imp_notice_modal .modal-body {padding: 32px 18px 60px;}
  .confirm_req_div .req_box {padding: 10px 10px 10px 40px;}
}

@media (max-width: 768px) {
    .w-450{width: 100%;}
    .confirm_req_div .confirm_req_title{font-size: 20px;}
    .confirm_req_div .req_box{min-height: 70px;margin-bottom: 10px;padding: 10px 40px 10px 60px;height: auto;}
    .cornfirm_new_div .div_header h3 {font-size: 15px;}
    .imp_notice_modal .modal-content .btn-close{background-size: 12px;height: 15px;width: 15px;}
    .imp_notice_modal .modal_heading{font-size: 20px;}
    .imp_notice_modal p {   margin: 20px 10px 24px}
    .imp_notice_modal .modal-body {padding: 22px 18px 50px;}
    .cornfirm_div_bottom{padding: 0px 16px 24px;}
    .cornfirm_div_bottom h6 {font-size: 20px;}
    .confirm_req_div {padding: 20px 0px 50px;}
    .cornfirm_div_bottom p {font-size: 14px;}
    .new_design_thankyou {text-align: center;}
    .new_design_thankyou ul{text-align: left;padding: 18px 16px;}
    .new_design_thankyou ul li{align-items: start;}
    .new_design_thankyou .thnku_main_title {font-size: 22px;}
}
</style>
<div class="mobileFirst d-none" id="dynamicThankYouPage">
    <div class="justify-content-center mx-0 w-100 d-none" id="default">
        <div class="cornfirm_new_div">
            <div class="container">
                <div class="div_header">
                    <div class="d-flex justify-content-start align-items-center">
                        <img src="/landers/sets/brandface/Christin.png" class="img-fluid brandImg">
                        <img src="/landers/sets/brandlogo/blank.png" class="img-fluid brandLogo ">
                    </div>
                </div>
                <div class="confirm_req_div">
                    <h6 class="confirm_req_title">There is still one step to finalize your request <span class="configName">[Name]</span>!</h6>
                    <div class="row">
                        <div class="col-12 col-md-4 px-md-0">
                        <div class="req_box">
                            <h3 class="number_title">1</h3>
                            <div class="req_box_text">
                            <a href="javascript:void(0);" class=" d-inline-block">Go to your inbox</a>
                            </div>
                        </div>
                        </div>
                        <div class="col-12 col-md-4 px-md-0">
                        <div class="req_box">
                            <h3 class="number_title">2</h3>
                            <div class="req_box_text">
                            <a href="javascript:void(0);" class="d-inline-block">Check your Primary inbox</a><br> or <a href="javascript:void(0);" class="d-inline-block">spam</a>
                            </div>
                        </div>
                        </div>
                        <div class="col-12 col-md-4 px-md-0">
                        <div class="req_box">
                            <h3 class="number_title">3</h3>
                            <div class="req_box_text">
                            Open my email and click on the confirmation link
                            </div>
                        </div>
                        </div>

                    </div>
                </div>
                <div class="cornfirm_div_bottom">
                    <h6>Did you know?</h6>
                    <p>If you find my email filtered in your spam, please move it to your primary inbox in order to make sure you will receive all my future communications.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="mobileFirst d-none" id="defaultThankYouPage">
    <div class="justify-content-center mx-0 w-100">
        <div class="col-12">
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


<!-- Modal -->
<div class="modal fade imp_notice_modal" id="imp_notice_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
       <h6 class="modal_heading">IMPORTANT NOTICE</h6>
       <p>To finalize your request, please check your inbox <span class="fw-bold">(or your spam)</span> and click in my email ton confirm.</p>
       <a href="javascript:void(0);" class="continue_btn font-18 text-decoration-none text-center d-inline-block text-white notice_cta">OK, I understand</a>
      </div>
      
    </div>
  </div>
</div>

@include("landers.landingpages.thankyou.en.secondary-buyer")

{!! $script ?? '' !!}
