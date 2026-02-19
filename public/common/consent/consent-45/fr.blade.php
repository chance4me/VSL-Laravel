<style>
  .content-manager-step p {
    font-size: 14px !important;
  }

  .continue_btn_red{
    background: linear-gradient(180deg, #ee1b2f 0%,rgb(182, 4, 22) 121.79%);
    animation: shadow-pulse-red 2.5s ease-in-out infinite;
    color: #ffffff !important;
    box-shadow: 10px;
  }
  .continue_btn_red:hover {
    background: linear-gradient(180deg,rgb(182, 4, 22) 0%, #ee1b2f 121.79%);
    color: #ffffff !important;
  }
  @keyframes shadow-pulse-red {
    0% {
      box-shadow: 0 0 0 0px rgba(220, 53, 69, 0.4);
    }
    50% {
      box-shadow: 0 0 6px 10px rgba(220, 53, 69, 0.3);
    }
    100% {
      box-shadow: 0 0 0 0px rgba(220, 53, 69, 0.4);
    }
  }

  .email-disclaimer-fixed {
    position: fixed;
    bottom: 0;
    left: 0;
    right: 0;
    background-color: #020a10;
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
  .emailButtonClick {
    padding: 5px 15px !important;
  }
  .fs-18{
    font-size: 18px;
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
    .email-disclaimer-fixed {
      margin-left: 10px;
      margin-right: 10px;
    }
    .fs-18{
      font-size: 16px;
    }
  }
</style>

<input name="accept_terms" type="hidden" id="accept_terms" value="denied">
<input name="consent_type" type="hidden" value="">

<div class="email-disclaimer-fixed content-manager-step text-center py-3">
  <h6 class="fs-18 mb-2 text-white text-center">
    Vous pouvez vous désabonner de nos communications par e-mail à tout moment.
  </h6>
  <p class="text-white text-center">
    En saisissant votre adresse e-mail, vous acceptez les <a href="javascript:void(0)" class="text-decoration-none text-decoration-underline fw-bold terms-consent">Conditions générales</a> et la <a href="javascript:void(0)" class="text-decoration-none text-decoration-underline fw-bold privacy-consent">Politique de confidentialité</a>. Je confirme que je recevrai ma lecture personnalisée ainsi que des offres ou mises à jour supplémentaires de la part des partenaires de ce site.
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