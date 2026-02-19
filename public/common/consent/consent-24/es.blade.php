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
        <label class="form-check-label text-white" for="acceptTermsCheckbox">
            Al aceptar los <a href="{{$terms_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none text-decoration-underline fw-bold">Términos y condiciones</a> y la <a href="{{$privacy_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none text-decoration-underline fw-bold">Política de privacidad</a>, confirmo que recibiré mi lectura personalizada, así como ofertas adicionales o actualizaciones de los socios de este sitio web.
        </label>
    </div>
    <span class="error termsError" style="display: none;">Por favor, acepte los Términos y condiciones y la Política de privacidad para recibir su lectura.</span>
</div>


