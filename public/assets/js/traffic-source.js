export default class TrafficSource {
    trafficSource = null;
    events = [];
    triggeredEvents = [];
    eventGender = 'gender';
    taboolaTs = 'taboola'; // TS = traffic source
    clickIdDom = $('input[name="binom_click_id"]');
    init() {
        this.trafficSource = this.getTrafficSourceHelper(trafficSourceConfig.name ?? '');
        this.events = trafficSourceConfig.events ?? [];
        this.addDomEvents();
    }

    addDomEvents() {
        for (const eventName of this.events) {
            if (eventName === this.eventGender) {
                $('.gtm_ap_gender_next').on('click', this.trafficSource.selectedGender);
                $('input[name="gender"]').on('click', this.trafficSource.selectedGender);
            }
        }
    }

    getTrafficSourceHelper(trafficSource) {
        if (trafficSource === this.taboolaTs) {
            return this.taboola(this);
        }    

        return {};
    }
    
    isExecutable(eventName) {
        return this.triggeredEvents.includes(eventName);
    }

    taboola(self) {
        return {
            selectedGender() {
                if (self.isExecutable(self.eventGender) === true) {
                    return;
                }

                const data = {
                    binom_click_id: self.clickIdDom.val()
                };

                self.triggeredEvents.push(self.eventGender);
                $.ajax({
                    type: "POST",
                    url: `/postback/${self.eventGender}`,
                    cache: false,
                    data: JSON.stringify(data),
                    contentType: "application/json",
                    processData: false,
                    dataType: "json",
                })
                .done((error) => {
                    self.triggeredEvents.push(self.eventGender);
                })
                .fail((error) => {
                    console.log("error:", error);
                });

            }
        }
    }
}

window.trafficSource = new TrafficSource();
window.trafficSource.init();
