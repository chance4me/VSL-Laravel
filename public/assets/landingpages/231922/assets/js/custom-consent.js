let steps = [
    $('.step_1'),
    $('.step_2'),
    $('.step_3'),
    $('.step_4'),
    $('.step_5'),
    $('.step_6'),
    $('.step_7'),
    $('.step_8'),
    $('.step_9'),
    $('.step_10'),
    $('.step_11')
],
    currentStep = 1,
    previousStep = 1,
    progressBar = $('.progressBar'),
    hideHeader = $('.hide-header'),
    counter = $("#stepCounter"),
    counter2 = $(".stepCounter"),
    updateZodiac = true,
    totalSteps = 9;

// Select the target node (step_3)
const stepNode = document.getElementById('step_3');
const stepNodeTime = document.getElementById('step_6');

function gotoNextStep(current_step, next_step) {
    $('body,html').animate({ scrollTop: 0 }, 100); //scroll up

    $(current_step).addClass("d-none");
    $(next_step).removeClass("d-none");

    $(current_step).hide();
    $(next_step).show();

    if ($('.gtm-screen-thankyou').is(':visible') || $('.gtm-screen-pending').is(':visible')) {
        increaseCounter(9);
        currentStep++;
        $("#prevButton").addClass('d-none');
        $('.progressBar').removeClass('d-none');

    }

}

function increaseCounter(count) {
    updateProgressBar(count);
    counter.text(count + `/${totalSteps}`);
    counter2.text(count + `/${totalSteps}`);
}

function decreaseCounter(count) {
    updateProgressBar(count);
    counter.text(count + `/${totalSteps}`);
}


function showError(step) {
    $('.step_' + step + '_error').removeClass('d-none');
}

function hideError(step) {
    $('.step_' + step + '_error').addClass('d-none');
}

function hideStep(step) {
    $('.step_' + step).addClass('d-none');
    $('.step_' + step).hide();
}

function showStep(step) {
    $('.step_' + step).removeClass('d-none');
    $('.step_' + step).show();
}

function updateProgressBar(count) {
    let currentProgressStep = parseInt($(".style_counter__lpxxh").text().split("/")[0]);
    let progressPercentage = (count) * (100 / totalSteps);
    $(".style_feeling__JPd4P").css("width", progressPercentage + "%");
}

function getZodiacSign(month, day) {
    let zodiacSigns = {
        1: {startMonth: 3, startDay: 21, endMonth: 4, endDay: 19, sign: 'aries'},
        2: {startMonth: 4, startDay: 20, endMonth: 5, endDay: 20, sign: 'taurus'},
        3: {startMonth: 5, startDay: 21, endMonth: 6, endDay: 21, sign: 'gemini'},
        4: {startMonth: 6, startDay: 22, endMonth: 7, endDay: 22, sign: 'cancer'},
        5: {startMonth: 7, startDay: 23, endMonth: 8, endDay: 22, sign: 'leo'},
        6: {startMonth: 8, startDay: 23, endMonth: 9, endDay: 22, sign: 'virgo'},
        7: {startMonth: 9, startDay: 23, endMonth: 10, endDay: 23, sign: 'libra'},
        8: {startMonth: 10, startDay: 24, endMonth: 11, endDay: 21, sign: 'scorpio'},
        9: {startMonth: 11, startDay: 22, endMonth: 12, endDay: 21, sign: 'sagittarius'},
        10: {startMonth: 12, startDay: 22, endMonth: 1, endDay: 19, sign: 'capricorn'},
        11: {startMonth: 1, startDay: 20, endMonth: 2, endDay: 18, sign: 'aquarius'},
        12: {startMonth: 2, startDay: 19, endMonth: 3, endDay: 20, sign: 'pisces'}
    };

    for (let key in zodiacSigns) {
        let signInfo = zodiacSigns[key];
        if ((month === signInfo.startMonth && day >= signInfo.startDay) ||
            (month === signInfo.endMonth && day <= signInfo.endDay)) {
            return signInfo.sign;
        }
    }
    return null;
}

function updateZodiacImage() {
    let month = parseInt($('#gtp_ap_dob_month').val()),
        day = parseInt($('#gtm_ap_dob_day').val()),
        sign = getZodiacSign(month, day),
        signClass = `.${sign}`;

    $(".one-sing-div div").addClass('d-none');
    $(signClass).removeClass('d-none');
    $("input[name='sign']").attr('value', sign);
}

function currentTimestamp() {
    var now = new Date();
    var dateTimeString = now.toISOString().slice(0, 19).replace("T", " "); // Format: YYYY-MM-DD HH:MM:SS
    return dateTimeString + " ";
}

