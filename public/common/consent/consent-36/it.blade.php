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
  <p class="text-center">
    Selezionando "RICEVI LA TUA LETTURA GRATUITA", accetti di ricevere e-mail dai nostri partner di astrologia. Puoi annullare l'iscrizione in qualsiasi momento. Consulta la nostra <a href="javascript:void(0)" class="text-decoration-none text-decoration-underline fw-bold privacy-consent">informativa sulla privacy</a>.
  </p>
</div>

<script type="text/javascript">
    $('.privacy-consent').on('click',function(){
        $('#privacy-consent-modal').modal('show');
    });

    var now = new Date();
    var dateTimeString = now.toISOString().slice(0, 19).replace("T", " ");
    $("#accept_terms").val(dateTimeString );
</script>