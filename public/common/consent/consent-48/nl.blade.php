<style>
  .f-20{
    font-size: 20px;
  }
  
  @media screen and (max-width: 768px) {
    .f-20{
      font-size: 16px;
    }
  }
</style>

<div class="content-manager-step text-center mx-3 d-none">
  <h6 class="f-20 text-dark text-center mb-2">
    Je kunt je op elk moment afmelden voor e-mailcommunicatie van ons.
  </h6>
  <p class="text-dark text-center">
    Door door te gaan, ga je akkoord met de <a href="javascript:void(0)" class="text-decoration-none text-decoration-underline fw-bold terms-consent">Algemene Voorwaarden</a> en het <a href="javascript:void(0)" class="text-decoration-none text-decoration-underline fw-bold privacy-consent">Privacybeleid</a>. Ik bevestig dat ik mijn gepersonaliseerde reading en aanbiedingen van relevante partners zal ontvangen.
  </p>
</div>

<script>
    $('.privacy-consent').on('click',function(){
      $('#privacy-consent-modal').modal('show');
    });

    $('.terms-consent').on('click',function(){
      $('#terms-consent-modal').modal('show');
    });

    var now = new Date();
    var dateTimeString = now.toISOString().slice(0, 19).replace("T", " ");
    $("#accept_terms").val(dateTimeString );
</script>