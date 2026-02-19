<style>
    .phone-screen .new_bg_style {
        padding: 10px 22px 50px;
    }
    .spinner{
        width: 20px;
        height: 20px;
    }
</style>

<div class="gtm_ap_screen_msisdn phone-screen" style="display: none;">
    <div class="new_bg_style pb-2">
        <h3 class="style_title_h1__drby6 style_birthtime__title__rMlTw pb-4 step_title mt-2">
            Entrez votre numéro de téléphone
        </h3>

        <div class="row justify-content-center">
            <div class="col-12 text-center mb-2">
                    <input type="tel"
                        class="born_input_field"
                        id="phoneNumber"
                        placeholder="Quel est votre numéro de téléphone ? (+xxxxxxxxxxx)"
                        >
                <p class="error phoneError text-center d-none">Veuillez entrer un numéro de téléphone valide</p>
                <div class="col-12 pt-20 text-center">
                    <ul class="list-unstyled list-inline mt-4 ms-0">
                        <li class="list-inline-item">
                            <a href="javascript:void(0);" class="continue_btn font-18 text-decoration-none text-center d-inline-block text-white phoneButton">
                                <div class="spinner spinner-border text-white d-none"><span class="sr-only"></span></div>
                                Continuer
                            </a>
                            
                        </li>
                    </ul>
                </div>
            </div>
            
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.inputmask/5.0.7/jquery.inputmask.min.js"></script>
<script>
    $(document).ready(function() {
        $("#phoneNumber").inputmask({
            mask: "+33 999999999",
            placeholder: "_",
            showMaskOnHover: false
        });

        $(".phoneButton").on('click', function() {
            var msisdn = $('#phoneNumber').val();
            var frenchPhoneRegex = /^\+33\s?(6|7)\d{8}$/;
            
            if ($("#phoneNumber").inputmask("isComplete") && frenchPhoneRegex.test(msisdn) ) {
                $(".phoneError").addClass('d-none');
                $(this).css("pointer-events", "none");
                $(".spinner").removeClass('d-none');
                if (window.lander && typeof window.lander.updateCustomerPhoneNumber === 'function') {
                    window.lander.updateCustomerPhoneNumber();
                } else {
                    console.error("Lander instance or updateCustomerPhoneNumber function is not accessible.");
                }

            } else {
                $(".phoneError").removeClass('d-none');
            }
        });
    });
</script>