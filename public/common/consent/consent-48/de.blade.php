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
    Sie können den Erhalt von E-Mails von uns jederzeit abbestellen.
  </h6>
  <p class="text-white text-center">
    Wenn Sie fortfahren, stimmen Sie den <a href="javascript:void(0)" class="text-decoration-none text-decoration-underline fw-bold terms-consent">Allgemeinen Geschäftsbedingungen</a> und der <a href="javascript:void(0)" class="text-decoration-none text-decoration-underline fw-bold privacy-consent">Datenschutzrichtlinie</a> zu. Ich bestätige, dass ich meine persönliche Auswertung und Angebote von relevanten Partnern erhalten werde.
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