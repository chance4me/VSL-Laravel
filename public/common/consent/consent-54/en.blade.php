<style>
  .content-manager-step p {
    font-size: 14px !important;
    color: #fff;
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
<div class="content-manager-step content-2 text-center mx-3 mt-3 mb-3">
  <p class="text-center">
    By continuing, you agree to the <a href="javascript:void(0)" class="text-decoration-none text-decoration-underline fw-bold terms-consent">Terms and Conditions</a> and the <a href="javascript:void(0)" class="text-decoration-none text-decoration-underline fw-bold privacy-consent">Privacy Policy</a>. I confirm that I will receive my personalized reading and offers from the respective partners. You can unsubscribe from email communications at any time.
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