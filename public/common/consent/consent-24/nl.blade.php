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
</style>


<div class="content-manager-step text-center mx-0 mx-md-5 px-0 px-md-5 mt-3">
    <div>
        <input class="form-check-input" type="checkbox" id="acceptTermsCheckbox" name="terms_accept">
        <label class="form-check-label" for="acceptTermsCheckbox">
            Door akkoord te gaan met de <a href="{{$terms_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none text-decoration-underline fw-bold">Algemene voorwaarden</a> en het <a href="{{$privacy_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none text-decoration-underline fw-bold">Privacybeleid</a>, bevestig ik dat ik mijn gepersonaliseerde reading en extra aanbiedingen of updates van de partners van deze website zal ontvangen.
        </label>
    </div>
    <span class="error termsError" style="display: none;">Accepteer alstublieft de Algemene voorwaarden en het Privacybeleid om uw reading te ontvangen.</span>
</div>