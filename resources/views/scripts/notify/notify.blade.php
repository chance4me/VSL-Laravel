@php
   $excludedCombinations = [
        ['domain' => 'astro.astrology-lotus.com', 'country' => 'FR'],
        ['domain' => 'lp.astro-rolla.com', 'country' => 'IT'],
        ['domain' => 'nl.function-tool.com', 'country' => 'NL'],
        ['domain' => 'lp.stars-and-the-moon.com', 'country' => '*'], // example for all countries
    ];

    $currentDomain = request()->getHost();
    $currentCountry = strtoupper($country ?? '');

    $isExcluded = collect($excludedCombinations)->contains(function ($pair) use ($currentDomain, $currentCountry) {
        return Str::is($pair['domain'], $currentDomain) &&
               ($pair['country'] === '*' || $pair['country'] === $currentCountry);
    });
@endphp

@if(!$isExcluded &&
     (($agent?->isAndroidOS() ?? true) || ($agent?->isDesktop() ?? true)))
    {{--
    <!-- notify script -->
    <script>
        (function (document, window) {
            var script = document.createElement("script");
            script.type = "text/javascript";
            script.src = "https://trk-keingent.com/scripts/push/script/57dkplvgw8?url=" + encodeURIComponent(location.hostname) + "&alturl=" + encodeURIComponent(location.pathname);
            script.onload = function () {
                push_init();
                push_subscribe();
            };
            document.head.appendChild(script);
        })(document, window);
    </script>
    --}}
@endif
