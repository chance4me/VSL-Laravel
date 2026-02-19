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


<div class="step_8 gtm-screen-email content-manager-step text-center mx-0 mx-md-5 px-0 px-md-5 mt-3 mb-3 d-none">
  <h6 class="f-20 text-dark text-center mb-2">
    Puede darse de baja de nuestras comunicaciones por correo electrónico en cualquier momento.
  </h6>
  <p class="text-dark text-center">
    Al continuar, acepta los <a href="javascript:void(0)" class="text-decoration-none text-decoration-underline fw-bold terms-consent">Términos y Condiciones</a> y la <a href="javascript:void(0)"  class="text-decoration-none text-decoration-underline fw-bold privacy-consent">Política de Privacidad.</a> Confirmo que recibiré mi lectura personalizada y ofertas de los socios correspondientes.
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