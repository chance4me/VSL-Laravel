<style>
  .content-manager-step p {
    font-size: 14px !important;
  }

  @media screen and (max-width: 768px) {
    .content-manager-step p {
      font-size: 12px !important;
    } 
  }
</style>

<input name="accept_terms" type="hidden" id="accept_terms" value="denied">

<div class="content-manager-step text-center mx-0 mx-md-5 px-0 px-md-5 mt-3">
  <p class="text-center">
    Wybierając "ODBIERZ SWOJĄ DARMOWĄ WRÓŻBĘ", wyrażasz zgodę na otrzymywanie e-maili od naszych partnerów astrologicznych. Możesz zrezygnować w każdej chwili. Zobacz naszą <a href="javascript:void(0)" class="text-decoration-none text-decoration-underline fw-bold privacy-consent">politykę prywatności</a>.
  </p>
</div>

<script type="text/javascript">
    $('.privacy-consent').on('click',function(){
        $('.privacy-1').modal('show');
    });

    var now = new Date();
    var dateTimeString = now.toISOString().slice(0, 19).replace("T", " ");
    $("#accept_terms").val(dateTimeString );
</script>