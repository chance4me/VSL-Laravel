function useConsentComposition() {
    function forceConsent() {
        const nameScreen = document.querySelector('.gtm_ap_screen_name');
        if (!nameScreen) {
            return;
        }

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) { // Visible
                    // No CMP
                    if (window.__cmp === undefined) {
                        return;
                    }

                    const cmpData = window.__cmp('getCMPData') ?? {};
                    const lastButtonEvent = cmpData.lastButtonEvent ?? 0; // 1 = accept all
                    if (lastButtonEvent === 1) {
                        return;
                    }

                    window.__cmp('setConsent', 1);
                }
            });
        });

        observer.observe(nameScreen);
    }

    return {
        forceConsent
    };
}