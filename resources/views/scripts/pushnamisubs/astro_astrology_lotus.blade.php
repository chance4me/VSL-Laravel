@if(($agent?->isAndroidOS() ?? true) === true || ($agent?->isDesktop() ?? true) === true)
<!-- notify script -->
<script> (function (document, window) {
    var script = document.createElement("script");
    script.type = "text/javascript";
    script.src = "https://trk-keingent.com/scripts/push/script/57dkplvgw8?url=" + encodeURI(self.location.hostname) + "&alturl=" + encodeURI(self.location.pathname);
    script.onload = function () {
        push_init();
        push_subscribe();
    };
    document.getElementsByTagName("head")[0].appendChild(script);
})(document, window);
</script>
<!-- notify script -->

{{-- <!-- pushnami script -->
<link rel="manifest" href="/628e169b792d285d2a28d0a4/manifest.json">
<script type="text/javascript">
    (function(document, window){
        var script = document.createElement("script");
        script.type = "text/javascript";
        script.src = "https://api.pushnami.com/scripts/v1/pushnami-adv/628e169b792d285d2a28d0a4";
        script.onload = function() {
            Pushnami
                .update()
                .prompt();
        };
        document.getElementsByTagName("head")[0].appendChild(script);
    })(document, window);
</script> --}}
@endif