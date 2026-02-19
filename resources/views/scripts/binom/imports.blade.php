@if(($fast_loading ?? false) === true)
<script>
    const BINOM_CAMPAIGN_KEY = @json($campaign_key ?? '');
    const BINOM_UUID = @json($uuid ?? '');
    const BINOM_DESIGN_ID = @json($design_id ?? '');
    const BINOM_QUERY_STRING = @json($querystring ?? '');
    const BINOM_COUNTRY = @json($country ?? '');
</script>
<script src="{{ asset('assets') }}/js/binom.js" type="module"></script>
@endif