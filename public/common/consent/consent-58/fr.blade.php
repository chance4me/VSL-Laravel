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
    *AstroVeo met en relation les visiteurs avec des prestataires de services tiers et peut également proposer ses propres produits et services.
    <br>
    En continuant, vous pouvez recevoir votre lecture personnalisée ainsi que des offres d’AstroVeo ou de partenaires tiers. Vous pouvez vous désinscrire à tout moment.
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