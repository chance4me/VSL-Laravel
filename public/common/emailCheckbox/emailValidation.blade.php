<style>
    .error, .error2, .color-ff0000{
            color: #DE3163;
        }
</style>
<script>

$(document).ready(function(){

    var allowedCountries = '{{ json_encode(array_map('strtolower', $allowedCounties)) }}';
    var country = $("input[name='country']").val().toLowerCase();

    $(".emailButtonClick").on("click", function(event) {

        var email = $("input[name='email']").val();
        var mailRegex = /^(([^<>()\[\]\.,;:\s@\"]+(\.[^<>()\[\]\.,;:\s@\"]+)*)|(\".+\"))@(([^<>()\.,;\s@\"]+\.{0,1})+([^<>()\.,;:\s@\"]{2,}|[\d\.]+))$/;
        var mailValid = mailRegex.test(email);
        let checkboxChecked = $("input[name='terms_accept']");

        if (email == "" || mailValid != true) {
            $(".step_9_btn").addClass("error-color");
            $(".step_9_prev").addClass("error-color");
            $(".emailError").removeClass("d-none");
        }else{
            $(".emailError").addClass("d-none");

            var allowedCountriesArray = <?php echo json_encode($allowedCounties); ?>;
            var country = $("input[name='country']").val().toUpperCase();

            if ($.inArray(country, (allowedCountriesArray)) !== -1) {
                if (checkboxChecked.prop('checked')==true){
                    $(".emailError").addClass("d-none");
                    $(".accpetTermsError").addClass("d-none");
                    $(".secure_email_text").addClass("d-none");
                    $(".normal_text").removeClass("d-none");

                    if(typeof pagetype !== 'undefined'){
                        pageCount++;
                        pageCount_el.innerText = pageCount;
                    }

                    @if(isset($do_not_submit) && $do_not_submit === true)
                    $("#step_9").hide();
                    $("#step_99").fadeIn("slow");
                    @else
                    $("#nameForm").submit();
                    @endif
                }else{
                    $(".accpetTermsError").removeClass("d-none");
                }
            }else{
                @if(isset($do_not_submit) && $do_not_submit === true)
                $("#step_9").hide();
                $("#step_99").fadeIn("slow");
                @else
                $("#nameForm").submit();
                @endif
            }
        }
        if (checkboxChecked.prop('checked')==true){
            $(".accpetTermsError").addClass("d-none");
            $(".accpetTermsError").addClass("d-none");
            $(".terms_accept_lable").removeClass("color-ff0000");
            $("#terms_accept").removeClass("checkbox-border");
            $(".terms_accept_lable").addClass("text-white");
        }else{
            $(".step_9_btn").addClass("error-color");
            $(".step_9_prev").addClass("error-color");
            $(".accpetTermsError").removeClass("d-none");
            $(".terms_accept_lable").addClass("color-ff0000");
            $("#terms_accept").addClass("checkbox-border");
            $(".terms_accept_lable").removeClass("text-white");
        }
    });
    $("#get_offers").change(function() {
        if($(this).is(":checked")) {
            $("#accept_terms").val(getCurrentTimestamp());
        } else {
            $("#accept_terms").val("");
        }
    });

    function getCurrentTimestamp() {
        var now = new Date();
        var dateTimeString = now.toISOString().slice(0, 19).replace("T", " "); // Format: YYYY-MM-DD HH:MM:SS
        return dateTimeString + " ";

    }

})
</script>
