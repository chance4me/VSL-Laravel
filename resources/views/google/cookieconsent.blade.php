<!-- Google tag (gtag.js)test -->

<script>
      // Define dataLayer and the gtag function.
    window.dataLayer = window.dataLayer || [];
    function gtag() {
        dataLayer.push(arguments);
    }
      var consentSettings = getCookie('consentMode');

      if (consentSettings === null) {
          // Consent not given or not stored, denying all by default
          gtag('consent', 'default', {
              'ad_storage': 'denied',
              'analytics_storage': 'denied',
              'personalization_storage': 'denied',
              'functionality_storage': 'denied',
              'security_storage': 'denied',
          });
      } else {
          // Consent stored in cookie, using it to configure gtag
          gtag('consent', 'default', JSON.parse(consentSettings));
      }
      function getCookie(name) {
          let cookieArray = document.cookie.split('; ');
          let cookie = cookieArray.find(cookie => cookie.startsWith(name + '='));
          return cookie ? decodeURIComponent(cookie.split('=')[1]) : null;
      }


</script>

