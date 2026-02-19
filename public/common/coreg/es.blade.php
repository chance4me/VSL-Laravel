<style>
    .coreg_input{
         width: 1px; 
    }
</style>

<div class=" text-white mt-2 mx-2">
    <div class="row d-flex mt-3">
        <div class="col-2 coreg_input px-3 col-1 coreg_input ">
            <input class="" type="checkbox" name="coreg" id="coreg">
        </div>
        <div class="col-10 coreg_text text-white">
            ¡Obtén la ayuda de los Ángeles! Padre revelará el nombre de tu Ángel Guardián y su mensaje confidencial.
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