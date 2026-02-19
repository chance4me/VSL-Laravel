export default class Lander {
    customerId = null;
    customerUUID = null;
    binomClickID = null;
    pollingIntervalId = null;
    pollingIntervalTime = 500;
    pollingMaxTime = 30000;

    statusPending = "pending";
    statusNotSold = "not_sold";
    statusSold = "sold";
    statusTimeout = "timeout";
    hasConsent = null;
    isAcceptTerms = null;

    shopRedirectURL = window.shopURL;
    exitOfferUrl = null;

    init() {
        
        $("#nameForm").on("submit", (e) => {
            e.preventDefault();
            this.getGoogleClientId();
            this.sendRequest();

            this.pollingStartTime = Date.now();
            this.pollingIntervalId = setInterval(() => {
                this.checkState();
            }, this.pollingIntervalTime);
        });
    }

    
   
    sendRequest() {
        let form = $("#nameForm");
        let data = form.serialize();

        if ($("[name='additional_info[]']").length > 0) {
            let additional_info = $("[name='additional_info[]']").val();

           let  _token = $('input[name="_token"]').val();
           let uuid = $('input[name="uuid"]').val();
           let design_id = $('input[name="design_id"]').val();
           let placement = $('input[name="placement"]').val();
           let country = $('input[name="country"]').val();
           let language = $('input[name="language"]').val();
           let visit = $('input[name="visit"]').val();
           let binom_click_id = $('input[name="binom_click_id"]').val() || '';
           let queryString = $('input[name="queryString"]').val();
           let googleClientId = $('input[name="googleClientId"]').val();
           let email = $('input[name="email"]').val();
           let day = $('select[name="day"]').val();
           let month = $('select[name="month"]').val();
           let year = $('select[name="year"]').val();

           let requestData = {
                _token: _token,
                uuid: uuid,
                design_id: design_id,
                placement: placement,
                country: country,
                language: language,
                visit: visit,
                binom_click_id: binom_click_id,
                queryString: queryString,
                googleClientId: googleClientId,
                email: email,
                day: day,
                month: month,
                year: year,
                questions: JSON.parse(additional_info)
            };

            data = JSON.stringify(requestData);
        }
        $.ajax({
            type: "POST",
            url: form.attr("action"),
            cache: false,
            data: data,
            processData: false,
            contentType: $("[name='additional_info[]']").length > 0 ? "application/json" : "application/x-www-form-urlencoded",
            dataType: "json",
        })
        .done((response) => {
            this.hasConsent = $('input[name="hasConsent"]').val();
            this.isAcceptTerms = $("input[name='accept_terms']").val();
            this.customerUUID = response.data?.customer_uuid ?? '23a089a9-6a19-443d-b438-64678088ae14';
            this.customerId = response.data?.customer_id ?? 175;
            this.exitOfferUrl = response.data?.exit_offer_url ?? null;

            this.stopPolling();

            if(this.isAcceptTerms == "denied") {
                let $customerName = $('.configName'),
                    customerFirstname = $("input[name='first_name']").val();
                $customerName.html(customerFirstname);
    
                $(".discount_step").hide();
                $(".gtm-screen-thankyou").show();
                $("#negativeConfirmationPage").removeClass('d-none');
    
                return;
            }

            if (response.data?.redirect_on_insert && this.exitOfferUrl) {
                window.location.href = this.exitOfferUrl;
                return;
            }

            if (response.data?.ab_test_confirmation_page_is_active && response.data?.confirmationPage) {
                $(".gtm-screen-thankyou").html(response.data.confirmationPage);
                $(".discount_step").addClass('d-none');
                $(".last-screen").removeClass('d-none');
                $(".last-screen").show();
                return;
            }

            this.showLoadingScreen();

        })
        .fail((error) => {
            console.log("error:", error);
        });
    }

    showLoadingScreen() {
        $(".last-screen").addClass('d-none');
        $(".gtm-screen-pending").removeClass('d-none');

        if (typeof initiateLoader === 'function') {
            initiateLoader();
        }
    }

    hideLoadingScreen() {
        $(".gtm-screen-pending").addClass('d-none');
    }

    stopPolling() {
        clearInterval(this.pollingIntervalId);
    }

    checkState() {
        if (this.customerId === null) {
            return;
        }
        const currentTime = Date.now();
        const elapsedTime = currentTime - this.pollingStartTime;

        // Stop polling if more than 30 seconds have passed
        if (elapsedTime >= this.pollingMaxTime) {
            this.stopPolling();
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
            }

            if (response.finalized === true) {
                this.stopPolling();
                this.dispatchLeadEvent();
            }

            if (response?.status === this.statusSold) {
                this.dispatchLeadEvent();
            }

            if (typeof initiateLoader === 'function') {
                const intervalLoaderId = setInterval(() => {
                    if (executedAnimationLoader) {
                        this.hideLoadingScreen();
                        this.checkStateResponseHandle(response);
                        clearInterval(intervalLoaderId);
                    }
                }, 3000);
            } else {
                setTimeout(() => {
                    this.hideLoadingScreen();
                    this.checkStateResponseHandle(response);
                }, 2000);
            }
        })
        .fail((error) => {
            console.log("error", error);
        });
    }

    redirectToShopping(response) {
        let binom_click_id = $('input[name="binom_click_id"]').val() || 'empty';
        if (this.shopRedirectURL != '' && this.shopRedirectURL != null) {
            this.binomClickID = binom_click_id;
            let exitURL = this.shopRedirectURL;
            exitURL = exitURL.replace("{uuid}", this.customerUUID).replace("{binom_click_id}", this.binomClickID);
            window.location.href = exitURL;
        } else {

            if(response.data.type == "redirect" && response.data.url) {
                window.location.href = response.data.url;
            }else {
                if (this.exitOfferUrl) {
                    let exit_URL = this.exitOfferUrl.replace("{uuid}", this.customerUUID);
                    exit_URL = exit_URL.replace("{binom_click_id}", binom_click_id);
                    exit_URL = exit_URL.replace("{bclid}", binom_click_id);
                    window.location.href = exit_URL;
                } else {
                    let exit_URL = "https://shop.celestial-connection.com/confirmation/celestial-connection/free-horoscope/en?uuid={uuid}";
                    exit_URL = exit_URL.replace("{uuid}", this.customerUUID);
                    window.location.href = exit_URL;
                }
            }

        }
    }

    showThankyouPage(response) {
        this.stopPolling();
        $(".gtm-screen-thankyou").html(response.data.confirmationPage);
        $(".gtm-screen-thankyou").removeClass("d-none");
        $(".gtm-screen-thankyou").show();
    }

    showThankyouPageWithoutData(response) {
        this.stopPolling();
        $(".gtm-screen-thankyou").html(response.confirmationPage);
        $(".gtm-screen-thankyou").removeClass("d-none");
        $(".gtm-screen-thankyou").show();
    }

    checkStateResponseHandle(response) {
        console.log('come in checkStateResponseHandle');
        if(response.status) {
            switch (response.status) {
                case this.statusSold:
                    if (response.buyer.config.confirmationPage && response.ab_test_confirmation_page_is_active) {
                        this.showThankyouPage(response);
                    }
                    break;
                case this.statusNotSold:
                    this.redirectToShopping(response);
                    break;
            }
        }
    }

    dispatchLeadEvent() {
        console.log('Lead event dispatched.');
        dataLayer.push({'event': 'generate_lead_online'});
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

}

window.lander = new Lander();
window.lander.init();