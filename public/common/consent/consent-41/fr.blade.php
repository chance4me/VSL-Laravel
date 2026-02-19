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
    J’ai au moins 16 ans et je souhaite recevoir la newsletter astrologique ainsi que des offres de partenaires par e-mail. Révocation possible à tout moment. <a href="javascript:void(0)" class="text-decoration-none text-decoration-underline fw-bold privacy-consent">Plus d’infos dans la politique de confidentialité.</a>
  </p>
</div>

<script type="text/javascript">
    var now = new Date();
    var dateTimeString = now.toISOString().slice(0, 19).replace("T", " ");
    $("#accept_terms").val(dateTimeString );

    $('.privacy-consent').on('click',function(){
        $('#privacy-consent-modal').modal('show');
    });
</script>