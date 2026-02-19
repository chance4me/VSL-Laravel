<style>
  .content-manager-step p {
    font-size: 14px !important;
  }

  .email-disclaimer-fixed {
    position: fixed;
    bottom: 0;
    left: 0;
    right: 0;
    background-color: #f1b796;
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
  .emailButtonClick {
    padding: 5px 5px !important;
  }
  .fs-18{
    font-size: 18px;
  }

  @media screen and (max-width: 768px) {
    .content-manager-step p {
      font-size: 12px !important;
    } 
    .email-disclaimer-fixed {
      margin-left: 10px;
      margin-right: 10px;
    }
    .fs-18{
    font-size: 16px;
  }
}
</style>

<input name="accept_terms" type="hidden" id="accept_terms" value="denied">
<input name="consent_type" type="hidden" value="normal">

<div class="email-disclaimer-fixed content-manager-step text-center py-3">
  <h6 class="fs-18 mb-2 text-white text-center">
    Puedes darte de baja de nuestras comunicaciones por correo electrónico en cualquier momento.
  </h6>
  <p class="text-white text-center">
    Al ingresar tu correo electrónico, aceptas los <a href="javascript:void(0)" class="text-decoration-none text-decoration-underline fw-bold terms-consent">Términos y condiciones</a> y la <a href="javascript:void(0)"  class="text-decoration-none text-decoration-underline fw-bold privacy-consent">Política de Privacidad</a>. Confirmo que recibiré mi lectura personalizada y ofertas o actualizaciones adicionales de los socios de este sitio web.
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