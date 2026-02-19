<style>
  .content-manager-step p {
    font-size: 14px !important;
  }

  .f-20{
    font-size: 20px;
  }

  .content-manager-step a{
    color: #fff;
  }
  .content-manager-step a:hover{
    color: #fff;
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

<div class="step_1 content-manager-step consent-1 text-center mb-3 {{ $titleClasses }}">
  <p class="text-white text-center">
    Ao continuar, você concorda com os nossos <a href="javascript:void(0)" class="text-decoration-none terms-consent">Termos e Condições</a> e com a nossa <a href="javascript:void(0)" class="text-decoration-none privacy-consent">Política de Privacidade</a>.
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