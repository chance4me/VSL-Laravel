<style>
  .content-manager-step p {
    font-size: 14px !important;
  }

  @media screen and (max-width: 768px) {
    .content-manager-step p {
      font-size: 12px !important;
    } 
  }
</style>

<input name="accept_terms" type="hidden" id="accept_terms" value="denied">

<div class="content-manager-step text-center mx-0 mx-md-5 px-0 px-md-5 mt-3">
  <p class="text-white text-center">
    Durch die Auswahl von "Holen Sie sich Ihre kostenlose persönliche Lesung”, erklärst du dich damit einverstanden, E-Mails von unseren Astrologie-Partnern zu erhalten. Du kannst dich jederzeit abmelden. Sieh dir unsere <a href="javascript:void(0)" class="text-decoration-none text-decoration-underline fw-bold privacy-consent">Datenschutzrichtlinie an</a>.
  </p>
</div>

<script>
    $('.privacy-consent').on('click',function(){
      $('#privacy-consent-modal').modal('show');
    });

    var now = new Date();
    var dateTimeString = now.toISOString().slice(0, 19).replace("T", " ");
    $("#accept_terms").val(dateTimeString );
</script>