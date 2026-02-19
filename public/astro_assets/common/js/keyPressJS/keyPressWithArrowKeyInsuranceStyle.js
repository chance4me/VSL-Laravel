let isProcessing = false;

const showErrorText = (step) => $(`.${step}_error`).removeClass('d-none');
const hideErrorText = (step) => $(`.${step}_error`).addClass('d-none');

$(document).ready(() => {
    if ($('.gtm_ap_screen_dob').is(':visible')) {
        $("select[name='day']").focus();
    }

    $(".j-card-back").removeClass("active")
});

const screenValues = [
    "gtm_ap_screen_dob",
    "gtm_ap_screen_gender",
    "gtm_ap_screen_birthtime_option",
    "gtm_ap_screen_birthtime_selection",
    "gtm_ap_screen_pob",
    "gtm_ap_screen_concern",
    'gtm_ap_screen_name',
    "gtm_ap_screen_email",
    "gtm_ap_screen_zodiac"
];

$(document).keydown((e) => {
    const stepClass = `.step_${currentStep}`;
    let matchedValue = '';

    screenValues.some((key) => {
        if ($(stepClass).hasClass(key)) {
            matchedValue = key;
            return true;
        }
        return false;
    });

    if (e.which === 13) {
        if($('#consentModal').hasClass('show')){
            $('[data-value="accept"]').trigger('click');
        }else {
            switch (matchedValue) {
                case screenValues[0]:
                    $(stepClass).find('.step_1_btn').trigger('click');
                    break;
                case screenValues[1]:
                    if (!$("input[name='gender']").is(':checked')) {
                        showErrorText('step_2');
                    } else {
                        hideErrorText('step_2');
                        $(stepClass).find('.choose_gender_btn').trigger('click');
                    }
                    break;

                case screenValues[2]:
                if (!$("input[name='know_birth_time']").is(':checked')) {
                        showErrorText('step_3');
                    } else {
                        hideErrorText('step_3');
                    $(stepClass).find('.know-birth-time.selected').trigger('click');
                    }
                    break;
                case screenValues[3]:
                    $(stepClass).find('.step_4_btn').trigger('click');
                    break;
                case screenValues[4]:
                    $(stepClass).find('.step_5_btn').trigger('click');
                    break;

                case screenValues[5]:
                    if (!$("input[name='concerns']").is(':checked')) {
                        showErrorText('step_6');
                    } else {
                        hideErrorText('step_6');
                        $("input[name='concerns']:checked").closest('.choose-concern').trigger('click');
                    }
                    break;
                case screenValues[6]:
                    $(stepClass).find('.step_7_btn').trigger('click');
                    break;

                case screenValues[7]:
                    $(`.${screenValues[7]} .emailButtonClick`).trigger('click');
                    break;

                case screenValues[8]:
                    handleTarotCardEnterKey(e);
                    break;

                default:
                    $(stepClass).find('.continue_btn').trigger('click');
                    break;
            }
        }
    }

    if (e.key === 'ArrowLeft' || e.key === 'ArrowRight') {
        switch (matchedValue) {
            case screenValues[1]:
                handleGenderArrowKeys(e);
                break;

            case screenValues[2]:
                handleBirthTimeArrowKeys(e);
                break;

            case screenValues[3]:
                $("select[name='tobhr']").focus();
                break;

            case screenValues[4]:
                $("input[name='city']").focus();
                break;

            case screenValues[5]:
                handleConcernsArrowKeys(e);
                break;

            case screenValues[6]:
                $("input[name='first_name']").focus();
                break;

            case screenValues[7]:
                $("input[name='email']").focus();
                break;

            case screenValues[0]:
                $("select[name='day']").focus();
                break;

            case screenValues[8]:
                handleTarotCardArrowKeys(e);
                break;
        }
    }
});

const handleGenderArrowKeys = (e) => {
    const $maleRadio = $('input[value="male"]');
    const $femaleRadio = $('input[value="female"]');
    const $selected = $('.style_item__1OQLv');

    if (e.key === 'ArrowLeft') {
        $femaleRadio.closest('.style_item__1OQLv').removeClass("selected");
        $maleRadio.closest('.style_item__1OQLv').addClass("selected");
        $maleRadio.prop('checked', true);
    } else if (e.key === 'ArrowRight') {
        $maleRadio.closest('.style_item__1OQLv').removeClass("selected");
        $femaleRadio.closest('.style_item__1OQLv').addClass("selected");
        $femaleRadio.prop('checked', true);
    }
};

const handleBirthTimeArrowKeys = (e) => {
    const $yesRadio = $('input[name="know_birth_time"][value="yes"]');
    const $noRadio  = $('input[name="know_birth_time"][value="no"]');
    
    if (e.key === 'ArrowLeft') {
        $yesRadio.prop('checked', true);
        $noRadio.prop('checked', false);
        $noRadio.closest('.know-birth-time').removeClass('selected');
        $yesRadio.closest('.know-birth-time').addClass('selected');
    } else if (e.key === 'ArrowRight') {
        $noRadio.prop('checked', true);
        $yesRadio.prop('checked', false);
        $yesRadio.closest('.know-birth-time').removeClass('selected');
        $noRadio.closest('.know-birth-time').addClass('selected');
    }
};

const handleConcernsArrowKeys = (e) => {
    const radioButtons = $("input[name='concerns']");
    const selectedRadio = $("input[name='concerns']:checked");
    const selectedIndex = radioButtons.index(selectedRadio);

    if (e.key === "ArrowRight" || e.key === "ArrowLeft") {
        if (e.key === "ArrowRight" && selectedIndex < radioButtons.length - 1) {
            $(radioButtons[selectedIndex + 1]).prop('checked', true);
        }
        if (e.key === "ArrowLeft" && selectedIndex > 0) {
            $(radioButtons[selectedIndex - 1]).prop('checked', true);
        }
    }

    if ($(radioButtons[selectedIndex]).val() === "finance" && e.key === "ArrowRight") {
        $("input[name='concerns'][value='love']").prop('checked', true);
        $("input[name='concerns'][value='finance']").prop('checked', false);
    }

    if ($(radioButtons[selectedIndex]).val() === "love" && e.key === "ArrowLeft") {
        $("input[name='concerns'][value='finance']").prop('checked', true);
        $("input[name='concerns'][value='love']").prop('checked', false);
    }
};

const handleTarotCardArrowKeys = (e) => {
    const cardBacks = $(".j-card-back");
    const activeStyle = "width: 105.78px; filter: brightness(120%); margin: -20px 0px 0px;";
    const activeCard = cardBacks.filter(".active");
    let activeIndex = cardBacks.index(activeCard);
    activeCard.removeClass("active").attr("style", "display:none");

    if (e.key === 'ArrowLeft') {
        activeIndex = (activeIndex > 0) ? activeIndex - 1 : cardBacks.length - 1;
    } else if (e.key === 'ArrowRight') {
        activeIndex = (activeIndex < cardBacks.length - 1) ? activeIndex + 1 : 0;
    }

    $(cardBacks[activeIndex]).addClass("active").attr("style", activeStyle);
};

const handleTarotCardEnterKey = (e) => {
    const cardBacks = $(".j-card-back");
    const activeCard = cardBacks.filter(".active");
    if (activeCard.length > 0) {
        activeCard.trigger("click");
    }
};
