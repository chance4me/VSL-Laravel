@php
    use Illuminate\Support\Str;

    $allowedDomains = [
        '*.astrology-prism.com',
        'astrology-prism.com',
        '*.abstract-astro.com',
        'abstract-astro.com',
    ];

    $currentDomain = request()->getHost();

    $isAllowed = collect($allowedDomains)->contains(function ($domain) use ($currentDomain) {
        return Str::is($domain, $currentDomain);
    });
@endphp

@if($isAllowed)
     
<!-- Hotjar Tracking Script -->
<script>
    (function(h, o, t, j, a, r) {
        h.hj = h.hj || function() {
            (h.hj.q = h.hj.q || []).push(arguments)
        };
        h._hjSettings = {
            hjid: 5001748,
            hjsv: 6
        };
        a = o.getElementsByTagName('head')[0];
        r = o.createElement('script');
        r.async = 1;
        r.src = t + h._hjSettings.hjid + j + h._hjSettings.hjsv;
        a.appendChild(r);
    })(window, document, 'https://static.hotjar.com/c/hotjar-','.js?sv=');
</script>
<!-- Hotjar Tracking Script -->

@endif