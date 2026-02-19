let isProcessing = false;

const screenValues = [
    "gtm_ap_screen_concern",
    "gtm_ap_screen_name",
    "gtm_ap_screen_zodiac",
    "gtm_ap_screen_dob",
    "gtm_ap_screen_gender",
    "gtm_ap_screen_pob",
    "step_que_1",
    "step_que_2",
    "step_que_3",
    "step_que_4",
    "step_que_5",
    "gtm_ap_screen_email",
];

$(document).keydown((e) => {
    const stepClass = `[data-step="${currentStep}"]`;
    let matchedValue = '';

    screenValues.some((key) => {
        if ($(stepClass).hasClass(key)) {
            matchedValue = key;
            return true;
        }
        return false;
    });


    if (e.which === 13) {
        switch (matchedValue) {
            case screenValues[0]:
                handleConcernsEnterKeys(e, stepClass);
                break;
            case screenValues[1]:
                handleFirstNameEnterKeys(e, stepClass);
                break;
            case screenValues[2]:
                handleTarotCardEnterKey(e, stepClass);
                break;
            case screenValues[3]:
                handleDOBEnterKey(e, stepClass);
                break;
            case screenValues[4]:
                handleGenderEnterKey(e, stepClass);
                break;
            case screenValues[5]:
                handlePOBEnterKey(e, stepClass);
                break;
            case screenValues[6]:
            case screenValues[7]:
            case screenValues[8]:
            case screenValues[9]:
            case screenValues[10]:
                handleQuestionEnterKey(e, stepClass);
                break;
            case screenValues[11]:
                handleEmailEnterKey(e, stepClass);
                break;
        }
    }

    if (e.key === 'ArrowLeft' || e.key === 'ArrowRight') {
        switch (matchedValue) {
            case screenValues[0]:
                handleConcernsArrowKeys(e, stepClass);
                break;

            case screenValues[1]:
                $("input[name='first_name']").focus();
                break;

            case screenValues[2]:
                handleTarotCardArrowKeys(e, stepClass);
                break;

            case screenValues[3]:
                $("select[name='day']").focus();
                break;

            case screenValues[4]:
                handleGenderArrowKeys(e, stepClass);
                break;

            case screenValues[5]:
                $("input[name='city']").focus();
                break;

            case screenValues[6]:
            case screenValues[7]:
            case screenValues[8]:
            case screenValues[9]:
            case screenValues[10]:
                handleQuestionsArrowKeys(e, stepClass);
                break;

            case screenValues[11]:
                $("input[name='email']").focus();
                break;
        }
    }
});

const handleConcernsArrowKeys = (e, stepClass) => {
    const buttons = $(`${stepClass} .chat_buttons .chat_ask_btn`);
    if (buttons.length === 0) return;

    let selected = $(`${stepClass} .chat_buttons .chat_ask_btn.selected`);
    let selectedIndex = buttons.index(selected);

    // If no button is selected yet, select the first one
    if (selectedIndex === -1) {
        selectedIndex = 0;
        $(buttons).removeClass("selected");
        $(buttons[selectedIndex]).addClass("selected");
        return;
    }

    // Remove current selection
    $(buttons[selectedIndex]).removeClass("selected");

    // Update index based on arrow key
    if (e.key === "ArrowRight" && selectedIndex < buttons.length - 1) {
        selectedIndex++;
    } else if (e.key === "ArrowLeft" && selectedIndex > 0) {
        selectedIndex--;
    }

    // Add new selection
    $(buttons[selectedIndex]).addClass("selected");
};

const handleConcernsEnterKeys = (e, stepClass) => {
    const buttons = $(`${stepClass} .chat_buttons .chat_ask_btn`);
    if (buttons.length === 0) return;

    let selected = $(`${stepClass} .chat_buttons .chat_ask_btn.selected`);

    if (selected.length === 0) {
        selected = $(buttons[0]);
        selected.addClass("selected");
    }

    selected.trigger("click");
};

const handleFirstNameEnterKeys = (e, stepClass) => {
    const buttons = $(`${stepClass} .chat_buttons .first_name_submit`);
    if (buttons.length === 0) return;

    buttons.trigger("click");
};

