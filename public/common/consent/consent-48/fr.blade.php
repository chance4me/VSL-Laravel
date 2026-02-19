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
  <h6 class="f-20 text-white text-center mb-2">
    Vous pouvez vous désinscrire de nos communications par e-mail à tout moment.
  </h6>
  <p class="text-white text-center">
    En continuant, vous acceptez les <a href="javascript:void(0)" class="text-decoration-none text-decoration-underline fw-bold terms-consent">Conditions D'utilisation </a> et la <a href="javascript:void(0)" class="text-decoration-none text-decoration-underline fw-bold privacy-consent">Politique de Confidentialité</a>. Je confirme que je recevrai ma lecture personnalisée et des offres de partenaires pertinents.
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