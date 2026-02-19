<style>
  .content-manager-step p {
    font-size: 12px !important;
  }

  @media screen and (max-width: 768px) {
    .content-manager-step p {
      font-size: 10px !important;
    } 
  }
</style>

<input name="accept_terms" type="hidden" id="accept_terms" value="denied">

<div class="content-manager-step text-center mx-0 mx-md-5 px-0 px-md-5 mt-3">
  <p class="text-white text-center">
    Durch das Klicken auf "HOLEN SIE SICH IHRE READING" stimmen Sie zu, Ihre Lesung sowie weitere Mitteilungen von unseren Partnern zu erhalten. Sie können sich jederzeit abmelden. Weitere Informationen finden Sie in unserer <a href="javascript:void(0)" class="text-decoration-none text-decoration-underline fw-bold privacy-consent">Datenschutzerklärung</a>.
  </p>
</div>

<script>
    $('.privacy-consent').on('click',function(){
      $('#privacy-consent-modal').modal('show');
    });

    var now = new Date();
    var dateTimeString = now.toISOString().slice(0, 19).replace("T", " ");
    $("#accept_terms").val(dateTimeString );
</script>