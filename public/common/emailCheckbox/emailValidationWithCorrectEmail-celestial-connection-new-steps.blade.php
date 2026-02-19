<style>
    .error, .error2, .color-ff0000{
        color: #DE3163;
    }
    .email-wrapper {
        /* display: inline-block; */
        position: relative;
        width: 100%;
    }
    .email-items {
        -webkit-border-radius: 2px;
        border-radius: 2px;
        -webkit-box-shadow: 0 2px 10px 0 rgba(23, 31, 41, 0.3), 0 0 4px 0 rgba(23, 31, 41, 0.2);
        box-shadow: 0 2px 10px 0 rgba(23, 31, 41, 0.3), 0 0 4px 0 rgba(23, 31, 41, 0.2);
        left: 0;
        max-height: 120px;
        overflow: auto;
        /*position: absolute;*/
        right: 0;
        top: 100%;
        z-index: 99;
        padding: 0px;
        background-color: white;
        border-radius: 11px;
        display: inline-block;
        width: 80%;
    }
    .option {
        text-align: left;
        color: black;
        height: 40px;
        padding: 10px;
        border-bottom: 1px groove
    }
    .option:hover {
        background-color: #0dcaf0;
        color: #FFFFFF;
        cursor: pointer;
    }

    .spinner-grow {
        display: inline-block;
        width: 1rem;
        height: 1rem;
        vertical-align: text-bottom;
        border: 0.2em solid currentColor;
        border-right-color: transparent;
        border-radius: 50%;
        animation: spinner-grow 0.75s linear infinite;
    }

    @keyframes spinner-grow {
        0% {
            transform: scale(0);
        }
        50% {
            transform: scale(1);
        }
        100% {
            transform: scale(0);
        }
    }

    .sr-only {
        position: absolute;
        width: 1px;
        height: 1px;
        padding: 0;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        white-space: nowrap;
        border: 0;
    }

