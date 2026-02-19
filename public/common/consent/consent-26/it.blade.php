<input name="accept_terms" type="hidden" id="accept_terms" value="denied">

<div class="content-manager-step text-center mx-0 mx-md-5 px-0 px-md-5 mt-3">
  <p class="text-center">
      Inserendo la tua email, accetti i <a href="{{$terms_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none text-decoration-underline fw-bold">Termini e Condizioni</a> e l'<a href="{{$privacy_link ?? 'javascript:void(0)'}}" target="_blank" class="text-decoration-none text-decoration-underline fw-bold">Informativa sulla Privacy</a>. Confermo di ricevere la mia lettura personalizzata e offerte aggiuntive o aggiornamenti dai partner di questo sito web.
  </p>
</div>


<script>
    var now = new Date();
    var dateTimeString = now.toISOString().slice(0, 19).replace("T", " "); // Format: YYYY-MM-DD HH:MM:SS
    $("#accept_terms").val(dateTimeString );
</script>