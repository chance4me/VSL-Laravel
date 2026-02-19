export default class Binom {
    binomDetails = null;
    async init() {
        await this.getBinomDetails();
        this.fillImportantDetails();
    }

    async getBinomDetails() {
        const params = {
            uuid: BINOM_UUID,
            campaign_key: BINOM_CAMPAIGN_KEY,
            query_string: BINOM_QUERY_STRING,
            design_id: BINOM_DESIGN_ID,
            country: BINOM_COUNTRY
        };
        await $.ajax({
            type: 'GET',
            url: `/binom?${$.param(params)}`,
            cache: false,
            contentType: "application/json",
            processData: false
        })
        .done((response) => {
            this.binomDetails = response.data;
        })
        .fail((error) => {
            console.log("error:", error);
        });

        return {};
    }
    
    fillImportantDetails() {
        document.querySelector('input[name="binom_click_id"]').value = this.binomDetails.binom_click_id ?? 1;
        const countryFromUrl = (BINOM_COUNTRY ?? 'US').toUpperCase();
        if (countryFromUrl === 'ALL') {
            document.querySelector('#gtm_ap_country').value = this.binomDetails.country_code ?? 'US';
        }
    }
}

window.binom = new Binom();
window.binom.init();
