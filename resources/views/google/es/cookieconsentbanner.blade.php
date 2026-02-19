<div id="cookie-consent-banner" class="cookie-consent-banner">
    <h3>Cookie</h3>
    <p>Creemos en guiarlo a través de perspectivas astrológicas personalizadas. Para alinear esta experiencia lo mejor posible con las estrellas, utilizamos galletas cósmicas. 🌙✨
        Estas galletas cósmicas nos ayudan a preparar su lectura y a mejorar nuestros servicios. También nos permiten transmitirle la sabiduría del universo de una manera tan personalizada como su horóscopo.
        Al aceptar nuestras galletas, nos permite obtener una visión de sus preferencias astrológicas y enriquecer su viaje a través de las estrellas. Puede indicar sus ajustes cósmicos a continuación.
    </p>
    <button id="btn-accept-all" class="cookie-consent-button btn-success">Aceptar todo</button>
    <button id="btn-accept-some" class="cookie-consent-button btn-outline">Aceptar selleción</button>
    <button id="btn-reject-all" class="cookie-consent-button btn-grayscale">Rechazar</button>
    <div class="cookie-consent-options">
        <label><input id="consent-necessary" type="checkbox" value="Necessary" checked disabled>Necesario</label>
        <label><input id="consent-analytics" type="checkbox" value="Analytics" checked>Analizar</label>
        <label><input id="consent-preferences" type="checkbox" value="Preferences" checked>Preferencias</label>
        <label><input id="consent-marketing" type="checkbox" value="Marketing">Marketing</label>
    </div>
</div>
<style>
    .cookie-consent-banner {
        display: none;
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        background-color: #f8f9fa;
        box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1);
        color: black;
        padding: 15px;
        font-size: 14px;
        text-align: center;
        z-index: 1000;
    }

    .cookie-consent-button {
        border: none;
        padding: 8px 16px;
        text-align: center;
        text-decoration: none;
        display: inline-block;
        font-size: 14px;
        margin: 4px 2px;
        cursor: pointer;
        border-radius: 4px;
    }

    .cookie-consent-button:hover {
        box-shadow: 0 -2px 5px rgba(0, 0, 0, 0.2);
    }

    .cookie-consent-button:active {
        opacity: .5;
    }

    .cookie-consent-button.btn-success {
        background-color: #34a853;
        color: white;
    }

    .cookie-consent-button.btn-grayscale {
        background-color: #dfe1e5;
        color: black;
    }

    .cookie-consent-button.btn-outline {
        background-color: #e6f4ea;
        color: #34a853;
    }

    .cookie-consent-options {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        margin-bottom: 10px;
    }

    .cookie-consent-options label {
        margin: 0 10px;
        font-size: 14px;
    }

    .cookie-consent-options input {
        margin-right: 5px;
    }
</style>
<script>
    function hideBanner() {
        document.getElementById('cookie-consent-banner').style.display = 'none';
    }
    function getQueryParam(param) {
        const urlParams = new URLSearchParams(window.location.search);
        return urlParams.get(param);
    }
    if (localStorage.getItem('consentMode') === null || getQueryParam('always') === 'true') {

        document.getElementById('btn-accept-all').addEventListener('click', function () {
            setConsent({
                necessary: true,
                analytics: true,
                preferences: true,
                marketing: true
            });
            hideBanner();
        });
        document.getElementById('btn-accept-some').addEventListener('click', function () {
            setConsent({
                necessary: true,
                analytics: document.getElementById('consent-analytics').checked,
                preferences: document.getElementById('consent-preferences').checked,
                marketing: document.getElementById('consent-marketing').checked
            });
            hideBanner();
        });
        document.getElementById('btn-reject-all').addEventListener('click', function () {
            setConsent({
                necessary: false,
                analytics: false,
                preferences: false,
                marketing: false
            });
            hideBanner();
        });
        document.getElementById('cookie-consent-banner').style.display = 'block';

    } else {
        document.getElementById('cookie-consent-banner').style.display = 'none';
    }

    function setConsent(consent) {
        console.log('and we set the consent!');
        const consentMode = {
            'functionality_storage': consent.necessary ? 'granted' : 'denied',
            'security_storage': consent.necessary ? 'granted' : 'denied',
            'ad_storage': consent.marketing ? 'granted' : 'denied',
            'analytics_storage': consent.analytics ? 'granted' : 'denied',
            'personalization': consent.preferences ? 'granted' : 'denied',
        };
        gtag('consent', 'update', consent);
        var consentValue = '0'; // Default to 0 (no consent)
        if (consent.necessary && consent.analytics && consent.preferences && consent.marketing) {
            consentValue = '1'; // All cookies accepted
        } else if (consent.necessary || consent.analytics || consent.preferences || consent.marketing) {
            consentValue = '2'; // Some cookies accepted
        } else {
            consentValue = '3'; // No cookies accepted
        }
        // Update the hidden input field with the consent value
        var consentInputField = document.getElementsByName('consent')[0];
        if (consentInputField) {
            consentInputField.value = consentValue;
        }
        localStorage.setItem('consentMode', JSON.stringify(consentMode));
    }
</script>
