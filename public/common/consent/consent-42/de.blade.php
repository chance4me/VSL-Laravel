<style>
  .content-manager-step p {
    font-size: 14px !important;
  }

  .continue_btn_green{
        background: linear-gradient(180deg,rgb(76 175 80) 0%, rgb(38 134 42) 121.79%);
        animation: shadow-pulse-green 2.5s infinite;
        color: #ffffff !important;
        box-shadow: none;
    }
    .continue_btn_green:hover {
        background: linear-gradient(180deg,rgb(38 134 42) 0%, rgb(76 175 80) 121.79%);
        color: #ffffff !important;
    }
    @keyframes shadow-pulse-green {
      0% {
          box-shadow: 0 0 0 0px rgba(11, 192, 17, 0.83);
      }
      50% {
          box-shadow: 0 0 7px 25px rgba(18, 103, 21, 0.3);
      }
      100% {
          box-shadow: 0 0 0 0px rgba(50, 230, 56, 0.48);
      }
  }


  @media screen and (max-width: 768px) {
    .content-manager-step p {
      font-size: 12px !important;
    } 
    .gtm-screen-email .continue_btn {
        width: 100% !important;
        min-width: 280px;
        font-size: 14px;
        padding: 10px 10px;
    }
  }
</style>

<input name="accept_terms" type="hidden" id="accept_terms" value="denied">
<input name="consent_type" type="hidden" value="">

<div class="content-manager-step text-center mx-0 mx-md-5 px-0 px-md-5 mt-3">
  <p class="text-white text-center">
     Durch die Eingabe Ihrer E-Mail-Adresse stimmen Sie den <a href="javascript:void(0)" class="text-decoration-none text-decoration-underline fw-bold terms-consent">Allgemeinen Geschäftsbedingungen</a> und der <a href="javascript:void(0)" class="text-decoration-none text-decoration-underline fw-bold privacy-consent">Datenschutzerklärung</a> zu. Ich bestätige, dass ich meine persönliche Auswertung sowie zusätzliche Angebote oder Aktualisierungen von den Partnern dieser Website erhalte.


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
    var dateTimeString = now.toISOString().slice(0, 19).replace("T", " "); // Format: YYYY-MM-DD HH:MM:SS
    $("#accept_terms").val(dateTimeString );
</script>