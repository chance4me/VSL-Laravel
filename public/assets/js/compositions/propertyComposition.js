function usePropertyComposition() {
    function getBaseUrl() {
        const currentUrl = window.location.href;
        return new URL(currentUrl).origin + new URL(currentUrl).pathname;
    }
    
    function fillGoogleClientId() {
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

    function getUuid() {
        return $('input[name="uuid"]').val();
    }

    return {
        getUuid,
        getBaseUrl,
        fillGoogleClientId
    };
}