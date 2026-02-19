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

<div class="step_8 gtm-screen-email content-manager-step content-2 text-center mx-3 mt-3 mb-3 d-none">
  <p class="text-center">
    Kontynuując, zgadzasz się na <a href="javascript:void(0)" class="text-decoration-none text-decoration-underline fw-bold terms-consent">Regulamin</a> oraz <a href="javascript:void(0)" class="text-decoration-none text-decoration-underline fw-bold privacy-consent">Politykę Prywatności.</a> Potwierdzam, że otrzymam spersonalizowaną analizę oraz oferty od odpowiednich partnerów. W każdej chwili możesz zrezygnować z otrzymywania wiadomości e-mail od nas.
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