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
    *AstroVeo brengt bezoekers in contact met externe dienstverleners en kan ook zijn eigen producten en diensten aanbieden.
    <br>
    Door verder te gaan, kunt u uw gepersonaliseerde reading en aanbiedingen ontvangen van AstroVeo of externe partners. U kunt zich op elk moment afmelden.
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