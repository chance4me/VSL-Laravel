<style>
  .content-manager-step p {
    font-size: 14px !important;
    color: #fff;
  }
  .f-20 {
    font-size: 20px;
  }

  .red_btn {
    width: 200px !important;
  }
  .isAccept {
    background: linear-gradient(180deg, rgb(76 175 80) 0%, rgb(38 134 42) 121.79%);
    animation: none;
    color: #ffffff !important;
  }
  .isAccept:hover {
    background: linear-gradient(180deg, rgb(38 134 42) 0%, rgb(76 175 80) 121.79%);
    color: #ffffff !important;
  }
  .red_btn {
    background: linear-gradient(rgb(238, 27, 47) 0%, rgb(182, 4, 22) 121.79%);
  }
  .red_btn:hover {
    background: linear-gradient(rgb(182, 4, 22) 0%, rgb(238, 27, 47) 121.79%);
  }
  .list-unstyled li {
  display: block;
}

  @media screen and (max-width: 768px) {
    .f-20 {
      font-size: 16px;
    }
    .content-manager-step p {
      font-size: 12px !important;
    }
  }
</style>

<input name="accept_terms" type="hidden" id="accept_terms" value="denied">
<input name="consent_type" type="hidden" value="normal">

<div class="content-manager-step content-2 step-spacing">
  <div class="step-email-box">
      <div class="row justify-content-center">
          <div class="col-12">
            <div class="text-center">
              <div class="col-12 text-center">
                <h3 class="style_title_h1__drby6 style_birthtime__title__rMlTw step_title my-4">
                  Do you want a FREE Personalized Reading*?
                </h3>
                <ul class="list-unstyled list-inline ms-0 my-3">
                  <li class="list-inline-item my-3 mb-md-0">
                    <a href="javascript:void(0);" class="{{$buttonClasses}} isAccept" data-value="accept">
                      Yes
                    </a>
                  </li>
                  <li class="list-inline-item">
                    <a href="javascript:void(0);" class="{{$buttonClasses}} isAccept red_btn" data-value="denied">
                      No
                    </a>
                  </li>
                </ul>
              </div>
            </div>
          </div>
      </div>
  </div>
  <div>
    <p class="text-center">
        *AstroVeo connects visitors with third-party service providers and may also offer its own products and services.
        <br>
        By selecting yes, you may receive your personalized reading and offers from AstroVeo or third-party partners. You can unsubscribe at any time.
    </p>
  </div>
</div>

<script>
  $('.privacy-consent').on('click', function() {
    $('#privacy-consent-modal').modal('show');
  });

  $('.terms-consent').on('click', function() {
    $('#terms-consent-modal').modal('show');
  });

   var isConsentStep56 = true;
</script>