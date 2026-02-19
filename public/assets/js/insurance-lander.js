export default class Lander {
    customerId = null;
    pollingIntervalId = null;
    pollingStartTime = Date.now();
    sprintIntervalTime = 2000; // Sprint polling every 2 seconds
    maxPollingTime = 30000; // Max polling time (1 minute)

    statusPending = "pending";
    statusNotSold = "not_sold";
    statusSold = "sold";
    statusTimeout = "timeout";

    exitOfferUrl = null;


    init() {
        $("#nameForm").on("submit", (e) => {
            e.preventDefault();

            this.showSpinnerLoader();

          //  this.getGoogleClientId();
            this.sendRequest();

            // Start polling every 2 seconds
            this.pollingIntervalId = setInterval(() => {
                this.checkState();
            }, this.sprintIntervalTime);
        });
    }

    trackFunnelStep(stepName) {
        window.dataLayer = window.dataLayer || [];
        window.dataLayer.push({
            event: 'funnel_step',
            step_name: stepName
        });
    }


    sendRequest() {
        let form = $("#nameForm");
        // let data = form.serialize();
        let dataArray = form.serializeArray();
        let currentDateTime = new Date().toISOString().slice(0, 19).replace('T', ' ');
        let isChecked = $("input[name='accept']").prop('checked');
        const hasInsurance = $("input[name='life_insurance']:checked").val();

        dataArray.push({ name: "consents[0][consent_type]",  value: "GDPR" });
        dataArray.push({ name: "consents[0][accept_terms]",  value: isChecked ? "1" : "0" });
        dataArray.push({ name: "consents[0][consent_time]",  value: isChecked ? currentDateTime : "" });
        dataArray.push({ name: "consents[0][control_type]",  value: "checkbox" });
        dataArray.push({ name: "already_insured", value: hasInsurance });
        dataArray.push({ name: "insurance", value: true})
        let data = $.param(dataArray);

        $.ajax({
            type: "POST",
            url: form.attr("action"),
            cache: false,
            data: data,
            processData: false,
            dataType: "json",
        })
        .done((response) => {
            this.customerId = response.data?.customer_id ?? 175;
            this.exitOfferUrl = response.data?.exit_offer_url ?? null;
        })
        .fail((error) => {
            console.log("error:", error);
        });
    }

    stopPolling() {
        clearInterval(this.pollingIntervalId);
    }

    checkState() {
        if (this.customerId === null) {
            return;
        }

        $.ajax({
            method: "GET",
            url: `/checkStatus/${this.customerId}`,
            dataType: "json",
        })
        .done((response) => {
            if (response?.status === this.statusPending) {
                return;
            }else {
                this.stopPolling();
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
                //}
                this.pageRedirect(response);
                // Fire Facebook Lead Event if the lead is sold

            }
        })
        .fail((error) => {
            console.log("error", error);
        });
    }

    pageRedirect(response) {
        window.location.href = this.exitOfferUrl;
    }


    dispatchLeadEvent() {

        // Fire Facebook Lead event at 5 5 2025 the S2S is used
        // if (typeof fbq === "function") {
        //     fbq("track", "Lead");
        // }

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

    getGoogleClientId() {
        let googleClientId = '';
        let $element = $('input[name="googleClientId"]');
        let cookieMatch = document.cookie.match(/_ga=(.+?);/);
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

    showSpinnerLoader() {
        const $btn = $(".step_8_btn");
        $btn.addClass("disabled").css("pointer-events", "none");

        if (!$btn.data("original-html")) $btn.data("original-html", $btn.html());
        const btnText = $btn.text().trim();

        $btn.html(`
            <span class="spinner-border mx-3" role="status" aria-hidden="true"></span>
            ${btnText}
        `);
    }
}

window.lander = new Lander();
window.lander.init();
