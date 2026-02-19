function validateBirthDate (){
    let day = $("input[name='day']").val();
    let month = $("input[name='month']").val();
    let year = $("input[name='year']").val();
    let yearInput = $("input[name='year']");

    if (day == "" || month == "" || year == "") {
        $(".birthdate_error").removeClass('d-none');
        $(".year_error").addClass('d-none');
        return false;
    } 
    
    if (!/^\d{4}$/.test(year)) {
        $(".year_error").removeClass('d-none');
        $(".birthdate_error").addClass('d-none');
        yearInput.css("border", "1px solid red");
        return false;
    }

    yearInput.css("border", "");
    return true;
}