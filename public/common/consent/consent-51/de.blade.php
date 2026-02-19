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

<input name="accept_terms" type="hidden" id="accept_terms" value="denied">
<input name="consent_type" type="hidden" value="normal">

<div class="content-manager-step text-center mt-3 mb-3">
  <p class="text-white text-center">
    Wenn Sie fortfahren, stimmen Sie den <a href="javascript:void(0)" class="text-decoration-none text-decoration-underline fw-bold terms-consent">Allgemeinen Geschäftsbedingungen</a> und der <a href="javascript:void(0)" class="text-decoration-none text-decoration-underline fw-bold privacy-consent">Datenschutzerklärung</a> zu. Ich bestätige, dass ich meine personalisierte Lesung und Angebote von den entsprechenden Partnern erhalten werde. Sie können den E-Mail-Kommunikationen von uns jederzeit widersprechen.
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