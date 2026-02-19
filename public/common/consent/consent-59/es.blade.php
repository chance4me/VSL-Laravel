<style>
  .content-manager-step p {
    font-size: 14px !important;
    color: #fff;
  }

  .f-20 {
    font-size: 20px;
  }

  .red_btn {
    width: 200px !important;
  }

  .isAccept {
    background: linear-gradient(180deg, rgb(76 175 80) 0%, rgb(38 134 42) 121.79%);
    animation: none;
    color: #ffffff !important;
  }

  .isAccept:hover {
    background: linear-gradient(180deg, rgb(38 134 42) 0%, rgb(76 175 80) 121.79%);
    color: #ffffff !important;
  }

  .red_btn {
    background: linear-gradient(rgb(238, 27, 47) 0%, rgb(182, 4, 22) 121.79%);
  }

  .red_btn:hover {
    background: linear-gradient(rgb(182, 4, 22) 0%, rgb(238, 27, 47) 121.79%);
  }

  .list-unstyled li {
    display: block;
  }

  @media screen and (max-width: 768px) {
    .f-20 {
      font-size: 16px;
    }
  }
</style>

<input name="accept_terms" type="hidden" id="accept_terms" value="denied">
<input name="consent_type" type="hidden" value="normal">


<div class="content-manager-step content-2 text-center mx-3 mt-3 mb-3">
  <div class="col-12 text-center">
    <ul class="list-unstyled list-inline mt-2 ms-0">
      <li class="list-inline-item">
        <a href="javascript:void(0);" class="{{$buttonClasses}} isAccept" data-value="accept">
          Sí
        </a>
      </li>
      <li class="list-inline-item">
        <a href="javascript:void(0);" class="{{$buttonClasses}} isAccept red_btn" data-value="denied">
          No
        </a>
      </li>
    </ul>
  </div>

  <p class="text-center mt-3">
    Al seleccionar Sí, usted acepta los <a href="javascript:void(0)" class="text-decoration-none text-white terms-consent">Términos y Condiciones</a> y la <a href="javascript:void(0)" class="text-decoration-none text-white privacy-consent">Política de Privacidad</a>. Confirmo que recibiré mi lectura personalizada y ofertas de los socios correspondientes. Puede darse de baja de las comunicaciones por correo electrónico en cualquier momento.
  </p>
</div>

<script>
  $('.privacy-consent').on('click', function() {
    $('#privacy-consent-modal').modal('show');
  });

  $('.terms-consent').on('click', function() {
    $('#terms-consent-modal').modal('show');
  });

  var consentYesNoInEmailStep = true;
</script>