<style>
  .content-manager-step p {
    font-size: 14px !important;
  }

  .f-20{
    font-size: 20px;
  }

  @media screen and (max-width: 768px) {
    .content-manager-step p {
      font-size: 12px !important;
    } 
    
    .f-20{
      font-size: 16px;
    }
  }

</style>

<div class="step_8 gtm-screen-email content-manager-step consent-2 text-center mx-3 mb-3 d-none">
  <p class="text-white text-center">
    *AstroVeo verbindet Besucher mit Drittanbietern von Dienstleistungen und kann auch eigene Produkte und Dienstleistungen anbieten.
    <br>
    Durch das Fortfahren können Sie Ihre personalisierte Auswertung sowie Angebote von AstroVeo oder Drittpartnern erhalten. Sie können sich jederzeit abmelden.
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