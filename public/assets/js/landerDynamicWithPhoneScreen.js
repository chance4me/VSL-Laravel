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
        this.soldResponse = null;
        this.pollingIntervalTime = 3000;
        this.firstConsent = "false";
        this.secondConsent = "false";
        this.isAcceptTerms = null;
        this.isPhoneScreen = isPhoneScreen?? 'false';
        this.isFollowedUp = false;

        this.statusRedirect = 'redirect';
        this.statusPending = 'pending';
        this.statusNotSold = 'not_sold';
        this.statusSold = 'sold';
        this.statusHold = 'hold';
        this.statusTimeout = 'timeout';

        this.form = $('#nameForm');
        this.secondBuyerYesBtnElement = $(".secondary-buyer-btn-yes");
        this.secondBuyerNoBtnElement = $(".secondary-buyer-btn-no");
        this.thankyouScreenClassElement = $(".gtm_ap_screen_thank_you");
        this.consetIsAcceptClassElement = $(".isAccept");
        this.emailScreenClass = ".gtm-screen-email";
        this.pendingScreenClass = ".gtm-screen-pending";
        this.thankyouScreenClass = ".gtm_ap_screen_thank_you";
        this.consetScreenClass = ".content-manager-step";

        this.language = $("input[name='language']").val().toLowerCase();
    }

    init() {


        this.form.on('submit', async (e) => {
            e.preventDefault();
            this.propertyComposition.fillGoogleClientId();
            this.showPendingScreen();
            const sendLeadResponse = await this.leadComposition.sendLead(this.form.serialize());
            this.customerId = sendLeadResponse.data.customer_id;
            this.secondConsent = $("input[name='second_terms_accept']").val();
            this.firstConsent = $("input[name='first_terms_accept']").val();
            this.isAcceptTerms = $("input[name='accept_terms']").val();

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
            this.showConfirmationScreen(this.soldResponse);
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
        if (response.status === this.statusPending) {
            return;
        }

        if (response?.status === this.statusSold) {
            this.handleSold(response);
            return;
        }

        if (response?.status === this.statusHold) {
            this.handleHold(response);
            return;
        }

        if (response?.status === this.statusTimeout) {
            this.handleTimeout(response);
            return;
        }

        this.handleNotSold(response);
    }

    handleSold(response) {
        if (response.events && response.events.length !== 0) {
            const eventDetails = response.events.find(event => event.event === 12);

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
        else {
            this.showConfirmationScreen(response);
        }
        this.stopPolling();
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
            $(".gtm_ap_screen_msisdn").addClass('d-none');

            this.showThankYouScreen();
        }
    }

    handleHold(response) {
        this.buyer = response.buyer.id??'138';
        this.stopPolling();
        this.showPhoneScreen();
        this.monitorFollowupState();
    }

    handleTimeout(response) {
        this.stopPolling();

        $("#defaultThankYouPage").removeClass('d-none');
        $("#default").addClass('d-none');
        $(".gtm_ap_screen_msisdn").addClass('d-none');

        this.showThankYouScreen();
    }

    showConfirmationScreen(response) {
        if (response.buyer.config.confirmationPage && response.ab_test_confirmation_page_is_active) {
            this.thankyouScreenClassElement.html(response.confirmationPage);

            if(response.confirmation_page == "v1") {
                $('#imp_notice_modal').modal('show');
            }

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
        $(".gtm_ap_screen_msisdn").hide();
        $(".gtm_ap_screen_msisdn").addClass('d-none');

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

    showPhoneScreen() {
        this.showThankYouScreen();
        $(".gtm_ap_screen_msisdn").show();

        if (typeof window.timer === 'function') {
            window.timer();
        }
    }

    updateCustomerPhoneNumber(){
        var msisdn = $('#phoneNumber').val();
        const self = this;
        const data = {
            msisdn,
            buyer_id: this.buyer ?? 138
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
            self.isFollowedUp = true;
            self.pollingIntervalId = setInterval(async () => {
                const response = await self.leadComposition.getLeadStatus(self.customerId);
                self.handleResponse(response);
            }, self.pollingIntervalTime);

        })
        .fail((error) => {
            self.isFollowedUp = false;
            console.log("error:", error);
            $('.phoneError').html(error);
            $('.phoneError').removeClass('d-none');
        });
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
        // dataLayer.push({'event': 'generate_lead_online'});
    }

    stopPolling() {
        clearInterval(this.pollingIntervalId);
    }

    monitorFollowupState() {
        const self = this;
        setTimeout(function() {
            clearInterval(self.pollingIntervalId);
            self.pollingIntervalId = setInterval(async () => {
                const response = await self.leadComposition.getLeadStatus(self.customerId);
                self.handleResponse(response);
            }, self.pollingIntervalTime);
        }, 30000); // 30 seconds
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
}

window.lander = new Lander();
window.lander.init();
