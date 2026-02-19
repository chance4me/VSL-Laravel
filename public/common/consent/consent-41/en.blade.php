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
    I am at least 16 years old and would like to receive the astro newsletter and partner offers by email. Consent can be withdrawn at any time. <a href="javascript:void(0)" class="text-decoration-none text-decoration-underline fw-bold privacy-consent">More info in the privacy policy.</a>
  </p>
</div>

<script>
    $('.privacy-consent').on('click',function(){
      $('#privacy-consent-modal').modal('show');
    });

    var now = new Date();
    var dateTimeString = now.toISOString().slice(0, 19).replace("T", " "); // Format: YYYY-MM-DD HH:MM:SS
    $("#accept_terms").val(dateTimeString );
</script>