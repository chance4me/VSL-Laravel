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
@endif
