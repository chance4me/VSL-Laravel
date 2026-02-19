@php($asset_path = '/common/')
<style>
    .intl-tel-input {
        display: table-cell;
    }
    .intl-tel-input .selected-flag {
        z-index: 4;
    }
    .intl-tel-input .country-list {
        z-index: 5;
    }
    .input-group .intl-tel-input .form-control {
        border-top-left-radius: 4px;
        border-top-right-radius: 0;
        border-bottom-left-radius: 4px;
        border-bottom-right-radius: 0;
        text-align: left;  /* Set text alignment to left */
        padding-left: 10px;
    }
    .iti {
        position: relative;
        display: inline-block;
        width: 100%;
    }
    .iti input, .iti input[type=text], .iti input[type=tel] {
        position: relative;
        z-index: 0;
        margin-top: 0 !important;
        margin-bottom: 0 !important;
        padding-right: 0px !important;
        margin-right: 0;
        padding-left: 78px !important;
    }
    .country-code-class {
        margin-top: 10px !important;
    }
    #phone-number:focus {
        /* Add your focused styles here */
        /*border: 2px solid blue; !* Change border color as an example *!*/
        background-color: {{$backgroundColor ?? 'rgba(26, 19, 71, 0.706)' }} !important; ; /* Change background color as an example */
        /* Add any other styles you want for focus state */
    }
</style>
<link
    rel="stylesheet"
    href="{{$asset_path}}css/intlTelInput.css"
/>

<!-- Include intlTelInput and utils.js scripts -->
<script src="{{$asset_path}}js/intlTelInput.min.js"></script>
{{--<script src="https://cdn.staticaly.com/gh/jaridmargolin/formatter.js/master/dist/jquery.formatter.min.js"></script>--}}
{{--<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>--}}

<div class="{{$divClasses ?? 'col-12  col-xxl-11 mt-3'}} ">
    <input type="tel"
           maxlength="15"
           inputmode="numeric"
           @if($isRequired ?? false) required @endif
           data-is-required="{{ $isRequired ?? false ? 'true' : 'false' }}"
           class="{{ $inputClasses ?? 'w-100 gtm-email enter_city font24 medium montserrat text-center text-white' }} "
           id="phone-number"
           >
    <input name="phone" type="hidden" id="newphonenumber">
    <span class="phoneError" style="color: red;"></span>
</div>

<script type="text/javascript">
    $(document).ready(function() {

        const input = document.querySelector("#phone-number");
        const iti =   window.intlTelInput(input, {
            initialCountry: "auto",
            showSelectedDialCode: false,
            geoIpLookup: function(callback) {
                fetch("https://ipapi.co/json")
                    .then(function(res) { return res.json(); })
                    .then(function(data) { callback(data.country_code); })
                    .catch(function() { callback("us"); });
            }
        });

        input.addEventListener("countrychange", function () {
            const selectedCountry = iti.getSelectedCountryData();
            var randomNum = Math.floor(Math.random() * 1000000000);

            input.placeholder =  randomNum;

            if('<?= $inputPlaceholder; ?>'){
                input.placeholder = '<?= $inputPlaceholder; ?>';
            }

            var paragraphElement = $(".iti__selected-flag .country-code");

            // If the paragraph element doesn't exist, create it
            if (paragraphElement.length === 0) {
                paragraphElement = $('<p class="text-white country-code mx-1 mt-1 country-code-class"></p>');
                $(".iti__selected-flag").find(".iti__arrow").before(paragraphElement);
            }

            paragraphElement.text("+" + selectedCountry.dialCode);


        });
        const newPhone = document.querySelector('#newphonenumber');
        input.addEventListener("input", function (e) {
            const selectedCountry = iti.getSelectedCountryData();
            const userInput = input.value;
            newPhone.value  = "+" + selectedCountry.dialCode + userInput
            // const sanitizedInput = newPhone.val(input.val());

            // if (e.key !== "Backspace" && e.key !== "Delete") {
            //     newPhone.val("+" + selectedCountry.dialCode + userInput);
            // } else {
            //     if (sanitizedInput.length > 0) {
            //         if ((sanitizedInput.startsWith("+" + selectedCountry.dialCode) || sanitizedInput.startsWith("+")) && userInput.length === 0) {
            //             newPhone.val(userInput);
            //         } else {
            //             newPhone.val("+" + selectedCountry.dialCode + userInput);
            //         }
            //     }
            // }

            const isRequired = input.getAttribute('data-is-required') === 'true';
            if (isRequired && input.value.length < 7) {
                input.setCustomValidity('Please enter at least 7 numbers.');
            } else {
                input.setCustomValidity('');
            }


        });


    });
</script>
