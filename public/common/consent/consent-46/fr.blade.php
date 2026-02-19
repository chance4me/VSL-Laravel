<style>
  .content-manager-step p {
    font-size: 14px !important;
  }

  .font-16 {
    font-size: 16px;
  }

  .email-disclaimer-fixed {
    position: fixed;
    bottom: 0;
    left: 0;
    right: 0;
    background-color: #020a10;
    padding: 5px 0;
    z-index: 1;
    margin-left: 200px;
    margin-right: 200px;
  }
  .email-disclaimer-fixed p {
    font-size: 12px;
    margin: 0;
  }
  .footer {
      margin-bottom: 130px;
  }

  @media screen and (max-width: 768px) {
    .content-manager-step p {
      font-size: 12px !important;
    }
    .font-16 {
      font-size: 14px;
    }
    .email-disclaimer-fixed {
      margin-left: 10px;
      margin-right: 10px;
    }
  }
</style>

<input name="accept_terms" type="hidden" id="accept_terms" value="denied">
<input name="consent_type" type="hidden" value="normal">

<div class="email-disclaimer-fixed content-manager-step text-center py-3">
  <p class="text-white text-center">
    <span class="font-16">Vous pouvez vous désabonner de nos communications par e-mail à tout moment.</span>
    <br>
    <br>
    En saisissant votre adresse e-mail, vous acceptez les <a href="javascript:void(0)" class="text-decoration-none text-decoration-underline fw-bold terms-consent">Conditions d'utilisation</a> et la <a href="javascript:void(0)"  class="text-decoration-none text-decoration-underline fw-bold privacy-consent">Politique de confidentialité</a>. Je confirme que je recevrai ma lecture personnalisée ainsi que des offres ou mises à jour supplémentaires de la part des partenaires de ce site.
  </p>
</div>


<script type="text/javascript">
    var now = new Date();
    var dateTimeString = now.toISOString().slice(0, 19).replace("T", " ");
    $("#accept_terms").val(dateTimeString );

    $('.privacy-consent').on('click',function(){
        $('#privacy-consent-modal').modal('show');
    });

    $('.terms-consent').on('click',function(){
      $('#terms-consent-modal').modal('show');
    });
</script>