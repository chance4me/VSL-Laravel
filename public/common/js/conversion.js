export default class ConversionHandler {
  isSentlead = false;

  init() {
    $('.gtm_ap_lead_btn').on('click', (e) => {
      e.preventDefault();
      if (this.isSentlead === true) {
        return;
      }

      this.dispatchLeadEvent();
      this.isSentlead = true;
    });
  }

  dispatchLeadEvent() {
    // console.log('Lead event dispatched.');
    // dataLayer.push({'event': 'generate_lead_online'});
  }
}

window.conversionHandler = new ConversionHandler();
window.conversionHandler.init();
