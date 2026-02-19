export default class Lander {
    customerId = null;
    customerUUID = null;
    pollingIntervalId = null;
    buyer = null;
    pollingIntervalTime = 3000; // miliseconds

    statusPending = "pending";
    statusNotSold = "not_sold";
    statusHold = "hold";
    statusSold = "sold";
    statusTimeout = "timeout";
    isFollowedUp = false;
    getCheckout = "";

    init() {
        $("#nameForm").on("submit",  (e) => {
            e.preventDefault();
            this.getGoogleClientId();
            this.getFullNameFinalStep();
            this.getUserFilledDetails();
            this.showPendingScreen();
            this.sendRequest();

            this.pollingIntervalId = setInterval(() => {
                this.checkState();
            }, this.pollingIntervalTime);
        });
    
        this.forceConsent();

        $(".teaser-screen").on("click", "button",  (e) => {
            window.location.href = this.getCheckout
        });

        $(".teaser-screen-finance, .teaser-screen-general, .teaser-screen-love, .teaser-screen-work").on("click", "button", (e) => {
            window.location.href = this.getCheckout
        });

    }

    /**
     *
     */
    sendRequest() {
        let form = $("#nameForm");
        let data = form.serialize();
        $.ajax({
            type: "POST",
            url: form.attr("action"),
            cache: false,
            data: data,
            processData: false,
            dataType: "json",
        })
            .done((response) => {
                if (response != "") {
                    response.success
                        ? (this.customerId = response.data.customer_id)
                        : this.showThankyouScreen();
                } else {
                    this.showDefaultThankyouScreen();
                }
            })
            .fail((error) => {
                console.log("error:", error);
            });
    }


    /**
     *
     */
    checkState() {
        if (this.customerId) {
            $.ajax({
                method: "GET",
                url: `/checkStatus/${this.customerId}`,
                dataType: "json",
            })
                .done((response) => {
                    if (response.status && response.status === this.statusSold) {
                        if (response.events && response.events.length !== 0) {
                            const eventDetails = response.events.find(event => event.event === 12);
                            console.log(eventDetails, response.events);
                            if (eventDetails !== undefined) {
                                const amount = eventDetails.property?.payout ?? 0;
                                const currency = eventDetails.property?.currency ?? 'USD';
                                window.conversionData = {
                                    amount,
                                    currency
                                };
                                this.dispatchLeadEvent();
                            }
                        }
                    }

                    if (typeof initiateLoader === 'function') {
                        const intervalLoaderId = setInterval(() => {
                            if (executedAnimationLoader) {
                                this.checkStateResponseHandle(response);
                                clearInterval(intervalLoaderId);
                            }
                        }, 3000);
                    } else {
                        this.checkStateResponseHandle(response);
                    }
                })
                .fail((error) => {
                    console.log("error", error);
                })
                .always(() => {
                    //
                });
        }
    }

    /**
     *
     */
    showPendingScreen() {
        gotoNextStep(".gtm-screen-email", ".gtm-screen-pending");
        $("body").css("overflow", "visible");

        if (typeof initiateLoader === 'function') {
            initiateLoader();
        }
    }

    /**
     *
     */
    showThankyouScreen() {
        gotoNextStep(".gtm-screen-pending", ".gtm-screen-thankyou");
        $("#dynamicThankYouPage").removeClass("d-none");
        $("body").css("overflow", "visible");
    }

    showDefaultThankyouScreen() {
        gotoNextStep(".gtm-screen-pending", ".gtm-screen-thankyou");
        $("#defaultThankYouPage").removeClass("d-none");
        $("body").css("overflow", "visible");
    }

    showMsisdnScreen() {
        gotoNextStep(".gtm-screen-pending", ".gtm_ap_screen_msisdn");
        $("body").css("overflow", "visible");
    }

    monitorFollowupState() {
        // If the msisdn field is exposed for atleast 30 secs
        // You can start the polling since the lead will now be sold to the next buyer
        const self = this;
        setTimeout(function() {
            if (this.isFollowedUp === true) {
                return;
            }

            clearInterval(self.pollingIntervalId);
            self.pollingIntervalId = setInterval(() => self.checkState(), self.pollingIntervalTime)
        }, 30000); // 30 seconds
    }

    /**
     *
     */
    thankyouScreenWasSeen() {
        if (this.customerId) {
            $.ajax({
                method: "GET",
                url: `/updateThankyou/${this.customerId}`,
                dataType: "json",
            })
                .done((response) => {
                    //
                })
                .fail((error) => {
                    console.log("error", error);
                })
                .always(() => {
                    //
                });
        }
    }

    /**
     *
     */
    handleResponse(response) {
        if (response.type) {
            switch (response.type) {
                case "page":
                    this.showDefaultThankyouScreen();
                    break;
                case "redirect":
                    let bclid = $("input[name='binom_click_id']").val();

                    var exit_url = response.data.url;
                    exit_url = exit_url.replace("{bclid}", bclid);

                    if (exit_url.indexOf('teaser') !== -1) {
                        window.location.href = exit_url;
                    } else {
                        this.showTeaserScreen();
                        this.getCheckout = exit_url;
                    }
                    break;
            }
        } else {
            switch (response.data.type) {
                case "page":
                    this.showDefaultThankyouScreen();
                    break;
                case "redirect":
                    let bclid = $("input[name='binom_click_id']").val();

                    var exit_url = response.data.url;
                    exit_url = exit_url.replace("{bclid}", bclid);

                    if (exit_url.indexOf('teaser') !== -1) {
                        window.location.href = exit_url;
                    } else {
                        this.showTeaserScreen();
                        this.getCheckout = exit_url;
                    }
                    break;
            }
        }
    }

    handleHoldStatus(response) {
        this.buyer = response.buyer ?? response.data.buyer;
        this.showMsisdnScreen();
        this.monitorFollowupState();
    }

    /**
     * Push custom events to GTM
     */
    sendGtmData(status, events) {
        if (status === this.statusPending) {
            return;
        }

        window.dataLayer = window.dataLayer || [];
        window.dataLayer.push({
            event: "sell_status",
            gtm_status: status,
        });

        for (let key in events) {
            let value = events[key];
            let dataObject = {
                event: `sell_event_${value["event"]}`,
                bid: value["bid"],
            };
            window.dataLayer.push(dataObject);
        }
    }

    /**
     *
     */
    stopPolling() {
        clearInterval(this.pollingIntervalId);
    }
    /**
     * Get Google Client ID from _ga cookie and assign it to the input
     */
    getGoogleClientId() {
        console.log('get client_id');
        let googleClientId = '';
        let $element = $('input[name="googleClientId"]');
        let cookieMatch = document.cookie.match(/_ga=(.+?);/);
        console.log('google info: ' + cookieMatch);
        if (cookieMatch) {
            let googleClientId = cookieMatch[1].split('.').slice(-2).join(".");

            if ($element.length && $element.val() === '' && googleClientId !== '') {
                $element.val(googleClientId);
            }
        } else {
            let customCookieMatch = document.cookie.match(/ga_custom_client_id=(.+?);/);
            if (customCookieMatch) {
                googleClientId = customCookieMatch[1]; // Use the ga_custom_client_id value directly
                if ($element.length && $element.val() === '' && googleClientId !== '') {
                    $element.val(googleClientId);
                }
            }

        }
    }

    thankyouScreenDynamicValue(response) {

        if (response.buyer != null && response.buyer.config.product) {

            var language = $("input[name='language']").val().toLowerCase();

            if (response.buyer.config.picture == "Celeste" && language == "fr") {
                var brandImg =
                    "/landers/sets/brandface/" +
                    (response.buyer.config.picture ?? "Celeste") +
                    "_fr.png";
            } else {
                var brandImg =
                    "/landers/sets/brandface/" +
                    (response.buyer.config.picture ?? "blank") +
                    ".png";
            }

            const productName = response.buyer.config.product?.[language] ?? "";
            var brandName = response.buyer.config.name ?? "Christin";

            if (language == 'es' && brandName == 'Marie & Christian') {
                brandName = "Maria & Christian";
            } else if (language == 'fr' && brandName == 'Marie & Christian') {
                brandName = "Marie & Christian";
            } else if (language == 'en' && brandName == 'Marie & Christian') {
                brandName = "Mary & Christian";
            } else if (language == 'de' && brandName == 'Marie & Christian') {
                brandName = "Mary & Christian";
            } else if (language == 'pt' && brandName == 'Marie & Christian') {
                brandName = "Mary & Christian";
            } else {
                brandName = response.buyer.config.name ?? "Christin";
            }

            $(".brandName").html(brandName);
            $(".brandImg").attr("src", brandImg);
            $(".configProductName").html(productName);

            var availableLogo = ["Celeste", "Magellan", "MC", "Viktoria", "SM", "Shakira", "Serena" ,"Astronet", "Chris","Marie","Gloria","Esmeralda","Shakira_Email"];

            if (language == "fr" || language == "es") {
                if (availableLogo.includes(response.buyer.config.picture)) {
                    var ShowTempId = "#" + response.buyer.config.picture;
                    $(ShowTempId).removeClass('d-none');
                } else {
                    $("#Celeste").removeClass('d-none');
                }

            } else {
                var multi_lang = ["MC", "SM", "Cleopatra"];

                var pronounce = {
                    en: [
                        {multi_lang: " our "},
                        {multi_me: " us "},
                        {multi_i: "We "},
                        {multi_iam: " We're "},
                        {multi_ive: " we've "},
                    ]
                };
                if (response.buyer.config.name == 'Cleopatra') {
                    $('.product_pronounce').html(' your ');
                    var pronounce = {
                        en: [
                            {multi_lang: " your "},
                            {multi_me: " me "},
                            {multi_i: "I "},
                            {multi_iam: " I’m "},
                            {multi_ive: " I’ve "},
                        ]
                    };
                }
                if (multi_lang.includes(response.picture) && language == 'en') {
                    $(".multi_lang").html(pronounce?.[language][0].multi_lang);
                    $(".multi_me").html(pronounce?.[language][1].multi_me);
                    $(".multi_i").html(pronounce?.[language][2].multi_i);
                    $(".multi_iam").html(pronounce?.[language][3].multi_iam);
                    $(".multi_ive").html(pronounce?.[language][4].multi_ive);
                }

            }


            if (availableLogo.includes(response.buyer.config.picture)) {
                var brandLogo = "/landers/sets/brandlogo/" + language + "/" + response.buyer.config.picture + ".png";

                $.ajax({
                    type: "HEAD",
                    async: true,
                    url: brandLogo,
                }).done(function () {
                    $(".brandLogo").attr("src", brandLogo);
                })
                    .fail(function () {
                        $(".brandLogo").addClass("d-none");
                    });
            } else {
                $(".brandLogo").addClass("d-none");
            }

            if(response.name == "Lydia" || response.name == "Astronet" || response.name == "Serena" || response.name == "Chris" || response.name == "Gloria" || response.name == "Marie" || response.name == "Esmeralda" || response.name == "Shakira_Email"){
                let showDivId = '#'+ response.name;

                if ($(showDivId).length) {
                    $("#default").addClass('d-none');
                    $(showDivId).removeClass('d-none');
                }
                else {
                    $("#default").removeClass('d-none');    
                }
            }else{
                $("#default").removeClass('d-none');
            }

            if(response.name != "Astronet"){
                $("#Astronet").addClass('d-none');
            }
            
            // Check if there is a confirmationPage HTML in the response
            if (response.buyer.config.confirmationPage && response.ab_test_confirmation_page_is_active && response.confirmation_page != "default") {
                // Fill the #confirmationpage div with the provided HTML
                $(".gtm-screen-thankyou").html(response.confirmationPage);
                this.showThankyouScreen();
                $("#dynamicThankYouPage").removeClass("d-none");
                $("#defaultThankYouPage").hide();
                

                if(response.confirmation_page == "v1") {
                    $('#imp_notice_modal').modal('show');
                }
                
            } else {
                // Show the default thank you page if no HTML is provided
                this.showThankyouScreen();
                $("#defaultThankYouPage").hide();
            }


        } else {
            this.handleResponse(response);
        }
    }

    getFullNameFinalStep() {
        let firstName = $("input[name=first_name]").val();
        let lastName = $("input[name=last_name]").val();
        $(".configName").html(firstName + " " + lastName);
    }

    forceConsent() {
        const nameScreen = document.querySelector('.gtm_ap_screen_name');
        if (!nameScreen) {
            return;
        } 

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) { // Visible
                    // No CMP
                    if (window.__cmp === undefined) {
                        return;
                    }

                    const cmpData = window.__cmp('getCMPData') ?? {};
                    const lastButtonEvent = cmpData.lastButtonEvent ?? 0; // 1 = accept all
                    if (lastButtonEvent === 1) {
                        return; 
                    }

                    window.__cmp('setConsent', 1);
                }
            });
        });

        observer.observe(nameScreen);
    }

    dispatchLeadEvent() {
        if (window.conversionData === undefined) {
            return;
        }

        if (window.conversionData.amount === undefined || window.conversionData.currency === undefined) {
            return;
        }

        if (parseFloat(window.conversionData.amount) === 0) {
            return;
        }

        dataLayer.push({'event': 'generate_lead_online'});
    }

    // Get Summary Page
    showTeaserScreen() {
        gotoNextStep(".gtm-screen-pending", ".teaser-screen");
        $("body").css("overflow", "visible");
    }


    // Get Summary page Details
    getUserFilledDetails(){
        var language = $("input[name='language']").val();
        var sign = $("input[name='sign']").val();
        var gender = $("input[name='gender']:checked").val();
        var day = $("select[name='day']").val();
        var month = $("select[name='month']").val();
        var year = $("select[name='year']").val();
        var city = $("input[name='city']").val();
        var concerns = $("input[name='concerns']:checked").val();
        var fullname = $("input[name=first_name]").val()+' '+$("input[name=last_name]").val();

        // Create a full date string
        var fullDate = new Date(year, month - 1, day);
            
        // Format the birthdate (e.g., "May 15, 1990")
        var options = { year: 'numeric', month: 'long', day: 'numeric' };
        var birthdateFormatted = fullDate.toLocaleDateString('en-US', options);

        $(".getSign").html(this.getSignByLanguage(language,sign));
        $(".getGender").html(this.getGenderByLanguage(language,gender));
        $(".getDate").html(birthdateFormatted);
        $(".getCity").html(city);
        $(".getConcerns").html(this.getConcernByLanguage(language,concerns));
        $('.getUserName').html(fullname);
        // $('.getAge').html(age); 
    
        $("#selectedSign").attr("src", srcImg + "/" + sign.toLowerCase() + ".png");

    }

    getConcernByLanguage(language,concerns) {
        const getConcerns = {
            "en": {
                "work": "Work",
                "finance": "Finance",
                "love": "Love",
                "general": "General"
            },
            "fr": {
                "work": "Work",
                "finance": "Finance",
                "love": "Love",
                "general": "General"
            },
            "de": {
                "work": "Arbeit",
                "finance": "Finanzen",
                "love": "Liebe",
                "general": "General"
            },
            "es": {
                "work": "Trabajo",
                "finance": "Finanzas",
                "love": "Amor",
                "general": "General"
            },
            "pt": {
                "work": "Trabalho",
                "finance": "Finanças",
                "love": "Amor",
                "general": "Geral"
            }
        };

        return getConcerns[language][concerns];
    }

    getSignByLanguage(language,sign) {
        const getSign = {
            "aries": {
                "en": "Aries",
                "de": "Widder",
                "es": "Aries",
                "pt": "Áries",
                "fr": "Bélier"
            },
            "taurus": {
                "en": "Taurus",
                "de": "Stier",
                "es": "Tauro",
                "pt": "Touro",
                "fr": "Taureau"
            },
            "gemini": {
                "en": "Gemini",
                "de": "Zwillinge",
                "es": "Géminis",
                "pt": "Gêmeos",
                "fr": "Gémeaux"
            },
            "cancer": {
                "en": "Cancer",
                "de": "Krebs",
                "es": "Cáncer",
                "pt": "Câncer",
                "fr": "Cancer"
            },
            "leo": {
                "en": "Leo",
                "de": "Löwe",
                "es": "Leo",
                "pt": "Leão",
                "fr": "Lion"
            },
            "virgo": {
                "en": "Virgo",
                "de": "Jungfrau",
                "es": "Virgo",
                "pt": "Virgem",
                "fr": "Vierge"
            },
            "libra": {
                "en": "Libra",
                "de": "Waage",
                "es": "Libra",
                "pt": "Libra",
                "fr": "Balance"
            },
            "scorpio": {
                "en": "Scorpio",
                "de": "Skorpion",
                "es": "Escorpión",
                "pt": "Escorpião",
                "fr": "Scorpion"
            },
            "sagittarius": {
                "en": "Sagittarius",
                "de": "Schütze",
                "es": "Sagitario",
                "pt": "Sagitário",
                "fr": "Sagittaire"
            },
            "capricorn": {
                "en": "Capricorn",
                "de": "Steinbock",
                "es": "Capricornio",
                "pt": "Capricórnio",
                "fr": "Capricorne"
            },
            "aquarius": {
                "en": "Aquarius",
                "de": "Wassermann",
                "es": "Acuario",
                "pt": "Aquário",
                "fr": "Verseau"
            },
            "pisces": {
                "en": "Pisces",
                "de": "Fische",
                "es": "Piscis",
                "pt": "Peixes",
                "fr": "Poissons"
            }
        };
        

        return getSign[sign][language];
    }

    getGenderByLanguage(language,gender) {
        
        const getGender = {
            "male": {
                "en": "Male",
                "de": "Männlich",
                "es": "Hombre",
                "pt": "Homem",
                "fr": "Homme"
            },
            "female": {
                "en": "Female",
                "de": "Weiblich",
                "es": "Mujeres",
                "pt": "Mulher",
                "fr": "Femme"
            }
        };
        
        return getGender[gender][language];
    }

    checkStateResponseHandle(response) {
        if (response.status) {
            switch (response.status) {
                case this.statusSold:
                    this.thankyouScreenDynamicValue(response);
                    this.stopPolling();
                    break;

                case this.statusNotSold:
                    this.handleResponse(response);
                    this.stopPolling();
                    break;

                case this.statusHold:
                    this.handleHoldStatus(response);
                    this.stopPolling();
                    break;

                case this.statusTimeout:
                    this.showDefaultThankyouScreen();
                    this.stopPolling();
                    break;
            }
        } else {
            this.handleResponse(response);
            this.stopPolling();
        }
    }
}

window.lander = new Lander();
window.lander.init();
