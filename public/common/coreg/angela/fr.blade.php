<style>
    .coreg_input{
         width: 1px; 
    }
</style>
<div class=" text-white mt-2 mx-2 corge-div">
    <div class="row d-flex mt-3">
        <div class="col-1 coreg_input ">
            <input class="form-check-input" type="checkbox" name="coreg" id="coreg">
        </div>
        <div class="col-11 coreg_text text-white">
            Connectez-vous avec votre Ange Gardien grâce à Angela et recevez votre vision angélique gratuite.
        </div>
    </div>
</div>

<script>
    $(".coreg_text").click(function() {
        if($('#coreg').is(":checked")) {
            $('#coreg').prop('checked', false);
            $('#coreg').val('false');
        }else{
            $('#coreg').val('true');
            $('#coreg').prop('checked', true);
        }
    });
</script>
