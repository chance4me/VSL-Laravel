export default class Lander {
    statusPending = "pending";
    statusNotSold = "not_sold";
    statusSold = "sold";
    statusTimeout = "timeout";

    init() {
        $(".newsletterPageForm").on("submit", (e) => {
            console.log('page form submitted');
            let form = $(".newsletterPageForm");
            e.preventDefault();
            this.getGoogleClientId();
            this.sendRequest(form);
        });

        $(".newsletter_form_modal").on("submit", (e) => {
            console.log('modal form submitted');
            let form = $(".newsletter_form_modal");
            e.preventDefault();
            this.getGoogleClientId();
            this.sendRequest(form);
        });
    }

    sendRequest(form) {
        let formType = form.find('input[name="formType"]').val();
        console.log(formType);

        let  _token = form.find('input[name="_token"]').val();
        let uuid = form.find('input[name="uuid"]').val();
        let design_id = form.find('input[name="design_id"]').val();
        let placement = form.find('input[name="placement"]').val();
        let country = form.find('input[name="country"]').val();
        let language = form.find('input[name="language"]').val();
        let visit = form.find('input[name="visit"]').val();
        let binom_click_id = form.find('input[name="binom_click_id"]').val() || '';
        let queryString = form.find('input[name="queryString"]').val();
        let googleClientId = form.find('input[name="googleClientId"]').val();
        let email = form.find('input[name="email-page"]').val();
        let day = form.find('select[name="date"]').val();
        let month = form.find('select[name="month"]').val();
        let year = form.find('select[name="year"]').val();
        let first_name = form.find('input[name="newsletterPageFirstName"]').val();
        let website = form.find('input[name="website"]').val();

        if(formType == "popup") {
             _token = form.find('input[name="_token"]').val();
            uuid = form.find('input[name="uuid"]').val();
            design_id = form.find('input[name="design_id"]').val();
            placement = form.find('input[name="placement"]').val();
            country = form.find('input[name="country"]').val();
            language = form.find('input[name="language"]').val();
            visit = form.find('input[name="visit"]').val();
            binom_click_id = form.find('input[name="binom_click_id"]').val() || '';
            queryString = form.find('input[name="queryString"]').val();
            googleClientId = form.find('input[name="googleClientId"]').val();
            email = form.find('input[name="email-modal"]').val();
            day = form.find('select[name="date"]').val();
            month = form.find('select[name="month"]').val();
            year = form.find('select[name="year"]').val();
            first_name = form.find('input[name="newsletterModalFirstName"]').val();
        }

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
            first_name: first_name,
            formType: formType,
            website: website
        };


        $.ajax({
            type: "POST",
            url: form.attr("action"),
            cache: false,
            data: requestData,
            processData: true,
            contentType: "application/x-www-form-urlencoded",
            dataType: "json",
        })
        .done((response) => {
            console.log(response);
            this.showThankyouPage(response);
        })
        .fail((error) => {
            console.log("error:", error);
        });
    }
    

    showThankyouPage(response) {
        $(".appendConfirmationPage").html(response.data.confirmationPage);
        $('#newsletter').css('margin-top', '50px');

        $('html, body').animate({
            scrollTop: $('#newsletter').offset().top
          }, 800);
        
    }

    dispatchLeadEvent() {
        console.log('Lead event dispatched.');
        dataLayer.push({'event': 'generate_lead_online'});
    }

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