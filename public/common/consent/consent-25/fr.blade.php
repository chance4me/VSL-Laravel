<style>
/* Style for the checkbox */
.content-manager-step input[type=checkbox] {
  display: inline-block;
  vertical-align: middle;
  width: 20px;
  height: 20px;
  border: 2px solid #ccc;
  border-radius: 4px;
  position: relative;
  cursor: pointer;
  transition: all 0.3s ease;
  background-color: transparent;
}
.content-manager-step input[type=checkbox]:checked {
  background-color: #4CAF50;
  border-color: #4CAF50;
  box-shadow: 0 0 5px rgba(0, 255, 0, 0.5);
}
.content-manager-step label {
  display: inline;
  vertical-align: middle;
  cursor: pointer;
}

.que_mark{
  color: #FFF;
  cursor: pointer;
  vertical-align: middle;
  border: 2px solid #fff;
  border-radius: 50%;
  padding: 0px 7px;
  font-weight: bold;
}
</style>

<input name="accept_terms" type="hidden" id="accept_terms" value="denied">

<div class="content-manager-step mx-0 mx-md-5 px-0 px-md-5 mt-3">
    <div class="" id="blinkBox">
        <input class="form-check-input" type="checkbox" id="acceptTermsCheckbox" name="terms_accept">
        <label class="form-check-label text-white" for="acceptTermsCheckbox">
          J'accepte de recevoir des e-mails de prédictions 
        </label>
        <span class="que_mark">?</span>
    </div>
        
    <p class="text-white mt-3 toggle_text" style="display: none;">
      En acceptant les <a href="{{$terms_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none text-decoration-underline fw-bold">Conditions générales</a> et la <a href="{{$privacy_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none text-decoration-underline fw-bold">Politique de confidentialité</a>, je confirme que je recevrai ma lecture personnalisée ainsi que des offres supplémentaires ou des mises à jour de la part des partenaires de ce site.
    </p>

    <p class="error termsError mt-2" style="display: none;">Veuillez accepter les Conditions générales et la Politique de confidentialité pour recevoir votre lecture.</p>
</div>


<script>
        $(document).ready(function(){
            $(".que_mark").click(function(event) {
            event.stopPropagation();
            $(".toggle_text").slideToggle();
          });

          $("#acceptTermsCheckbox").change(function(){
            if ($(this).is(":checked")) {
                var now = new Date();
                var dateTimeString = now.toISOString().slice(0, 19).replace("T", " "); // Format: YYYY-MM-DD HH:MM:SS
                $("#accept_terms").val(dateTimeString);
            } else {
                $("#accept_terms").val("denied");
            }
          }); 
        });
</script>