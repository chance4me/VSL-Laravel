<style>
  .content-manager-step p {
    font-size: 14px !important;
    color: #000;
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
  <p class="text-center">
    *AstroVeo mette in contatto i visitatori con fornitori di servizi di terze parti e può anche offrire i propri prodotti e servizi.
    <br>
    Proseguendo, potresti ricevere la tua lettura personalizzata e offerte da AstroVeo o da partner terzi. Puoi annullare l’iscrizione in qualsiasi momento.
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