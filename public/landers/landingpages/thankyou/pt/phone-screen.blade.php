<style>
    .coundown-timer svg {
        align-self: center;
        height: 100px;
        width: 100px;
        transform: rotate(-90deg);
    }

    .coundown-timer circle {
        animation: spin 60s linear forwards;
    }
    .coundown-timer text {
        transform: rotate(90deg);
    }
    .circle-text-sec {
        font-size: 8px;
        text-align: center;
        margin-top: 5px;
    }
    .phone-screen .new_bg_style {
        padding: 10px 22px 50px;
    }
    .text-colored {
        color: #e33afc;
    }

    .spinner{
        width: 20px;
        height: 20px;
    }
</style>

<div class="gtm_ap_screen_msisdn phone-screen" style="display: none;">
    <div class="new_bg_style">
        <h3 class="style_title_h1__drby6 style_birthtime__title__rMlTw pb-4 step_title mt-2">
            Insira seu número de telefone
        </h3>

        <div class="row justify-content-center">
            <div class="col-12 text-center mb-2">
                    <input type="tel"
                        class="born_input_field"
                        id="phoneNumber"
                        placeholder="Qual é o seu número de telefone? (+55xxxxxxxxxxx)"
                        >
                <p class="error phoneError text-center d-none">Por favor, insira um número de telefone válido</p>
                <div class="col-12 pt-20 text-center">
                    <ul class="list-unstyled list-inline mt-4 ms-0">
                        <li class="list-inline-item">
                            <a href="javascript:void(0);" class="continue_btn font-18 text-decoration-none text-center d-inline-block text-white phoneButton">
                                <div class="spinner spinner-border text-white d-none"><span class="sr-only"></span></div>
                                Continuar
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
            mask: "+55 9999999999[9]",
            placeholder: "_",
            showMaskOnHover: false
        });

        $(".phoneButton").on('click', function() {
            var msisdn = $('#phoneNumber').val();
            
            if ($("#phoneNumber").inputmask("isComplete") || msisdn == "") {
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