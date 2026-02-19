let isProcessing = false;

function showErrorText(step) {
    $('.'+step + '_error').removeClass('d-none');
}

function hideErrorText(step) {
    $('.'+step + '_error').addClass('d-none');
}

$(document).keydown(function (e) {
    if (e.which == 13) {
        let stepClass = ".step_"+currentStep;

        if($('.content-manager-step').is(':visible')){
            if($('.content-manager-step').hasClass('stepExicuted')){
                $('.consentSecond').find('[data-value="accept"]').trigger('click');
            }
            else {
                $('.consentFirst').find('[data-value="accept"]').trigger('click');
            }
        }else {
            switch(currentStep) {
                case 2:
                    if(!$("input[name='gender']").is(':checked')) {
                        showErrorText('gender');
                    } else {
                        hideErrorText('gender');
                        $("input[name='gender']").each(function() {
                            if ($(this).is(':checked')) {
                                $(this).closest('.choose_gender_btn').trigger('click'); // Trigger click on the closest parent with the class
                            }
                        });
                    }
                    break;

                case 4:
                    if(!$("input[name='know_birth_time']").is(':checked')) {
                        showErrorText('know_birth_time');
                    } else {
                        hideErrorText('know_birth_time');
                        $("input[name='know_birth_time']").each(function() {
                            if ($(this).is(':checked')) {
                                $(this).closest('.know-birth-time').trigger('click'); // Trigger click on the closest parent with the class
                            }
                        });
                    }
                    break;

                case 7:
                    if(!$(".step_7 input").is(':checked')) {
                        showErrorText('concerns');
                    } else {
                        hideErrorText('concerns');
                        $("input[name='concerns']").each(function() {
                            if ($(this).is(':checked')) {
                                $(this).closest('.choose_concerns_btn').trigger('click'); // Trigger click on the closest parent with the class
                            }
                        });
                    }
                    break;

                case 10:
                    $('.step_9 .emailButtonClick').trigger('click');
                    break;
                    
                default:
                    $(stepClass).find('.continue_btn').trigger('click');
                    break;
            }
        }

    }
});