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
            const sendLeadResponse = await this.leadComposition.sendLead(this.form.serialize());
            this.customerId = sendLeadResponse.data.customer_id;
            this.secondConsent = $("input[name='second_terms_accept']").val();
            this.firstConsent = $("input[name='first_terms_accept']").val();
            this.isAcceptTerms = $("input[name='accept_terms']").val();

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
        });

        this.consentComposition.forceConsent();

        // If Second Buyer Yes
        this.secondBuyerYesBtnElement.on("click", (e) => {
            this.secondaryBuyerLead();
        });

        // If Second Buyer No
        this.secondBuyerNoBtnElement.on("click", (e) => {
            this.showConfirmationScreen(this.soldResponse);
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
                this.showConfirmationScreen(this.soldResponse);
            })
            .fail((error) => {
                console.log("error", error);
            })
        }
    }

    showThankYouScreen() {
        showStep('thankyou-screen');
    }

    handleResponse(response) {
        if (response.status === this.statusPending) {
            return;
        }

        if (response?.status === this.statusSold) {
            if (response.data.type === this.statusRedirect || response.data.always_redirect === true) {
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
        // showStep(11);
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

        setTimeout(() => {
            if (response.finalized === true && response.secondary_buyer_system.ask_additional_info == true) {
                this.showSecondaryBuyerScreen(response);
            }
            else {
                this.showConfirmationScreen(response);
            }
        }, 3000);

        this.stopPolling();
    }

    handleNotSold(response) {
        this.stopPolling();

        if (response.data.type === this.statusRedirect) {
            window.location.href = response.data.url;
        }else {
            this.showThankYouScreen();
        }
    }

    showConfirmationScreen(response) {
        if (response.buyer.config.confirmationPage && response.ab_test_confirmation_page_is_active) {
            this.thankyouScreenClassElement.html(response.confirmationPage);
            this.showThankYouScreen();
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

        showStep('secondary-buyer-screen');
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

}

window.lander = new Lander();
window.lander.init();
