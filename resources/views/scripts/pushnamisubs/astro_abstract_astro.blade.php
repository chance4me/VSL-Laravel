@if(($agent?->isAndroidOS() ?? true) === true || ($agent?->isDesktop() ?? true) === true)
{{--
 <!-- pushnami script -->
<link rel="manifest" href="/691b5d16fb73e9001552abb9/manifest.json">
<script type="text/javascript">
    (function(document, window){
        var script = document.createElement("script");
        script.type = "text/javascript";
        script.defer = true;  // Set defer attribute to defer execution
        script.src = "https://api.pushnami.com/scripts/v1/pushnami-adv/691b5d16fb73e9001552abb9";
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
