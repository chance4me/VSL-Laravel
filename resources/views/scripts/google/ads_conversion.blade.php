<script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', '{{ $config ?? "AW-000000000" }}');

    window.gtag_report_conversion = function(url) {
        var callback = function () {
            if (typeof(url) != 'undefined') {
                window.location = url;
            }
        };
        gtag('event', 'conversion', {
            'send_to': '{{ $sendTo ?? "AW-000000000/XxXxXxXxXxX" }}',
            'value': 1.0,
            'currency': 'EUR',
            'event_callback': callback
        });
        return false;
    }
</script>
