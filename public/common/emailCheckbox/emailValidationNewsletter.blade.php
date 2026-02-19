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
        /* position: absolute; */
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
        const data = {!! json_encode($emailDomains) !!};

        $("#newLetterFormBtn").on("click", function(event) {
            var recaptchaResponse = grecaptcha.getResponse(widgetId1);
            var name = $(".newLetterFormname").val();
            var day = $(".newLetterFormdate").val();
            var month = $(".newLetterFormmonth").val();
            var year = $(".newLetterFormyear").val();
            var email = $("input[name='email-page']").val();
            var mailRegex = /^\b[A-Z0-9._%-]+@[A-Z0-9.-]+\.[A-Z]{2,4}\b$/i;
            var mailValid = mailRegex.test(email);
            var allowedCountriesArray = <?php echo json_encode($allowedCounties); ?>;

            if (isSubmitting) { return; }
            isSubmitting = true;

            $('.demo-email-list').addClass('d-none');

            let hasError = false;

            // Name validation
            if (name === "") {
                $(".newLetterName_error").removeClass("d-none");
                hasError = true;
            } else {
                $(".newLetterName_error").addClass("d-none");
            }

            // Date validation
            if (day !== "" && month !== "" && year !== "") {
                $(".newLetterdate_error").addClass("d-none");
            } else {
                $(".newLetterdate_error").removeClass("d-none");
                hasError = true;
            }

            // reCAPTCHA validation
            if (recaptchaResponse.length === 0) {
                $(".captchaError").removeClass("d-none");
                hasError = true;
            } else {
                $(".captchaError").addClass("d-none");
            }

            // Email validation
            if (email === "" || !mailValid) {
                $(".emailPageError").removeClass("d-none");
                hasError = true;
            } else {
                $(".emailPageError").addClass("d-none");
            }

            // Stop if any validation failed
            if (hasError) {
                isSubmitting = false;
                return;
            }else {
                Promise.all([
                    checkEmailDomain(email),
                    checkEmail(email)
                ]).then(([isValidEmailDomain, emailExists]) => {
                    if (email == "" || !mailValid || !isValidEmailDomain || !emailExists) {
                        $(".emailPageError").removeClass("d-none");
                        $(".emailPageErrorValid").removeClass("d-none");
                        isSubmitting = false;
                    } else {
                        $(".emailPageErrorValid, .emailPageError").addClass("d-none");
                        $("#newLetterFormBtn").prop("disabled", true);
                        $(".newsletter_form").submit();
                    }
                }).catch((error) => {
                    console.error('An error occurred:', error);
                });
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
                        resolve(true);
                    } else {
                        resolve(false);
                    }
                }).fail((error) => {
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
                        resolve(true);
                    } else {
                        resolve(false);
                    }
                }).fail((error) => {
                    console.error('An error occurred:', error);
                    reject(error);
                });
            });
        }

        $('.newsLetterEmail').on('keyup', (function () {
            var value = $(this).val().trim().toLowerCase();
            const cityList = $('.demo-email-list');
            if (value.length === 0) {
                cityList.addClass('d-none').empty();
                return;
            }
            if (value.length > 0) {
                $('.emailPageError').addClass('d-none');
                $('.emailPageErrorValid').addClass('d-none');
            }

            if (value.length > 2 && !value.includes('@')) {
                $('.emailPageError').addClass('d-none');
                $('.emailPageErrorValid').addClass('d-none');
                cityList.empty();
                data.forEach((domain) => {
                    const option = $('<div class="option email-option" id="email-option"></div>')
                        .attr('data-city-title', value + '@' + domain)
                        .html(`<strong data-city-title="${value + '@' + domain}" class="email-option">${value}</strong>` + '@' + domain);
                    cityList.append(option);
                });
                $('.demo-email-list').removeClass('d-none');
            }
            if (value.length > 3 && value.includes('@') ) {
                const filteredDomains = data.filter(domain => {
                    return domain.startsWith(value.split('@').pop());
                });
                cityList.empty();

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
                    $('.emailPageError').removeClass('d-none')
                } else {
                    $('.emailPageError').addClass('d-none')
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

        }));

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
    });

    document.addEventListener('click', function(event) {
        const targetElement = event.target;
        const containerElement = document.querySelector('.email-wrapper');
        if (!targetElement.closest('.email-wrapper')) {
            $('.demo-email-list').addClass('d-none');
        }
    });

    document.addEventListener('DOMContentLoaded', function () {
        var emailLists = document.getElementsByClassName('demo-email-list');

        Array.from(emailLists).forEach(function(emailList) {
            emailList.addEventListener('click', function (event) {
                console.log('come');
                var target = event.target;
                if (target.classList.contains('email-option')) {
                    var email = target.getAttribute('data-city-title');

                    emailList.classList.add('d-none');

                    var emailInput = document.querySelector('.newsLetterEmail');
                    if (emailInput) {
                        emailInput.value = email;
                    }
                }
            });
        });
    });

</script>
