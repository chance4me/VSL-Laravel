<style>
    .all_icon {
        display: flex;
        justify-content: center;
        gap: 10px;
    }
    .round_icon{
        width: 150px;
        height: 100px;
    }
    .safe_icon{
        width: 250px;
        height: 100px;
    }
    .style_container__nH3jb{
        min-height: auto;
    }

    @media screen and (max-width: 768px) {
        .all_icon {
            gap: 2px;
        }
        .round_icon{
            width: 80px;
            height: 50px;
        }
        .safe_icon{
            width: 120px;
            height: 50px;
        }
        #main_section {
            min-height: auto !important;
        }
    }
</style>

<div class="all_icon mt-2">
    <img src="/astro_assets/common/images/global_icon.png" alt="" class="round_icon">
    <img src="/astro_assets/common/images/safe&secure_icon.png" alt="" class="safe_icon">
    <img src="/astro_assets/common/images/data_icon.png" alt="" class="round_icon">
</div>

<script>
$('#consentModal').on('shown.bs.modal', function () {
    $('.all_icon').hide();
});
</script>