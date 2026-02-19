/**
 * Binom Handler
 */
const binom = {
    clickInfo: null,
    async sendEvent(eventName, payout, modalConfig = {}) {
        const modalId = modalConfig.modalId ?? 'loaderModal';
        try {
            this.hideAllModals();
            this.showModal(modalId);
            
            const clickId = await this.getBinomClickid();
            const response = await fetch(`/postbacks`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    event_name: eventName,
                    binom_click_id: clickId,
                    payout: payout
                })
            });
            
            if (!response.ok) {
                this.hideModal(modalId);
                throw new Error('Postback failed');
            }
            
            this.hideModal(modalId);
        } catch (error) {
            console.log('Postback error:', error);
        }
    },

    getTuuid() {
        return TUUID ?? '';
    },

    async getClickInformation() {
        const uuid = this.getTuuid();

        const response = await fetch(`/binom/${uuid}`, {
            method: 'GET'
        });

        this.clickInfo = await response.json(); 
        return this.clickInfo;
    },

    async getBinomClickid() {
        const clickId = CLICK_ID ?? '';
        if (this.isUuid(clickId) === false) {
            return clickId;
        }

        if (this.clickInfo !== null) {
            return this.clickInfo.id ?? '';
        }

        await this.getClickInformation();
        return this.clickInfo.id ?? '';
    },

    isUuid(str) {
        const uuidRegex = /^[0-9a-f]{8}-[0-9a-f]{4}-[1-5][0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/i;
        return uuidRegex.test(str);
    },

    async getOfferLink() {
        const offerLink = OFFER_LINK ?? '';
        if (offerLink.trim() !== '') {
            return offerLink;
        }

        if (this.clickInfo !== null) {
            return this.clickInfo.offer_link ?? '';
        }

        await this.getClickInformation();
        return this.clickInfo.offer_link ?? '';
    },


    hideAllModals() {
        $('.modal').modal('hide');
    },

    showModal(modalId) {
        $('#' + modalId).modal('show');
    },

    hideModal(modalId) {
        $('#' + modalId).modal('hide');
    },
};
