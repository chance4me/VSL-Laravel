<style>
  .content-manager-step p {
    font-size: 14px !important;
  }

  .email-disclaimer-fixed {
    position: fixed;
    bottom: 0;
    left: 0;
    right: 0;
    background-color: #f2f2f2;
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
      margin-bottom: 50px;
    }
  input[type="email"] {
    border: none;
    border-bottom: 1px solid rgba(37, 11, 60,.9);
    border-radius: 0px;
  }
  .emailButtonClick {
    padding: 5px 5px !important;
  }
  
  @keyframes green-pulse {
      0% {
          box-shadow: 0 0 0 0px rgba(79, 127, 62, 0.7);
      }
      50% {
          box-shadow: 0 0 7px 25px rgba(45, 132, 41, 0.5);
      }
  }
  .green_btn {
      background: linear-gradient(180deg, #2b7d27 0%,rgb(47, 170, 34) 121.79%) !important;
      animation: green-pulse 1.5s infinite !important;
  }

  @media screen and (max-width: 768px) {
    .content-manager-step p {
      font-size: 12px !important;
    } 
    .email-disclaimer-fixed {
      margin-left: 10px;
      margin-right: 10px;
    }
    .footer {
      margin-bottom: 100px;
    }
  }
</style>

<input name="accept_terms" type="hidden" id="accept_terms" value="denied">
<input name="consent_type" type="hidden" value="normal">

<div class="email-disclaimer-fixed content-manager-step text-center py-3">
  <p class="text-dark text-center">
    Door je e-mailadres in te voeren, ga je akkoord met de <a href="javascript:void(0)" class="text-decoration-none text-decoration-underline fw-bold terms-consent">Voorwaarden van dienst</a> en het <a href="javascript:void(0)"  class="text-decoration-none text-decoration-underline fw-bold privacy-consent">Privacy beleid</a>. Ik bevestig dat ik mijn gepersonaliseerde reading en aanvullende aanbiedingen of updates van de partners van deze website zal ontvangen.
  </p>
</div>


<script type="text/javascript">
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