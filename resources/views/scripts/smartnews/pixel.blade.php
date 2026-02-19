@php
    $smartnewsPixelId = $smartnewsPixelId ?? 'bcd0be7c1eef6536a01e67f0';
    $smartnewsEvent = $smartnewsEvent ?? 'PageView';
@endphp

<!-- SmartNews Ads Pixel Code -->
<script type="text/javascript">
!function(){if(window.SmartnewsAds=window.SmartnewsAds||{},!window.SmartnewsAds.p){var e=window.SmartnewsAds.p=function(){e.callMethod?e.callMethod.apply(e,arguments):e.queue.push(arguments)};e.push=e,e.version="1.0.1",e.queue=[];var n=document.createElement("script");n.async=!0,n.src="https://cdn.smartnews-ads.com/i/pixel.js";var s=document.getElementsByTagName("script")[0];s.parentNode.insertBefore(n,s)}}();
SmartnewsAds.p("{{ $smartnewsPixelId }}", "{{ $smartnewsEvent }}");
</script>
<noscript>
<img height="1" width="1" style="display:none;" alt="" src="https://i.smartnews-ads.com/p?id={{ $smartnewsPixelId }}&e={{ $smartnewsEvent }}" />
</noscript>
