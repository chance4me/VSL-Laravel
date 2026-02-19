<div id="cookie-consent-banner" class="cookie-consent-banner">
    <h3>Cookie instellingen</h3>
    <p>Wij geloven we in de begeleiding van u door gepersonaliseerde astrologische inzichten. Om deze ervaring zo goed mogelijk op de sterren af te stemmen, gebruiken we kosmische cookies. 🌙✨
        Deze kosmische cookies helpen ons uw lezing op te stellen en onze diensten te verbeteren. Ze helpen ons ook om de wijsheid van het universum op een manier die zo gepersonaliseerd is als uw horoscoop aan u over te brengen.
        Door onze cookies te accepteren, staat u ons toe om inzicht te krijgen in uw astrologische voorkeuren en uw reis door de sterren te verrijken. U kunt uw kosmische instellingen hieronder aangeven.</p>
    <button id="btn-accept-all" class="cookie-consent-button btn-success">Accepteer Alles</button>
    <button id="btn-accept-some" class="cookie-consent-button btn-outline">Accepteer Selectie</button>
    <button id="btn-reject-all" class="cookie-consent-button btn-grayscale">Niets</button>
    <div class="cookie-consent-options">
        <label><input id="consent-necessary" type="checkbox" value="Necessary" checked disabled>Noodzakelijk</label>
        <label><input id="consent-analytics" type="checkbox" value="Analytics" checked>Analyse</label>
        <label><input id="consent-preferences" type="checkbox" value="Preferences" checked>Voorkeuren</label>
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
    if (getConsentFromCookie() === null || getQueryParam('always') === 'true') {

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
        var measurementId = getQueryParam('ga4');
        console.log('measure' + measurementId);
        gtag('get', measurementId , 'client_id', function(clientId) {console.log(clientId)});
        console.log('measure' + measurementId);
        this.getGoogleClientId();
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
        var expiryDate = new Date();
        expiryDate.setFullYear(expiryDate.getFullYear() + 1); // Cookie expires in 1 year
        document.cookie = 'consentMode=' + encodeURIComponent(JSON.stringify(consentMode)) +
            ';expires=' + expiryDate.toUTCString() + ';path=/';

        // Update the hidden input field with the consent value
        var consentInputField = document.getElementsByName('consent')[0];
        if (consentInputField) {
            consentInputField.value = consentValue;
        }
        localStorage.setItem('consentMode', JSON.stringify(consentMode));
        console.log('and we go to client ID!');
        gtag('get', measurementId, 'client_id', function(clientId) {console.log(clientId)})

    }

    function getGoogleClientId() {
        console.log('get the client id');

        // Function to handle the client_id retrieval and updating the input field
        function handleClientId(client_id) {
            console.log('set the element');
            let $element = $('input[name="googleClientId"]');
            if (client_id && $element.length && $element.val() === '') {
                $element.val(client_id);
                console.log('Client ID set from gtag:', client_id);
            }
        }
        // Attempt to get the Measurement ID from URL or fallback
        var measurementId = getQueryParam('ga4') || 'WHATELSE'; // Fallback to a hardcoded Measurement ID if not found in URL

        console.log('set the measurement' + measurementId);
        // Use the dynamically obtained Measurement ID or fallback

        gtag('get', measurementId, 'client_id', function(client_id) {
            if (client_id) {
                console.log('get the client id' + client_id);
                handleClientId(client_id); // If client_id is successfully retrieved
            } else {
                console.log('Measurement ID found but no client_id returned');
                // Fallback to cookie-based method if gtag doesn't return a client_id
                let cookieMatch = document.cookie.match(/_ga=(.+?);/);
                if (cookieMatch) {
                    let googleClientId = cookieMatch[1].split('.').slice(-2).join(".");
                    handleClientId(googleClientId);
                } else {
                    console.log('No client_id in _ga cookie, checking for custom client_id');
                    let customCookieMatch = document.cookie.match(/ga_custom_client_id=(.+?);/);
                    if (customCookieMatch) {
                        let googleClientId = customCookieMatch[1]; // Use the custom client_id
                        handleClientId(googleClientId);
                    }
                }
            }
        });
    }
    // Function to retrieve consent settings from the cookie
    function getConsentFromCookie() {
        var consentCookie = document.cookie.split('; ').find(row => row.startsWith('consentMode='));
        return consentCookie ? decodeURIComponent(consentCookie.split('=')[1]) : null;
    }
</script>
