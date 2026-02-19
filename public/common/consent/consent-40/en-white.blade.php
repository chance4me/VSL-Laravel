<style>
  .content-manager-step p, .content-manager-step label {
    font-size: 14px !important;
  }
  .content-manager-step label {
    cursor: pointer;
  }
  @media screen and (max-width: 768px) {
    .content-manager-step p {
      font-size: 12px !important;
    }
  }
</style>

<input name="accept_terms" type="hidden" id="accept_terms" value="denied">
<input name="use_buyer_logic_flow" type="hidden" id="use_buyer_logic_flow" value="false">


<div class="content-manager-step text-center mx-0 mx-md-5 px-0 px-md-5 mt-3 gtm-screen-consent">

  <div class="form-check text-start">
    <input class="form-check-input gtm-click-consent" type="checkbox" name="terms_accept" value="accept" id="get_offers">
    <label class="form-check-label fw-bold" for="get_offers">
      Yes, I’d also like to receive relevant offers from selected spiritual guides.
    </label>
    <p class="text-dark text-start">
      By ticking this box, I agree to the <a href="javascript:void(0)" class="text-decoration-none text-decoration-underline fw-bold terms-consent">Terms</a> & <a href="javascript:void(0)" class="text-decoration-none text-decoration-underline fw-bold privacy-consent">Privacy Policy</a> which include a list of selected partners.
    </p>
  </div>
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

    $('#get_offers').on('change', function () {
        $('#use_buyer_logic_flow').val(this.checked ? 'true' : 'false');
    });

</script>
