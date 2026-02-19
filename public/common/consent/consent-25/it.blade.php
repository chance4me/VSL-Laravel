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
  color: #473737a8;
  cursor: pointer;
  vertical-align: middle;
  border: 2px solid #473737a8;
  border-radius: 50%;
  padding: 0px 7px;
  font-weight: bold;
}
</style>


<div class="content-manager-step mx-0 mx-md-5 px-0 px-md-5 mt-3">
    <div class="" id="blinkBox">
        <input class="form-check-input" type="checkbox" id="acceptTermsCheckbox" name="terms_accept">
        <label class="form-check-label" for="acceptTermsCheckbox">
          Accetto di ricevere e-mail di previsione 
        </label>
        <span class="que_mark text-dark">?</span>
    </div>
        
      <p class="mt-3 toggle_text" style="display: none;">
        Accettando i <a href="{{$terms_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none text-decoration-underline fw-bold">Termini e condizioni</a> e l'<a href="{{$privacy_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none text-decoration-underline fw-bold">Informativa sulla privacy</a>, confermo che riceverò la mia lettura personalizzata, oltre a offerte aggiuntive o aggiornamenti dai partner di questo sito.
      </p>

    <p class="error termsError mt-2" style="display: none;">Accetta i Termini e condizioni e l'Informativa sulla privacy per ricevere la tua lettura.</p>
</div>

<input name="accept_terms" type="hidden" id="accept_terms" value="denied">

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