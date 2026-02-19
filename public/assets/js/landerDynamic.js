export default class Lander {
    constructor() {
        this.leadComposition = useLeadComposition();
        this.propertyComposition = usePropertyComposition();
        this.consentComposition = useConsentComposition();

        this.customerId = null;
        this.customerUUID = this.propertyComposition.getUuid();
        this.pollingIntervalId = null;
        this.buyer = null;
        this.buyer_landingpage_id = null;
        this.coreg_buyer_id = null;
        this.postSalesBuyerId = null;
        this.soldResponse = null;
        this.pollingIntervalTime = 3000;
        this.shortPollingIntervalTime = 300;
        this.firstConsent = "false";
        this.secondConsent = "false";
        this.isAcceptTerms = null;
        this.exitUrl = null;

        this.statusRedirect = 'redirect';
        this.statusPending = 'pending';
        this.statusNotSold = 'not_sold';
        this.statusSold = 'sold';

        this.form = $('#nameForm');
        this.secondBuyerYesBtnElement = $(".secondary-buyer-btn-yes");
        this.secondBuyerNoBtnElement = $(".secondary-buyer-btn-no");
        this.thankyouScreenClassElement = $(".gtm_ap_screen_thank_you");
        this.consetIsAcceptClassElement = $(".isAccept");
        this.emailScreenClass = ".gtm-screen-email";
        this.pendingScreenClass = ".gtm-screen-pending";
        this.thankyouScreenClass = ".gtm_ap_screen_thank_you";
        this.consetScreenClass = ".content-manager-step";
        this.newsletterCtaClass = $(".newsletterSubmit");

        this.language = $("input[name='language']").val().toLowerCase();
    }

    init() {
        this.form.on('submit', async (e) => {
            e.preventDefault();

            this.propertyComposition.fillGoogleClientId();
            this.showPendingScreen();


            let dataArray = this.form.serializeArray();

            let currentDateTime = new Date().toISOString().slice(0, 19).replace('T', ' ');
            let acceptTermsValue = $("input[name='accept_terms']").val();
            let consentType = $("input[name='consent_type']").val();

            if (consentType) {
                dataArray.push({ name: "consents[0][consent_type]", value: consentType });
                dataArray.push({ name: "consents[0][accept_terms]", value: acceptTermsValue ?? "0" });
                dataArray.push({ name: "consents[0][consent_time]", value: acceptTermsValue !== "denied" ? currentDateTime : "" });
                dataArray.push({ name: "consents[0][control_type]", value: "button" });
            }

            let formData = $.param(dataArray);

            const sendLeadResponse = await this.leadComposition.sendLead(formData);

            this.customerId = sendLeadResponse.data.customer_id;
            this.secondConsent = $("input[name='second_terms_accept']").val();
            this.firstConsent = $("input[name='first_terms_accept']").val();
            this.isAcceptTerms = $("input[name='accept_terms']").val();

            if (sendLeadResponse?.data?.redirect_on_insert && sendLeadResponse?.data?.exit_offer_url) {
                const ermRaw = sendLeadResponse?.data?.enhanced_revenue_model;
                const isEnhanced = ermRaw === true || ermRaw === 1 || ermRaw === "true";
                const delayMs = isEnhanced ? 0 : 7000;
                this.delayRedirect(sendLeadResponse.data.exit_offer_url, delayMs);
                return;
            }


            if(this.secondConsent == "false" && this.firstConsent == "false" && !this.customerId) {
                gotoNextStep(this.emailScreenClass, this.consetScreenClass);
            }else {
                if(this.isAcceptTerms == "denied") {
                    this.exitUrl = sendLeadResponse.data.exit_offer_url;
                    if(this.exitUrl == "") {
                        let $customerName = $('.configName'),
                            customerFirstname = $("input[name='first_name']").val();

                        $customerName.html(customerFirstname);

                        $("#defaultThankYouPage").removeClass('d-none');
                        $("#default").addClass('d-none');
                        gotoNextStep(this.pendingScreenClass, this.thankyouScreenClass);
                        $("body").css("overflow", "visible");
                    }else {
                        window.location.href = this.exitUrl;
                        return;
                    }

                }else {
                    this.pollingIntervalId = setInterval(async () => {
                        const response = await this.leadComposition.getLeadStatus(this.customerId);
                        this.handleResponse(response);
                    }, this.pollingIntervalTime);
                }
            }
        });

        this.consentComposition.forceConsent();

        this.secondBuyerYesBtnElement.on("click", (e) => {
            $(e.target).css("pointer-events", "none");
            this.secondaryBuyerLead();
        });

        this.secondBuyerNoBtnElement.on("click", (e) => {
            $(e.target).css("pointer-events", "none");
            $(".secondary-buyer").hide();
            if(this.postSalesBuyerId != null) {
                this.showNewsletterScreen();
            } else {
                this.showConfirmationScreen(this.soldResponse);
            }

        });

        this.consetIsAcceptClassElement.on("click", async (e) => {
            var consentVersion = $("input[name='consent_version']").val();

            if($('.content-manager-step').hasClass('stepExicuted') && consentVersion != 2) {

                var isAccept = $(e.currentTarget).data('value');
                if(isAccept == "accept") {
                    $('input[name="second_terms_accept"]').val(true);
                    this.secondConsent = $("input[name='second_terms_accept']").val();

                    if(this.firstConsent == "false") {
                        this.propertyComposition.fillGoogleClientId();
                        this.showPendingScreen();
                        gotoNextStep(this.consetScreenClass, this.pendingScreenClass);
                        const sendLeadResponse = await this.leadComposition.sendLead(this.form.serialize());
                        this.customerId = sendLeadResponse.data.customer_id;
                        if(sendLeadResponse.data.redirect_on_insert) {
                            this.customerId = null;
                            this.handleResponse(sendLeadResponse);
                        }
                    }

                    if(this.customerId){
                        this.updateCustomerConsent();

                        this.pollingIntervalId = setInterval(async () => {
                            const response = await this.leadComposition.getLeadStatus(this.customerId);
                            this.handleResponse(response);
                        }, this.pollingIntervalTime);
                    }

                    gotoNextStep(this.consetScreenClass, this.pendingScreenClass);
                }
                else{
                    $('.termsError').show();
                }
            }
        });

        this.newsletterCtaClass.on("click", (e) => {
            $(e.target).css("pointer-events", "none");
            this.newsletterSubmit();
        });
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
                this.showConfirmationScreen(this.soldResponse);
                if(this.postSalesBuyerId != null) {
                    this.showNewsletterScreen();
                } else {
                    this.showConfirmationScreen(this.soldResponse);
                }
            })
            .fail((error) => {
                console.log("error", error);
            })
        }
    }

    newsletterSubmit() {
        if (this.customerId) {
            let requestData = {
                customerId: this.customerId,
                buyerId: this.postSalesBuyerId
            };

            let data = JSON.stringify(requestData);

            $.ajax({
                method: "POST",
                url: `/post-sales`,
                cache: false,
                data: data,
                processData: false,
                contentType: "application/json",
            })
            .done((response) => {
                $(".newsletter-screen").hide();
                this.showConfirmationScreen(this.soldResponse);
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
        });
    }

    showPendingScreen() {
        gotoNextStep(this.emailScreenClass, this.pendingScreenClass);
        $("body").css("overflow", "visible");

        if (typeof initiateLoader === 'function') {
            initiateLoader();
        }
    }

    showThankYouScreen() {
        if (typeof initiateLoader === 'function') {
            const intervalForLoader = setInterval(() => {
                if (executedAnimationLoader) {
                    gotoNextStep(this.pendingScreenClass, this.thankyouScreenClass);
                    $("body").css("overflow", "visible");
                    clearInterval(intervalForLoader);
                    $(".diclaimer-top-bar").removeClass('d-none');
                    this.showConfirmationPageHorizontalAds();
                }
            }, 3000);
        }else {
            gotoNextStep(this.pendingScreenClass, this.thankyouScreenClass);
            $("body").css("overflow", "visible");
            $(".diclaimer-top-bar").removeClass('d-none');
            this.showConfirmationPageHorizontalAds();
        }

    }

    handleResponse(response) {

        if (response?.data?.redirect_on_insert && response?.data?.exit_offer_url) {
            console.log("redirect_on_insert");
            this.stopPolling();
            window.location.href = response.data.exit_offer_url;
            return;
        }

        if (response.status === this.statusPending) {
            return;
        }

        if (response?.status === this.statusSold) {
            if (response.data.type === this.statusRedirect || response.data.always_redirect === true) {
                console.log(response);
                this.stopPolling();
                window.location.href = response.data.url;
                return;
            }else {
                this.handleSold(response);
                return;
            }
        }

        this.handleNotSold(response);
    }

    handleSold(response) {
        if (response.events && response.events.length !== 0) {
            const eventDetails = response.events.find(event => event.event === 12);
            this.postSalesBuyerId = response.post_sales_buyer_id;
            this.soldResponse = response;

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

        if (response.finalized === true && response.secondary_buyer_system.ask_additional_info == true) {
            this.showSecondaryBuyerScreen(response);
        }
        else if(response.post_sales_buyer_id) {
            this.showNewsletterScreen();
        }
        else {
            this.showConfirmationScreen(response);
        }
        this.stopPolling();

        // Lead sold then call smartNews Event
        this.fireSmartNewsEvent();
    }

    handleNotSold(response) {
        this.stopPolling();

        if (response.data.type === this.statusRedirect) {
            if (typeof initiateLoader === 'function') {
                const intervalForLoader = setInterval(() => {
                    if (executedAnimationLoader) {
                        $("body").css("overflow", "visible");
                        clearInterval(intervalForLoader);
                        window.location.href = response.data.url;
                        return;
                    }
                }, 3000);
            }else {
                window.location.href = response.data.url;
                return;
            }
        }else {
            let $customerName = $('.configName'),
                customerFirstname = response.firstname ?? '';

            $customerName.html(customerFirstname);

            $("#defaultThankYouPage").removeClass('d-none');
            $("#default").addClass('d-none');

            this.showThankYouScreen();
        }
    }

    showConfirmationScreen(response) {
        const buyerConfig = response?.buyer?.config;
        const hasConfirmationPage = buyerConfig?.confirmationPage;

        if (hasConfirmationPage && response.ab_test_confirmation_page_is_active) {
            this.thankyouScreenClassElement.html(response.confirmationPage);

            if(response.confirmation_page == "v1") {
                $('#imp_notice_modal').modal('show');
            }

        }else if (!buyerConfig || hasConfirmationPage === false) {
            let $customerName = $('.configName'),
                customerFirstname = response.firstname ?? '';

            $customerName.html(customerFirstname);

            $("#defaultThankYouPage").removeClass('d-none');
            $("#defaultThankYouPage").show();
            $("#dynamicThankYouPage").addClass('d-none');
            $("#default").addClass('d-none');

            this.showThankYouScreen();

            return;

        }else {

            if (typeof initiateLoader === 'function') {
                const intervalForLoader = setInterval(() => {
                    if (executedAnimationLoader) {
                        $("#dynamicThankYouPage").removeClass('d-none');
                        $("#dynamicThankYouPage").show();
                        $(".gtm-screen-thankyou").show();
                        $("body").css("overflow", "visible");
                        clearInterval(intervalForLoader);
                    }
                }, 3000);
            }else {
                $("#dynamicThankYouPage").removeClass('d-none');
                $("#dynamicThankYouPage").show();
                $(".gtm-screen-thankyou").show();
            }

            if (response.buyer.config && Object.keys(response.buyer.config).length > 0) {
                let showDivId = '#'+ response.buyer.config.name;
                let $brandImg = $('.brandImg'),
                    $brandLogo = $('.brandLogo'),
                    $configProductName = $('.configProductName'),
                    $brandName = $('.brandName'),
                    $customerName = $('.configName');

                let config = response.buyer.config;

                let language = $("input[name='language']").val().toLowerCase(),
                    name = config.name ?? 'default',
                    customerFirstname = response.firstname ?? '',
                    picture = config.picture === "" ? null : "/landers/sets/brandface/" + config.picture ?? 'blank',
                    product = config.product[language] ?? 'Product Name';

                    picture === null ? $brandImg.addClass('d-none') : $brandImg.attr('src', picture+ '.png');
                    $brandLogo.addClass('d-none');
                    $configProductName.html(product);
                    $brandName.html(name);
                    $customerName.html(customerFirstname);

                if ($(showDivId).length) {
                    $("#default").addClass('d-none');
                    $(showDivId).removeClass('d-none');
                }
                else {
                    $("#default").removeClass('d-none');
                }

            }else {
                let $customerName = $('.configName'),
                    customerFirstname = response.firstname ?? '';

                $customerName.html(customerFirstname);

                $("#defaultThankYouPage").removeClass('d-none');
                $("#default").addClass('d-none');
            }

        }

        this.showThankYouScreen();

    }

    showSecondaryBuyerScreen(response) {

        let question_text = response.secondary_buyer_system.coreg_buyer.question_text_translations ?? 'Secondary Buyer Question'

        if (response.secondary_buyer_system.coreg_buyer.question_text_translations && response.secondary_buyer_system.coreg_buyer.question_text_translations.hasOwnProperty(this.language)) {
            question_text = response.secondary_buyer_system.coreg_buyer.question_text_translations[this.language];
        }

        if(response.secondary_buyer_system.coreg_buyer.content_config?.buttons) {
            this.secondBuyerYesBtnElement.html(response.secondary_buyer_system.coreg_buyer.content_config.buttons[this.language].Yes);
            this.secondBuyerNoBtnElement.html(response.secondary_buyer_system.coreg_buyer.content_config.buttons[this.language].No);
        }

        $(".question_text").html(question_text);

        this.buyer_landingpage_id = response.secondary_buyer_system.buyer_landingpage_id;
        this.coreg_buyer_id = response.secondary_buyer_system.coreg_buyer.id;

        this.soldResponse = response;

        this.showThankYouScreen();
        $(".secondary-buyer").show();
    }

    showNewsletterScreen() {
        this.showThankYouScreen();
        $(".newsletter-screen").show();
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

        // Check if URL contains gclid, wbraid, or gbraid
        const urlParams = new URLSearchParams(window.location.search);
        const hasGclid = urlParams.has('gclid');
        const hasWbraid = urlParams.has('wbraid');
        const hasGbraid = urlParams.has('gbraid');

        // Push leadSold event to GTM Data Layer
        window.dataLayer = window.dataLayer || [];
        window.dataLayer.push({
            event: 'leadSold',
            value: parseFloat(window.conversionData.amount),
            currency: window.conversionData.currency
        });
        window.dataLayer.push({'event': 'generate_lead_online'});
    }

    stopPolling() {
        clearInterval(this.pollingIntervalId);
    }

    showConfirmationPageHorizontalAds() {
        // $('.gtm-screen-thankyou').after(`
        //     <ins class="adsbygoogle"
        //      style="display:block"
        //      data-ad-client="ca-pub-3920406489080080"
        //      data-ad-slot="2795934785"
        //      data-ad-format="auto"
        //      data-full-width-responsive="true"></ins>
        //  `);
        //  (adsbygoogle = window.adsbygoogle || []).push({});
        $('.horizontal-adv').addClass('d-none'); // Hide in confirmation page
        $('.disclaimer').css('margin-top', '30px');
    }

    delayRedirect(url, delayMs = 5000) {
        setTimeout(() => {
            this.stopPolling();
            window.location.href = url;
        }, delayMs);
    }

    fireSmartNewsEvent() {
        try {
            if (window.SmartnewsAds && typeof SmartnewsAds.p === "function") {
                SmartnewsAds.p("bcd0be7c1eef6536a01e67f0", "CompleteRegistration");
            }
        } catch (e) {
            console.error("SmartNews event error:", e);
        }
    }


}

window.lander = new Lander();
window.lander.init();
