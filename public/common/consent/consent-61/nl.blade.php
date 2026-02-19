<style>
  .content-manager-step p {
    font-size: 14px !important;
    color: #000;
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
  }

  .isAccept:hover {
    background: linear-gradient(180deg, rgb(38 134 42) 0%, rgb(76 175 80) 121.79%);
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
                  Wilt u een GRATIS gepersonaliseerde reading*?
                </h3>
                <ul class="list-unstyled list-inline ms-0 my-3">
                  <li class="list-inline-item my-3 mb-md-0">
                    <a href="javascript:void(0);" class="{{$buttonClasses}} isAccept" data-value="accept">
                      Ja
                    </a>
                  </li>
                  <li class="list-inline-item">
                    <a href="javascript:void(0);" class="{{$buttonClasses}} isAccept red_btn" data-value="denied">
                      Nee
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
        *AstroVeo verbindt bezoekers met externe dienstverleners en kan ook eigen producten en diensten aanbieden.
        <br>
        Door ja te selecteren kunt u uw gepersonaliseerde reading en aanbiedingen van AstroVeo of externe partners ontvangen. U kunt zich op elk moment uitschrijven.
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