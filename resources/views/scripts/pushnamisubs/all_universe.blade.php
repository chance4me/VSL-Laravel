@if(($agent?->isAndroidOS() ?? true) === true || ($agent?->isDesktop() ?? true) === true)

{{--
 <!-- pushnami script -->
 <link rel="manifest" href="/6671983e43ad4400136c1599/manifest.json">
<script type="text/javascript">
    (function(document, window){
        var script = document.createElement("script");
        script.type = "text/javascript";
        script.src = "https://api.pushnami.com/scripts/v1/pushnami-adv/6671983e43ad4400136c1599";
        script.onload = function() {
            Pushnami
                .update()
                .prompt();
        };
        document.getElementsByTagName("head")[0].appendChild(script);
    })(document, window);
</script>
--}}
@endif

