
<script>
    window.abTestData = {
        ab_variant: "{{ $abtest_variant ?? '1' }}",
        ab_design_id: {{ $abtest_design_id ?? 'null' }},
        design_id: {{ $design_id }},
        ab_used: {{ $abtest_used ? 'true' : 'false' }},
        ab_active: {{ $abtest_active ? 'true' : 'false' }},
        ab_version: "{{ $abtest_variant === '1' ? 'A' : 'B' }}"
    };
</script>
