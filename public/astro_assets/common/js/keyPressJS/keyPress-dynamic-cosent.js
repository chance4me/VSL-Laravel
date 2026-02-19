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
                        $(stepClass).find('.continue_btn').trigger('click');
                    }
                    break;
    
                case 3:
                    if(!$("input[name='know_birth_time']").is(':checked')) {
                        showErrorText('know_birth_time');
                    } else {
                        hideErrorText('know_birth_time');
                        $(stepClass).find('.continue_btn').trigger('click');
                    }
                    break;
    
                case 6:
                    if(!$(".step_6 input").is(':checked')) {
                        showErrorText('concerns');
                    } else {
                        hideErrorText('concerns');
                        $(stepClass).find('.choose_concerns_btn').trigger('click');
                    }
                    break;
    
                case 9:
                    $('.step_8 .emailButtonClick').trigger('click');
                    break;
                    
                default:
                    $(stepClass).find('.continue_btn').trigger('click');
                    break;
            }
        }

    }
});