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
  <p class="text-white text-center">
    En cliquant sur “Recevoir ma lecture”, vous acceptez de recevoir votre horoscope gratuit et des informations continues par e-mail de nos  partenaires astrologiques. Vous pouvez vous désabonner à tout moment. Pour plus de détails, consultez notre <a href="javascript:void(0)" class="text-decoration-none text-decoration-underline fw-bold privacy-consent">Politique de confidentialité</a>.
  </p>
</div>

<script type="text/javascript">
    var now = new Date();
    var dateTimeString = now.toISOString().slice(0, 19).replace("T", " "); // Format: YYYY-MM-DD HH:MM:SS
    $("#accept_terms").val(dateTimeString );

    $('.privacy-consent').on('click',function(){
        $('#privacy-consent-modal').modal('show');
    });
</script>