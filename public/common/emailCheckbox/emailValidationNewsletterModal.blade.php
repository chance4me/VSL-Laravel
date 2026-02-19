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
        var country = $("input[name='country']").val().toLowerCase();
        let executionCount = 0;
        let isSubmitting = false;
        const data = {!! json_encode($emailDomains) !!};

        $(".newLetterModalFormBtn").on("click", function(event) {
            var name = $(".newLetterFormnameModal").val();
            var day = $(".newLetterFormdateModal").val();
            var month = $(".newLetterFormmonthModal").val();
            var year = $(".newLetterFormyearModal").val();
            var email = $("input[name='email-modal']").val();
            var mailRegex = /^\b[A-Z0-9._%-]+@[A-Z0-9.-]+\.[A-Z]{2,4}\b$/i;
            var mailValid = mailRegex.test(email);
            let checkboxChecked = $("input[name='terms_accept']");

            if(name == ""){
                $(".newLetterName_error").removeClass("d-none");
                
            }else{
                $(".newLetterName_error").addClass("d-none");
            }

            if (day !== "" && month !== "" && year !== "") {
                $(".newLetterdate_error").addClass("d-none");
            }else{
                $(".newLetterdate_error").removeClass("d-none");
            }
        
            if (isSubmitting) {
                return;
            }
            isSubmitting = true;

            $(this).prop("disabled", true);
            $('.demo-email-list-modal').addClass('d-none');

            if (email == "" || mailValid != true) {
                isSubmitting = false;
                $(this).prop("disabled", false);
            }else{
                $(".emailModalError").addClass("d-none");
                if (email !== '') {
                    Promise.all([
                        checkEmailDomain(email),
                        checkEmail(email)
                    ]).then(([isValidEmailDomain, emailExists]) => {
                        if (executionCount > 1 && (email == "" || !mailValid || !isValidEmailDomain || !emailExists)) {
                                $(".emailModalError").removeClass("d-none");
                                $(".emailModalErrorValid").removeClass("d-none");
                                isSubmitting = false;
                                $(this).prop("disabled", false);
                        } else {
                            $(".emailModalErrorValid, .emailModalError").addClass("d-none");
                            $(".newsletter_form_modal").submit();
                        }
                    }).catch((error) => {
                        console.error('An error occurred:', error);
                    });
                }
            }
        });

        function checkEmailDomain(email) {
            return new Promise((resolve, reject) => {
                resolve(true);
            });
        }

        function checkEmail(email) {
            return new Promise((resolve, reject) => {
                resolve(true);
            });
        }

        $('.newsLetterEmailModal').on('keyup', (function () {
            var value = $(this).val().trim().toLowerCase();
            const cityList = $('.demo-email-list-modal');
            if (value.length === 0) {
                cityList.addClass('d-none').empty();
                return;
            }
            if (value.length > 0) {
                $('.emailModalError').addClass('d-none')
            }

            if (value.length > 2 && !value.includes('@')) {
                $('.emailModalError').addClass('d-none')
                cityList.empty();
                data.forEach((domain) => {
                    const option = $('<div class="option email-option" id="email-option"></div>')
                        .attr('data-city-title', value + '@' + domain)
                        .html(`<strong data-city-title="${value + '@' + domain}" class="email-option">${value}</strong>` + '@' + domain);
                    cityList.append(option);
                });
                $('.demo-email-list-modal').removeClass('d-none');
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
                    $('.emailModalError').removeClass('d-none')
                } else {
                    $('.emailModalError').addClass('d-none')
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
            $('.demo-email-list-modal').addClass('d-none');
        }
    });

    document.addEventListener('DOMContentLoaded', function () {
        var emailLists = document.getElementsByClassName('demo-email-list-modal');

        Array.from(emailLists).forEach(function(emailList) {
            emailList.addEventListener('click', function (event) {
                var target = event.target;
                if (target.classList.contains('email-option')) {
                    var email = target.getAttribute('data-city-title');

                    emailList.classList.add('d-none');

                    var emailInput = document.querySelector('.newsLetterEmailModal');
                    if (emailInput) {
                        emailInput.value = email;
                    }
                }
            });
        });
    });

</script>