</style>
<script>

    $(document).ready(function(){
        var allowedCountries = '{{ json_encode(array_map('strtolower', $allowedCounties)) }}';
        var country = $("input[name='country']").val().toLowerCase();
        let executionCount = 0;
        let isSubmitting = false;

        $(".emailButtonClick").on("click", function(event) {
            var recaptchaResponse = grecaptcha.getResponse();
            let hasError = false;
            console.log('come');
            if (isSubmitting) {
                return;
            }
            isSubmitting = true;

            $(this).prop("disabled", true);

            var email = $("input[name='email']").val();
            /*var mailRegex = /^(([^<>()\[\]\.,;:\s@\"]+(\.[^<>()\[\]\.,;:\s@\"]+)*)|(\".+\"))@(([^<>()\.,;\s@\"]+\.{0,1})+([^<>()\.,;:\s@\"]{2,}|[\d\.]+))$/;*/
            var mailRegex = /^\b[A-Z0-9._%-]+@[A-Z0-9.-]+\.[A-Z]{2,4}\b$/i;
            var mailValid = mailRegex.test(email);
            let checkboxChecked = $("input[name='terms_accept']");
            $('#demo-email-list').addClass('d-none');

            if (recaptchaResponse.length === 0) {
                $(".captchaError").removeClass("d-none");
                hasError = true;
            } else {
                $(".captchaError").addClass("d-none");
            }
            if (hasError) {
                isSubmitting = false;
                $(this).prop("disabled", false);
                return;
            }
            if (email == "" || mailValid != true) {
                $(".step_9_btn").addClass("error-color");
                $(".step_9_prev").addClass("error-color");
                $(".emailError").removeClass("d-none");
                isSubmitting = false;
                $(this).prop("disabled", false);
                $(this).prop("disabled", false);
            }else{
                $(".emailError").addClass("d-none");
                var allowedCountriesArray = <?php echo json_encode($allowedCounties); ?>;
                var country = $("input[name='country']").val().toUpperCase();
                if ($.inArray(country, (allowedCountriesArray)) !== -1) {
                    if (checkboxChecked.prop('checked')==true){
                        $(".emailError").addClass("d-none");
                        $(".accpetTermsError").addClass("d-none");
                        $(".secure_email_text").addClass("d-none");
                        $(".normal_text").removeClass("d-none");
                        if(typeof pagetype !== 'undefined'){
                            pageCount++;
                            pageCount_el.innerText = pageCount;
                        }
                        if (email !== '') {
                            // Increment executionCount here if it's less than 2
                            if (executionCount < 2) {
                                executionCount++;
                            }
                            Promise.all([
                                checkEmailDomain(email),
                                checkEmail(email)
                            ]).then(([isValidEmailDomain, emailExists]) => {
                                if (executionCount > 1 && (email == "" || !mailValid || !isValidEmailDomain || !emailExists)) {
                                    $(".step_9_btn, .step_9_prev").addClass("error-color");
                                    if (email == "" || !mailValid) {
                                        $(".emailError").removeClass("d-none");
                                    }
                                    if (!isValidEmailDomain || !emailExists) {
                                        $(".emailErrorValid").removeClass("d-none");
                                        isSubmitting = false;
                                        $(this).prop("disabled", false);
                                        //TODO: Redirect to thankyou page
                                        // gotoNextStep("#step_9",  ".gtm-screen-thankyou");
                                    }
                                } else {
                                    if (email == "" || !mailValid) {
                                        $(".step_9_btn, .step_9_prev").addClass("error-color");
                                        $(".emailError").removeClass("d-none");
                                    }
                                    if (!isValidEmailDomain || !emailExists) {
                                        $(".step_9_btn, .step_9_prev").addClass("error-color");
                                        $(".emailErrorValid").removeClass("d-none");
                                        isSubmitting = false;
                                        $(this).prop("disabled", false);
                                    } else {
                                        getAllDataFormInputs();
                                        $(".emailErrorValid, .emailError").addClass("d-none");
                                    }
                                }
                            }).catch((error) => {
                                console.error('An error occurred:', error);
                            });
                        }
                    }else{
                        $(".accpetTermsError").removeClass("d-none");
                    }
                }else{
                    if (email !== '') {
                        // Increment executionCount here if it's less than 2
                        if (executionCount < 2) {
                            executionCount++;
                        }
                        Promise.all([
                            checkEmailDomain(email),
                            checkEmail(email)
                        ]).then(([isValidEmailDomain, emailExists]) => {
                            if (executionCount > 1 && (email == "" || !mailValid || !isValidEmailDomain || !emailExists)) {
                                $(".step_9_btn, .step_9_prev").addClass("error-color");
                                if (email == "" || !mailValid) {
                                    $(".emailError").removeClass("d-none");
                                }
                                if (!isValidEmailDomain || !emailExists) {
                                    $(".emailErrorValid").removeClass("d-none");
                                    isSubmitting = false;
                                    $(this).prop("disabled", false);
                                    //TODO: Redirect to thankyou page
                                    // gotoNextStep("#step_9",  ".gtm-screen-thankyou");
                                }
                            } else {
                                if (email == "" || !mailValid) {
                                    $(".step_9_btn, .step_9_prev").addClass("error-color");
                                    $(".emailError").removeClass("d-none");
                                }
                                if (!isValidEmailDomain || !emailExists) {
                                    $(".step_9_btn, .step_9_prev").addClass("error-color");
                                    $(".emailErrorValid").removeClass("d-none");
                                    isSubmitting = false;
                                    $(this).prop("disabled", false);
                                } else {
                                    getAllDataFormInputs();
                                    $(".emailErrorValid, .emailError").addClass("d-none");
                                }
                            }
                        }).catch((error) => {
                            console.error('An error occurred:', error);
                        });
                    }
                }
            }
            if (checkboxChecked.prop('checked')==true){
                $(".accpetTermsError").addClass("d-none");
                $(".accpetTermsError").addClass("d-none");
                $(".terms_accept_lable").removeClass("color-ff0000");
                $("#terms_accept").removeClass("checkbox-border");
                $(".terms_accept_lable").addClass("text-white");
            }else{
                $(".step_9_btn").addClass("error-color");
                $(".step_9_prev").addClass("error-color");
                $(".accpetTermsError").removeClass("d-none");
                $(".terms_accept_lable").addClass("color-ff0000");
                $("#terms_accept").addClass("checkbox-border");
                $(".terms_accept_lable").removeClass("text-white");
            }
        });
        $("#get_offers").change(function() {
            if($(this).is(":checked")) {
                $("#accept_terms").val(getCurrentTimestamp());
            } else {
                $("#accept_terms").val("");
            }
        });
        function checkEmailDomain(email) {
            return new Promise((resolve, reject) => {
                $.ajax({
                    type: "POST",
                    url: "/check-email-domain",
                    contentType: 'application/json',
                    data: JSON.stringify({email: email}),
                    dataType: 'json'
                }).done((response) => {
                    if (response.valid) {
                        console.log('Domain exists. MX Records:', response.message);
                        resolve(true);
                    } else {
                        console.log('Domain does not exist or could not be checked.');
                        resolve(false);
                    }
                }).fail((error) => {
                    console.error('An error occurred:', error);
                    reject(error);
                });
            });
        }
        function checkEmail(email) {
            return new Promise((resolve, reject) => {
                $.ajax({
                    type: "GET",
                    url: `/checkEmail/${email}`,
                    contentType: 'application/json',
                    dataType: 'json'
                }).done((response) => {
                    const data = response;
                    if (data.checked && data.status === 1) {
                        $("#checked_input").val(true);
                        resolve(true);
                    } else {
                        // No need to handle executionCount here, handle it in the click event handler
                        $(".emailError").addClass("d-none");
                        $(".emailErrorValid").removeClass("d-none");
                        $("input[name='email']").val("");
                        email = "";
                        $("#checked_input").val(false);
                        resolve(false);
                    }
                }).fail((error) => {
                    console.error('An error occurred:', error);
                    reject(error);
                });
            });
        }


        const data = {!! json_encode($emailDomains) !!};
        $('#gtm_ap_email').on('keyup', (function () {
            var value = $(this).val().trim().toLowerCase();
            const cityList = $('#demo-email-list');
            if (value.length === 0) {
                cityList.addClass('d-none').empty();
                return;
            }
            if (value.length > 0) {
                $('.emailError').addClass('d-none')
            }

            if (value.length > 2 && !value.includes('@')) {
                $('.emailError').addClass('d-none')
                cityList.empty();
                data.forEach((domain) => {
                    const option = $('<div class="option email-option" id="email-option"></div>')
                        .attr('data-city-title', value + '@' + domain)
                        .html(`<strong data-city-title="${value + '@' + domain}" class="email-option">${value}</strong>` + '@' + domain);
                    cityList.append(option);
                });
                $('#demo-email-list').removeClass('d-none');
            }
            if (value.length > 3 && value.includes('@') ) {
                const filteredDomains = data.filter(domain => {
                    return domain.startsWith(value.split('@').pop());
                });
                // Display the options based on similarity with email domains
                cityList.empty();

                // if(filteredDomains.length === 0){
                //     $('.emailButtonClick').prop('disabled', true);
                // }else  $('.emailButtonClick').prop('disabled', false);
                const containsRepeatedWords = hasRepeatedWords(value.split('@')[1]);
                const suggestedDomain = suggestSimilarDomain(value, data);
                if (suggestedDomain) {
                    console.log('suggestedDomain')
                    console.log({'asd': suggestedDomain})
                }else {
                    console.log('suggestedDomain')
                    console.log({'suggestSimilarDomain': suggestedDomain})
                }
                if (containsRepeatedWords) {
                    $('.emailError').removeClass('d-none')
                } else {
                    $('.emailError').addClass('d-none')
                }
                filteredDomains.forEach(domain => {
                    let emailAddress = ''
                    if(!value.includes('@')){
                        emailAddress = value + '@' + domain;
                    }else emailAddress = value.split('@')[0] + '@' + domain ;
                    const option = $('<div class="option email-option"></div>')
                        .attr('data-city-title', emailAddress)
                        .text(emailAddress);
                    cityList.append(option);
                });
                cityList.removeClass('d-none');
                if(filteredDomains.length === 0 && suggestedDomain.length !== 0){
                    let emailAddress = value.split('@')[0] + '@' + suggestedDomain;
                    const option = $('<div class="option email-option"></div>')
                        .attr('data-city-title', emailAddress)
                        .text(emailAddress);
                    cityList.append(option);
                    cityList.removeClass('d-none');
                }
            }
            // const filteredDomains = data.filter(domain => {
            //     return domain.startsWith(value.split('@').pop());
            // });
            // cityList.empty();
            // if (filteredDomains.length > 0) {
            //     filteredDomains.forEach(domain => {
            //         const emailAddress = value + '@' + domain;
            //         const option = $('<div class="option email-option"></div>')
            //             .attr('data-city-title', emailAddress)
            //             .text(emailAddress);
            //         cityList.append(option);
            //     });
            //     cityList.removeClass('d-none');
            // } else {
            //     cityList.addClass('d-none').empty();
            // }

        }));


        function getCurrentTimestamp() {
            var now = new Date();
            var dateTimeString = now.toISOString().slice(0, 19).replace("T", " "); // Format: YYYY-MM-DD HH:MM:SS
            return dateTimeString + " ";
        }

        function levenshteinDistance(a, b) {
            const m = a.length;
            const n = b.length;
            const dp = Array.from(Array(m + 1), () => Array(n + 1).fill(0));

            for (let i = 0; i <= m; i++) {
                for (let j = 0; j <= n; j++) {
                    if (i === 0) {
                        dp[i][j] = j;
                    } else if (j === 0) {
                        dp[i][j] = i;
                    } else {
                        dp[i][j] = a.charAt(i - 1) === b.charAt(j - 1) ?
                            dp[i - 1][j - 1] :
                            1 + Math.min(dp[i - 1][j], dp[i][j - 1], dp[i - 1][j - 1]);
                    }
                }
            }

            return dp[m][n];
        }

// Function to suggest similar domains
        function suggestSimilarDomain(inputDomain, validDomains) {
            const inputParts = inputDomain.split('@');
            const inputUsername = inputParts[0];
            const inputDomainName = inputParts[1];

            let suggestion = null;
            let minDistance = Infinity;

            validDomains.forEach(validDomain => {
                const validParts = validDomain.split('@');
                const validDomainName = validDomain;

                const distance = levenshteinDistance(inputDomainName, validDomainName);

                if (distance < minDistance) {
                    suggestion = validDomain;
                    minDistance = distance;
                }
            });

            return suggestion;
        }

        function hasRepeatedWords(inputString) {
            const normalizedString = inputString.trim().toLowerCase();

            const minLength = 3;

            for (let length = minLength; length <= normalizedString.length / 2; length++) {

                for (let i = 0; i <= normalizedString.length - 2 * length; i++) {
                    const substring1 = normalizedString.substring(i, i + length);
                    const substring2 = normalizedString.substring(i + length, i + 2 * length);

                    if (substring1 === substring2) {
                        return true;
                    }
                }
            }

            return false; // No repeated similar words found
        }


        // $.ajax({
        //     method: "GET",
        //     url: `https://ipapi.co/json/`,
        //     dataType: 'json',
        // }).done((response) => {
        //     const data = response;
        //     $('#gtm_ap_city').val(data?.city) ;
        // }).fail((error) => {
        //     console.log("error", error);
        // }).always(() => {
        //     //
        // });
    })

    document.addEventListener('click', function(event) {
        const targetElement = event.target;
        const containerElement = document.querySelector('.email-wrapper');
        if (!targetElement.closest('.email-wrapper')) {
            $('#demo-email-list').addClass('d-none');
        }
    });

    document.addEventListener('DOMContentLoaded', function () {
        var emailList = document.getElementById('demo-email-list');
        emailList.addEventListener('click', function (event) {
            var target = event.target;
            if (target.classList.contains('email-option')) {
                var email = target.getAttribute('data-city-title');
                $('#demo-email-list').addClass('d-none');
                document.getElementById('gtm_ap_email').value = email;
            }
        });

        $('#get_offers').change(function() {
            // Check if the checkbox is checked
            if ($(this).is(':checked')) {
                $(".accpetTermsError").addClass("d-none");
                $(".terms_accept_lable").removeClass("color-ff0000");
            } else {
                $(".accpetTermsError").removeClass("d-none");
            }
        });
    });

    function getAllDataFormInputs() {
        let city = $("input[name='city']").val();
        let gender = $("input[name='gender']:checked").val();
        let day = isMobile == 1 ? $("input[name='day']").val() : $("select[name='day']").val();
        let month= isMobile == 1 ? $("input[name='month']").val() : $("select[name='month']").val();
        let year = isMobile == 1 ? $("input[name='year']").val() : $("select[name='year']").val();
        let concerns = $("input[name='concerns']:checked").val();
        let consent = $("input[name='consent']").val();
        let designId = $("input[name='design_id']").val();

        let fullDate = moment(`${year}-${month}-${day}`, 'YYYY-MM-DD');
        let birthdate = fullDate.format('LL');
        console.log(birthdate);

        $(".getGender").html(gender);
        $(".getDate").html(birthdate);
        $(".getCity").html(city);
        $(".getConcerns").html(concerns);

        $('#prevButton').addClass('invisible');

        if (/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) {
            $(".sign-icon-div").addClass('d-none');
        } else {
            $(".sign-icon-div").addClass("invisible");
        }

        if (consent != 'denied') {

        if (designId == '928571') {
            increaseCounter(11);
            currentStep = 11;
        } else {
            increaseCounter(11);
            currentStep = 11;
        }

        $('#consentModal').modal('show'); 

        $(".step_9").find("button").removeClass("error_button");
        $(".step_9_error").addClass("d-none");
    }

        $('#consentModal').on('show.bs.modal', function () {
            $('.key_step').hide();
        });

        $(document).on('click', '.isAccept', function () {
            var consent = $(this).data('value'); 

            $('#consentModal').modal('hide');

            $('.key_step').show();
            gotoNextStep('.gtm-screen-email', '.key_step'); 
        });

        if (consent == 'denied') {

            if (designId == '928571') {
                increaseCounter(12);

                currentStep = 12;
            } else {
                increaseCounter(11);

                currentStep = 11;
            }
            gotoNextStep('.gtm_ap_screen_email', '.content-manager-step');
        }
    }
</script>
