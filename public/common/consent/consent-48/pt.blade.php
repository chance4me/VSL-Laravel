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
    Você pode cancelar a comunicação por e-mail conosco a qualquer momento.
  </h6>
  <p class="text-white text-center">
    Ao continuar, você concorda com os <a href="javascript:void(0)" class="text-decoration-none text-decoration-underline fw-bold terms-consent">Termos e Condições</a> e a <a href="javascript:void(0)" class="text-decoration-none text-decoration-underline fw-bold privacy-consent">Política de Privacidade</a>. Confirmo que receberei minha leitura personalizada e ofertas de parceiros relevantes.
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