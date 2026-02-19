export default class Lander {
    customerId = null;
    customerUUID = null;
    pollingIntervalId = null;
    buyer = null;
    buyer_landingpage_id = null;
    coreg_buyer_id = null;
    soldResponse = null;
    pollingIntervalTime = 3000; // miliseconds

    statusPending = "pending";
    statusNotSold = "not_sold";
    statusHold = "hold";
    statusSold = "sold";
    statusTimeout = "timeout";
    secondConsent = null;
    firstConsent = null;
    isFollowedUp = false;
    response = null;

    init() {

        $("#nameForm").on("submit",  (e) => {
            e.preventDefault();
            this.getGoogleClientId();
            this.getFullNameFinalStep();
            this.sendRequest();

            this.pollingIntervalId = setInterval(() => {
                this.checkState();
            }, this.pollingIntervalTime);

            gotoNextStep('.gtm_ap_screen_email', '.content-manager-step');

        });

        $(".isAccept").on("click", (e) => {
            if($('.content-manager-step').hasClass('stepExicuted')) {
                var isAccept = $(e.currentTarget).data('value');

                if(isAccept == "accept") { 
                    $('input[name="second_terms_accept"]').val(true);
                    this.secondConsent = $("input[name='second_terms_accept']").val();
                    this.firstConsent = $("input[name='first_terms_accept']").val();
                    
                    if(this.firstConsent == "false"){
                        this.sendRequest();
                        this.getFullNameFinalStep();
                        
                        this.pollingIntervalId = setInterval(() => {
                            this.checkState();
                        }, this.pollingIntervalTime);
                    }

                    var self = this;

                    gotoNextStep(".content-manager-step", ".gtm-screen-pending");

                    if (typeof initiateLoader === 'function') {
                        initiateLoader();
                    }

                    setTimeout(function() {
                        self.updateCustomerConsent();
                    }, 1000);

                    setTimeout(function() {
                        self.responceHanldleAfterConsent(self.response);
                    }, 15000);

                }
                else{
                    $('.termsError').show();
                }
            }
        });

        $("#btnAddMsisdn").on("click", (e) => {
            e.preventDefault();
            var phone = $('#gtm_ap_msisdn').val();
            var digitsRegex = /^[0-9]+$/;
            if(!digitsRegex.test(phone)){
                $('.phoneError').removeClass('d-none');
            }else{
                $(".phoneScreen").addClass('d-none');
                $('.phoneError').addClass('d-none');
                gotoNextStep(".gtm_ap_screen_msisdn", ".gtm-screen-pending");
                this.addMsisdnRequest();
            }

        });

        this.forceConsent();

        $(".secondary-buyer-btn-yes").on("click", (e) => {
            this.secondaryBuyerLead();
        });

        $(".secondary-buyer-btn-no").on("click", (e) => {
            $(".secondary-buyer").hide();
            this.thankyouScreenDynamicValue(this.soldResponse);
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
                console.log(response);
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
     addMsisdnRequest() {
        let msisdnTxtDom = $("#gtm_ap_msisdn");
         const msisdn = msisdnTxtDom.val() === undefined ? '' : msisdnTxtDom.val().trim();
        const data = {
            msisdn,
            buyer_id: this.buyer.id ?? null
        };
        $.ajax({
            type: "POST",
            url: `/msisdn/${this.customerId}`,
            cache: false,
            data: JSON.stringify(data),
            contentType: "application/json",
            processData: false,
            dataType: "json",
        })
        .done((response) => {
            const self = this;
            self.isFollowedUp = true;
            self.pollingIntervalId = setInterval(() => self.checkState(), self.pollingIntervalTime);

        })
        .fail((error) => {
            self.isFollowedUp = false;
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

                    if(response.status === this.statusSold || response.status === this.statusNotSold) {
                        this.response = response;
                        this.stopPolling();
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

    responceHanldleAfterConsent(response){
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
    }

    /**
     *
     */
    showPendingScreen() {
        gotoNextStep(".gtm-screen-email", ".gtm-screen-pending");
        $("body").css("overflow", "visible");

        if (typeof initiateLoader === 'function') {
            console.log("loader start");
            initiateLoader();
        }
    }

    /**
     *
     */
    showThankyouScreen() {
        console.log("come");
        // $('.gtm-screen-pending').hide();
        // gotoNextStep('.gtm-screen-email', '.gtm-screen-thankyou');
        this.thankyouScreenWasSeen();
        gotoNextStep(".gtm-screen-pending", ".gtm-screen-thankyou");
        $("#dynamicThankYouPage").removeClass("d-none");
        $("body").css("overflow", "visible");
    }

    showDefaultThankyouScreen() {

        this.thankyouScreenWasSeen();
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
            if (self.isFollowedUp === true) {
                self.stopPolling();
                return;
            }

            clearInterval(self.pollingIntervalId);
            gotoNextStep(".gtm_ap_screen_msisdn", ".gtm-screen-pending");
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
                    //$('#end-content').html(data.html);
                    this.showDefaultThankyouScreen();
                    break;
                case "redirect":
                    //console.log('redirecting to: ', response.data.url);
                    window.location.href = response.data.url;
                    break;
            }
        } else {
            switch (response.data.type) {
                case "page":
                    //$('#end-content').html(data.html);
                    this.showDefaultThankyouScreen();
                    break;
                case "redirect":
                    //console.log('redirecting to: ', response.data.url);
                    window.location.href = response.data.url;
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

            var availableLogo = ["Celeste", "Magellan", "MC", "Viktoria", "SM", "Serena" ,"Astronet", "Chris","Marie","Gloria","Esmeralda","Arcanera"];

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

            if(response.name == "Lydia" || response.name == "Astronet" || response.name == "Serena" || response.name == "Chris" || response.name == "Gloria" || response.name == "Marie" || response.name == "Esmeralda" || response.name == "Shakira_Email" || response.name == "Arcanera" || response.buyer.config.name == "Thalia" || response.buyer.config.name == "Seraphine"  || response.buyer.config.name == "Shana"){
                let showDivId = '#'+ response.buyer.config.name;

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

            if(response.buyer.config.name == "Arcanera" || response.name == "Arcanera")
            {
                $("#default").addClass('d-none');
                $("#Arcanera").removeClass('d-none');
            }

            if(response.buyer.config.name == "Sofia" || response.id == 172)
            {
                $("#default").addClass('d-none');
                $("#Sofia").removeClass('d-none');
            }

            if(response.buyer.config.name == "FengLi" || response.id == 173)
            {
                $("#default").addClass('d-none');
                $("#FengLi").removeClass('d-none');
            }

            if(response.buyer.config.name == "Shakira") {
                $("#Celeste").addClass('d-none');
                $("#default").addClass('d-none');
                $("#Shakira").removeClass('d-none');
            }
            
            // Check if there is a confirmationPage HTML in the response
            if (response.buyer.config.confirmationPage && response.ab_test_confirmation_page_is_active && response.confirmation_page != "default") {
                // Fill the #confirmationpage div with the provided HTML
                $(".gtm-screen-thankyou").html(response.confirmationPage);
                $("#dynamicThankYouPage").removeClass("d-none");
                $("#defaultThankYouPage").hide();
                this.showThankyouScreen();

                if(response.confirmation_page == "v1") {
                    $('#imp_notice_modal').modal('show');
                }
                
            } else {
                // Show the default thank you page if no HTML is provided
                this.showThankyouScreen();
                $("#defaultThankYouPage").hide();
            }

            $(".zodiacSign").html($('input[name="sign"]').val() ? '' : 'Aries');
            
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

    secondaryBuyerLead() {
        
        if (this.customerId) {
            let nowDateTime = new Date();
            let accept_terms = nowDateTime.toISOString().slice(0, 19).replace('T', ' ');

            let requestData = {
                buyer_landingpage_id: this.buyer_landingpage_id,
                accept_terms: accept_terms,
                coreg_buyer_id: this.coreg_buyer_id

            };
    
            let data = JSON.stringify(requestData);

            $.ajax({
                method: "POST",
                url: `/sell-coreg/${this.customerId}`,
                cache: false,
                data: data,
                processData: false,
                contentType: "application/json",
            })
            .done((response) => {
                $(".secondary-buyer").hide();
                this.thankyouScreenDynamicValue(this.soldResponse);
            })
            .fail((error) => {
                console.log("error", error);
            })
        }
    }

    updateCustomerConsent() {
        var now = new Date();
        var dateTimeString = now.toISOString().slice(0, 19).replace("T", " ");
    
        const data = {
            first_terms_accept: this.firstConsent ?? false,
            second_terms_accept: this.secondConsent ?? false,
            accept_terms_type: 2,
            accept_terms: dateTimeString,
        };

        const formData = new URLSearchParams(data).toString();
    
        $.ajax({
            type: "POST",
            url: `/customer/update/consent/${this.customerId??8798537}`,
            cache: false,
            data: formData,
            contentType: "application/x-www-form-urlencoded",
            processData: true,
            dataType: "json",
        })
        .done((response) => {
            console.log(response);
        })
        .fail((error) => {
            console.log("error:", error);
        });
    }

    checkStateResponseHandle(response) {
        if (response.status) {
            // this.sendGtmData( Removed by HJT  @6-9-2023
            //     response.status,
            //     response.events ? response.events:null,
            // );
            switch (response.status) {
                case this.statusSold:
                    if (response.finalized === true) {
                        if (response.secondary_buyer_system.ask_additional_info == true) {
                            let language = $("input[name='language']").val().toLowerCase();

                            let question_text = response.secondary_buyer_system.coreg_buyer.question_text_translations ?? 'Secondary Buyer Question'

                            if (response.secondary_buyer_system.coreg_buyer.question_text_translations && response.secondary_buyer_system.coreg_buyer.question_text_translations.hasOwnProperty(language)) {
                                question_text = response.secondary_buyer_system.coreg_buyer.question_text_translations[language];
                            }

                            $(".question_text").html(question_text);

                            this.buyer_landingpage_id = response.secondary_buyer_system.buyer_landingpage_id;
                            this.coreg_buyer_id = response.secondary_buyer_system.coreg_buyer.id;

                            gotoNextStep(".gtm-screen-pending", ".gtm-screen-thankyou");
                            $(".secondary-buyer").show();

                            this.soldResponse = response;
                        } else {
                            this.thankyouScreenDynamicValue(response);
                        }
                        this.stopPolling();
                    } else {
                        this.thankyouScreenDynamicValue(response);
                        this.stopPolling();
                    }
                    break;
                case this.statusNotSold:
                    this.handleResponse(response);
                    this.stopPolling();
                    break;
                case this.statusHold:
                    if (response.buyer.phone_request_form == true) {
                        $('#buyerId').val(response.buyer.id);
                        $('#customerId').val(this.customerId);

                        let brandName = response.buyer.brand_name ?? '',
                            brandImg = "/landers/sets/brandface/" + response.buyer.picture + ".png" ?? 'blank.png',
                            buyerTemplate = `#${response.buyer.buyer_template}` ?? '',
                            defaultTemplate = "#defaultThankYouPage";

                        $(".brandName").html(brandName);
                        $(".brandImg").attr("src", brandImg);

                        if (buyerTemplate !== '') {
                            $(defaultTemplate).hide();
                            this.showThankyouScreen();
                            $(buyerTemplate).removeClass("d-none");
                            this.buyer = response.buyer ?? response.data.buyer;
                            this.monitorFollowupState();
                        } else {
                            $(defaultTemplate).show();
                            $(defaultTemplate).removeClass('d-none');
                        }

                    } else {
                        this.handleHoldStatus(response);
                    }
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