$(function () {
    $("input[name='last_name']").addClass('d-none');

    $("#step_3").show();
    updateZodiacImage();

    $('#gtp_ap_dob_month, #gtm_ap_dob_day').change(function () {
        updateZodiacImage();
    });

    $('#prevButton').click(function () {
        if (currentStep > 1) {

            if (currentStep == 5 && $('input[name="know_birth_time"]:checked').val() == 'no') {
                hideStep(currentStep);
                previousStep = currentStep;
                currentStep -= 2;

                showStep(currentStep);

                decreaseCounter(currentStep);
            } else {
                hideStep(currentStep);
                previousStep = currentStep;
                currentStep--;

                showStep(currentStep);

                decreaseCounter(currentStep);
            }

        }
        if (currentStep == 1) {
            hideHeader.removeClass('d-none');
            progressBar.addClass("d-none");
        }

        if (currentStep == 2) {
            $("#prevButton").addClass('d-none');
        }

        $('body,html').animate({ scrollTop: 0 }, 700); //scroll up
    });

    $('.choose_gender_btn').on('click', function (event) {
        $('.style_item__1OQLv').removeClass('selected');
        $(this).closest('.style_item__1OQLv').addClass('selected');

        event.stopPropagation();
        $("#prevButton").removeClass('d-none');
        gotoNextStep('.step_2', '.step_3');
        increaseCounter(3);
        currentStep = 3;
    });

    $('.step_1').on('click', '.continue_btn', function () {
        let day = isMobile == 1 ? $("input[name='day']").val() : $("select[name='day']").val();
        let month= isMobile == 1 ? $("input[name='month']").val() : $("select[name='month']").val();
        let year = isMobile == 1 ? $("input[name='year']").val() : $("select[name='year']").val();
        
        if (day == "" || month == "" || year == "") {
            $(".birthdate_error").removeClass('d-none');
        }else{
            $("#prevButton").addClass('d-none');
            gotoNextStep('.step_1', '.step_2');
            steps[0].removeClass('d-md-block');
            steps[0].removeClass('d-block');
            hideHeader.addClass('d-none');
            progressBar.removeClass("d-none");
            currentStep = 2;
            increaseCounter(2);
        }
    });

    $(".know-birth-time").on("click", function (event) {
        event.stopPropagation();
        var birthTime = $(this).data('value');

        $(this).find('input').prop('checked');

        if (birthTime === 'yes') {
            gotoNextStep('.step_3', '.step_4');
            increaseCounter(4);
            currentStep = 4;
        }
        if (birthTime === 'no') {
            gotoNextStep('.step_3', '.step_5');
            increaseCounter(5);
            currentStep = 5;
        }
    });

    $(".step_4").on("click", '.continue_btn', function () {
        gotoNextStep('.step_4', '.step_5');
        increaseCounter(5);
        currentStep++;
    });

    $(".step_5").on("click", '.continue_btn', function (event) {
        event.stopPropagation();
        let name = $("input[name='city']").val();
        if (name == "") {
            showError(6);
        } else {
            gotoNextStep('.step_5', '.step_6');
            increaseCounter(6);
            hideError(6);
            currentStep++;
        }
    });

    $(".step_6").on("click", '.choose_concerns_btn', function (event) {
        event.stopPropagation();
        var concerns = $(this).data('value');

        $(this).find('input').prop('checked');

        gotoNextStep('.step_6', '.step_7');
        increaseCounter(7);
        hideError(7);
        currentStep = 7;
    });

    $(".step_7").on("click", '.continue_btn', function (event) {
        let first_name = $("input[name='first_name']").val();

        if (first_name == "") {
            showError(8);
        } else {
            $(".customerName").html(first_name);
            $("#prevButton").addClass('d-none');
            gotoNextStep('.step_7', '.gtm_ap_screen_email');
            increaseCounter(8);
            hideError(8);
            currentStep++;
        }
    });

    $('.isAccept').on('click', function() {
        var isChecked = $(this).data('value');
        var accept_terms = "denied";
        var second_terms_accept = false;

        if (isChecked == "denied") {
            $("#accept_terms").val(accept_terms);
        } else {
            accept_terms = currentTimestamp();
            second_terms_accept = true;
            $("#accept_terms").val(accept_terms);
        }
        $('.content-manager-step').hide();
        $('#consentModal').modal('hide');
        $("#nameForm").submit();
    });
    

    $(".tnc_btn_openmd").click(function () {
        $('.terms_modal').modal('show');
    });

    $(".privacy_btn_openmd").click(function () {
        $('.privacy_modal').modal('show');
    });

    $('input').on('blur', function () {
        $('body,html').animate({ scrollTop: 0 }, 100); //scroll up
    });
});