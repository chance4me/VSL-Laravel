<script>

    $(document).ready(function(){
        let executionCount = 0;
        let isSubmitting = false;

        $(".emailButtonClick").on("click", function (event) {
            const button = $(this);

            if (isSubmitting) return;

            isSubmitting = true;
            button.prop("disabled", true);
            showLoader(button);

            const email = $("input[name='email']").val().trim();
            const country = $("input[name='country']").val().toUpperCase();
            const allowedCountriesArray = <?php echo json_encode($allowedCounties); ?>;

            const mailRegex = /^[A-Z0-9._%-]+@[A-Z0-9.-]+\.[A-Z]{2,}$/i;
            const mailValid = mailRegex.test(email);

            $(".emailError, .emailErrorValid").addClass("d-none");
            $('#demo-email-list').addClass('d-none');

            if (email === "" || !mailValid) {
                showError(".emailError", button);
                return;
            }

            if (typeof checkboxChecked !== "undefined" && checkboxChecked.prop('checked') !== true) {
                showError(".emailError", button);
                return;
            }

            // Increase execution count (max 2)
            if (executionCount < 2) executionCount++;

            const isAllowedCountry = allowedCountriesArray.includes(country);

            // Check Email via async
            Promise.all([checkEmailDomain(email), checkEmail(email)])
                .then(([isValidDomain, emailExists]) => {

                    const invalid = !isValidDomain || !emailExists;

                    if (executionCount > 1) {
                        if (!mailValid) return showError(".emailError", button);

                        if (invalid) return showError(".emailErrorValid", button);
                    }

                    if (invalid) {
                        return showError(".emailErrorValid", button);
                    }

                    // ALL GOOD
                    $(".emailError, .emailErrorValid").addClass("d-none");

                    $("#nameForm").submit();

                })
                .catch((error) => {
                    console.error("Error:", error);
                    showError(".emailErrorValid", button);
                });
        });

        const data = <?php echo json_encode($emailDomains); ?>;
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

                const containsRepeatedWords = hasRepeatedWords(value.split('@')[1]);
                const suggestedDomain = suggestSimilarDomain(value, data);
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

        }));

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
                resolve(true);
                
            });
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

        function showLoader(btn) {
            btn.find(".btnSpinner").removeClass("d-none");
        }

        function hideLoader(btn) {
            btn.find(".btnSpinner").addClass("d-none");
            isSubmitting = false;
        }

        function showError(selector, button) {
            $(selector).removeClass("d-none");
            hideLoader(button);
            button.prop("disabled", false);
            isSubmitting = false;
        }


    });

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
    });
</script>
