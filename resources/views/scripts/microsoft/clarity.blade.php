@php
   $excludedCombinations = [
        ['domain' => 'lp.stars-and-the-moon.com', 'country' => '*'],
        ['domain' => 'lp.astro-horizon.com', 'country' => '*'],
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
  <!-- clarity script -->
  <script type="text/javascript">
    (function(c,l,a,r,i,t,y){
        c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
        t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
        y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
    })(window, document, "clarity", "script", "l65uoi0s40");

    // Traffic type detection from Laravel variable
    try {
        clarity("set", "traffic_type", "{{ isset($abtest_design_id) && !empty($abtest_design_id) ? 'abtest' : 'direct' }}");
    } catch (e) {
        console.error("Clarity traffic_type tracking failed:", e);
    }

    @if(isset($abtest_design_id) && !empty($abtest_design_id))
    // Set page_version for a/b testing
    try {
        clarity("set", "abtest_version", "{{ $abtest_design_id }}");
    } catch (e) {
        console.error("Clarity abtest_version tracking failed:", e);
    }
    @endif

  </script>
  <!-- clarity script -->
@endif