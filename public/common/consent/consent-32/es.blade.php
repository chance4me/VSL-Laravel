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
    Al hacer clic en “Obtener mi lectura”, aceptas recibir tu horóscopo gratuito y actualizaciones continuas por correo electrónico de nuestros socios de astrología. Puedes darte de baja en cualquier momento. Para más detalles, consulta nuestra <a href="javascript:void(0)" class="text-decoration-none text-decoration-underline fw-bold privacy-consent">Política de Privacidad</a>.
  </p>
</div>

<script>
    $('.privacy-consent').on('click',function(){
      $('#privacy-consent-modal').modal('show');
    });

    var now = new Date();
    var dateTimeString = now.toISOString().slice(0, 19).replace("T", " "); // Format: YYYY-MM-DD HH:MM:SS
    $("#accept_terms").val(dateTimeString );
</script>