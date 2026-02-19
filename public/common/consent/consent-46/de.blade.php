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
    background-color: #4f00ce;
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
    .gtm-screen-email .continue_btn {
      width: 100% !important;
  }
  }
</style>

<input name="accept_terms" type="hidden" id="accept_terms" value="denied">
<input name="consent_type" type="hidden" value="normal">

<div class="email-disclaimer-fixed content-manager-step text-center py-3">
  <p class="text-white text-center">
    <span class="font-16">Du kannst dich jederzeit von unserer E-Mail-Kommunikation abmelden.</span>
    <br>
    <br>
    Durch die Eingabe deiner E-Mail-Adresse stimmst du den <a href="javascript:void(0)" class="text-decoration-none text-decoration-underline fw-bold terms-consent">Geschäftsbedingungen</a> und der <a href="javascript:void(0)"  class="text-decoration-none text-decoration-underline fw-bold privacy-consent">Datenschutzerklärung</a> zu. Ich bestätige, dass ich meine persönliche Auswertung sowie zusätzliche Angebote oder Updates von den Partnern dieser Website erhalten werde.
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