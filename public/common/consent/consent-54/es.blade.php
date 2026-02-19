<style>
  .content-manager-step p {
    font-size: 14px !important;
    color: #fff;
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

<input name="accept_terms" type="hidden" id="accept_terms" value="denied">
<input name="consent_type" type="hidden" value="normal">
<div class="content-manager-step content-2 text-center mx-3 mt-3 mb-3">
  <p class="text-center">
    Al continuar, aceptas los <a href="javascript:void(0)" class="text-decoration-none text-decoration-underline fw-bold terms-consent">Términos y Condiciones</a> y la <a href="javascript:void(0)" class="text-decoration-none text-decoration-underline fw-bold privacy-consent">Política de Privacidad</a>. Confirmo que recibiré mi lectura personalizada y ofertas de los socios correspondientes. Puedes cancelar la suscripción a las comunicaciones por correo electrónico en cualquier momento.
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