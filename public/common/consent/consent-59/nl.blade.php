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


<div class="content-manager-step content-2 text-center mt-3 mb-3">
  <div class="col-12 text-center">
    <ul class="list-unstyled list-inline mt-2 ms-0">
      <li class="list-inline-item">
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

  <p class="text-center mt-1 mt-md-3">
    Door Ja te selecteren, gaat u akkoord met de <a href="javascript:void(0)" class="text-decoration-none terms-consent">Algemene Voorwaarden</a> en het <a href="javascript:void(0)" class="text-decoration-none privacy-consent">Privacybeleid</a>. Ik bevestig dat ik mijn gepersonaliseerde reading en aanbiedingen van de relevante partners zal ontvangen. U kunt zich op elk moment afmelden voor e-mailcommunicatie van ons.
  </p>
</div>

<script>
  $('.privacy-consent').on('click', function() {
    $('#privacy-consent-modal').modal('show');
  });

  $('.terms-consent').on('click', function() {
    $('#terms-consent-modal').modal('show');
  });

  var consentYesNoInEmailStep = true;
</script>