<style>
    .brandImg {
        width: 150px;
    }
    .main-div{
        justify-content: center;
    }
    .phoneButton{
        background-color: darkcyan;
        height: 60px;
        border-radius: 10px;
    }
    .phoneButton:hover{
        background-color: #08a5a5;
    }
    .cloneSignSection{
        text-align: center;
    }
    #phone-number:focus {
        background-color: rgb(240 238 255) ;
    }
    .country-code-class{
        color: #000 !important;
    }
    .phoneError{
        color: #dd0101;
    }
</style>

<div class="main-div gtm_ap_screen_msisdn phoneScreen col-12">
    <div class="cloneSignSection">
        <img src="/landers/sets/brandface/blank.png" class="img-fluid brandImg">
        <img src="/landers/sets/brandlogo/blank.png" class="img-fluid brandLogo">
    </div>

    <div class="col-12">
        <p class="font-16 fw-normal text-white">
            <span class="configName fw-bold">[Name]</span>, aujourd'hui je voudrais vous offrir un Horoscope Personnel pour 2024 personnellement par téléphone.
            <br><br>
            Cette saison vous pousse à l'action, à la transformation, à la libération et au lâcher prise, notamment en ce qui concerne votre vie amoureuse !
            <br><br>
            <strong>Entrez votre numéro ci-dessous et je vous appellerai immédiatement avec votre Horoscope Personnel pour 2024.</strong>
            <br><br>
            Les 10 premières minutes sont entièrement gratuites !
        </p>

        <form class="" id="phone_from" method="post">
            @csrf
            <input name="buyerId" id="buyerId" type="hidden" value="">
            <input name="customerId" id="customerId" type="hidden" value="">

            <div class="col-12 pt-3">
                <div class="col-12">
                    <input type="tel"
                           maxlength="15"
                           class="style_input__CzcOK style_input__cz8gI style_form__picker__mxQ0d born_input_field font24 medium montserrat text-center text-white w-100"
                           id="phoneNumber"
                           placeholder="Quel est ton numéro de téléphone ? (0xxxxxxxxx)"
                           >
                </div>
                <span class="phoneError d-none">S'il vous plait entrez un numéro de téléphone valide</span>

                <button type="button" class="text-uppercase text-center w-100 text-white d-inline-block mt-4 phoneButton">
                    OBTENEZ VOTRE VOYANCE
                </button>
            </div>
        </form>

    </div>
</div>

<div class="main-div afterPhoneSubmitScreen col-12 d-none">
    <div class="cloneSignSection">
        <img src="/landers/sets/brandface/blank.png" class="img-fluid brandImg">
        <img src="/landers/sets/brandlogo/blank.png" class="img-fluid brandLogo">
    </div>

    <div class="col-12">
        <p class="font-16 fw-normal text-white">
        Merci de votre confiance, je serai en contact bientôt.
        <br><br>
        Avec amour,
        <br>
        <span class="brandName">[Brand name]</span>
        </p>

    </div>
</div>



<script>

    $(document).ready(function() {

        $('.phoneButton').click(function() {
            var phone = $('#phoneNumber').val();
            var digitsRegex = /^[0-9]+$/;

            if(!digitsRegex.test(phone)){
                $('.phoneError').removeClass('d-none');
            }else{
                $(".phoneScreen").addClass('d-none');
                $(".afterPhoneSubmitScreen").removeClass('d-none');

                var buyerId = $('input[name="buyerId"]').val();
                var customerId = $('input[name="customerId"]').val();

                $('.phoneError').addClass('d-none');

                $.ajax({
                    type: 'POST',
                    url: '/updateCustomer/' + buyerId + '/' + customerId + '/' + phone,
                    success: function(response) {
                        console.log('Customer updated successfully:', response);
                    },
                    error: function(xhr, status, error) {
                        console.error('Error updating customer:', error);
                    }
                });
            }

        });
    });
</script>
