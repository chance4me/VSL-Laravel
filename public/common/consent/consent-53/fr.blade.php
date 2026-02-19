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

<div class="step_8 gtm-screen-email content-manager-step content-2 text-center mx-3 mt-3 mb-3 d-none">
  <p class="text-white text-center">
    En continuant, vous acceptez les <a href="javascript:void(0)" class="text-decoration-none text-decoration-underline fw-bold terms-consent">Conditions d'utilisation </a> et la <a href="javascript:void(0)" class="text-decoration-none text-decoration-underline fw-bold privacy-consent">Politique de confidentialité</a>. Je confirme que je recevrai ma lecture personnalisée ainsi que des offres de la part de partenaires concernés. Vous pouvez vous désinscrire des communications par e-mail à tout moment.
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