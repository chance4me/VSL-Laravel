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
    .content-manager-step{
      margin-left: 100px !important;
      margin-right: 100px !important;
    }
  }

  @media screen and (max-width: 500px) {
    .content-manager-step{
      margin-left: 40px !important;
      margin-right: 40px !important;
    }
  }
</style>


<div class="step_8 gtm-screen-email content-manager-step text-center mx-0 mx-md-5 px-0 px-md-5 mt-3 mb-3 d-none">
  <h6 class="f-20 text-white text-center mb-2">
    Vous pouvez vous désinscrire des communications par e-mail de notre part à tout moment.
</h6>
  <p class="text-white text-center">
    En continuant, vous acceptez les <a href="javascript:void(0)" class="text-decoration-none text-decoration-underline fw-bold terms-consent">Conditions générales</a> et la <a href="javascript:void(0)" class="text-decoration-none text-decoration-underline fw-bold privacy-consent">Politique de confidentialité</a>. Je confirme que je recevrai ma lecture personnalisée et des offres de la part des partenaires concernés.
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