const handleTarotCardArrowKeys = (e, stepClass) => {
    const tarotCards = $(`${stepClass} .chat_buttons .tarot_card`);

    if (tarotCards.length === 0) return;

    const selectedCard = $(`${stepClass} .chat_buttons .tarot_card.selected`);
    let selectedIndex = tarotCards.index(selectedCard);

    // If no card is selected yet, select the first one
    if (selectedIndex === -1) {
        selectedIndex = 0;
        tarotCards.removeClass("selected");
        $(tarotCards[selectedIndex]).addClass("selected");
        return;
    }

    // Remove current selection
    $(tarotCards[selectedIndex]).removeClass("selected");

    // Update index based on arrow key
    if (e.key === "ArrowRight" && selectedIndex < tarotCards.length - 1) {
        selectedIndex++;
    } else if (e.key === "ArrowLeft" && selectedIndex > 0) {
        selectedIndex--;
    }

    // Add new selection
    $(tarotCards[selectedIndex]).addClass("selected");
};

const handleTarotCardEnterKey = (e, stepClass) => {
    const tarotCards = $(`${stepClass} .chat_buttons .tarot_card`);
    if (tarotCards.length === 0) return;

    const selectedCard = $(`${stepClass} .chat_buttons .tarot_card.selected`);

    if (selectedCard.length === 0) {
        selectedCard = $(tarotCards[0]);
        selectedCard.addClass("selected");
    }

    selectedCard.trigger("click");
};

const handleDOBEnterKey = (e, stepClass) => {
    const buttons = $(`${stepClass} .chat_buttons .dob-cta`);
    if (buttons.length === 0) return;

    buttons.trigger("click");
};

const handleGenderArrowKeys = (e, stepClass) => {
    const genderButtons = $(`${stepClass} .chat_buttons .choose_gender_btn`);
    if (genderButtons.length === 0) return;

    let selectedButton = genderButtons.filter(".selected");
    let selectedIndex = genderButtons.index(selectedButton);

    // If no button is selected yet, select the first one
    if (selectedIndex === -1) {
        selectedIndex = 0;
        genderButtons.removeClass("selected");
        $(genderButtons[selectedIndex]).addClass("selected").find("input[type='radio']").prop("checked", true);
        return;
    }

    // Remove current selection
    $(genderButtons[selectedIndex]).removeClass("selected");

    // Update index based on arrow key
    if (e.key === "ArrowRight" && selectedIndex < genderButtons.length - 1) {
        selectedIndex++;
    } else if (e.key === "ArrowLeft" && selectedIndex > 0) {
        selectedIndex--;
    }

    // Add new selection
    $(genderButtons[selectedIndex]).addClass("selected").find("input[type='radio']").prop("checked", true);
};

const handleGenderEnterKey = (e, stepClass) => {
    const genderButtons = $(`${stepClass} .chat_buttons .choose_gender_btn`);
    if (genderButtons.length === 0) return;

    let selectedButton = genderButtons.filter(".selected");

    // If none is selected, select the first one
    if (selectedButton.length === 0) {
        selectedButton = $(genderButtons[0]);
        selectedButton.addClass("selected");
    }

    // Trigger the associated action (e.g. select the radio input)
    selectedButton.find("input[type='radio']").prop("checked", true).trigger("change");

    // Optionally trigger the label click if there's a handler on it
    selectedButton.trigger("click");
};

const handlePOBEnterKey = (e, stepClass) => {
    const buttons = $(`${stepClass} .chat_buttons .city_submit_btn`);
    if (buttons.length === 0) return;

    buttons.trigger("click");
};

const handleEmailEnterKey = (e, stepClass) => {
    const buttons = $(`${stepClass} .chat_buttons .email-submit`);
    if (buttons.length === 0) return;

    buttons.trigger("click");
};

const handleQuestionsArrowKeys = (e, stepClass) => {
    const buttons = $(`${stepClass} .chat_buttons .que_btn`);
    if (buttons.length === 0) return;

    let selected = $(`${stepClass} .chat_buttons .que_btn.selected`);
    let selectedIndex = buttons.index(selected);

    // If no button is selected yet, select the first one
    if (selectedIndex === -1) {
        selectedIndex = 0;
        $(buttons).removeClass("selected");
        $(buttons[selectedIndex]).addClass("selected");
        return;
    }

    // Remove current selection
    $(buttons[selectedIndex]).removeClass("selected");

    // Update index based on arrow key
    if (e.key === "ArrowRight" && selectedIndex < buttons.length - 1) {
        selectedIndex++;
    } else if (e.key === "ArrowLeft" && selectedIndex > 0) {
        selectedIndex--;
    }

    // Add new selection
    $(buttons[selectedIndex]).addClass("selected");
};

const handleQuestionEnterKey = (e, stepClass) => {
    const buttons = $(`${stepClass} .chat_buttons .que_btn`);
    if (buttons.length === 0) return;

    let selected = $(`${stepClass} .chat_buttons .que_btn.selected`);

    if (selected.length === 0) {
        selected = $(buttons[0]);
        selected.addClass("selected");
    }

    selected.trigger("click");
};