var loader_step_1 = $(".loader_step_1"),
    step_2_box = $(".step_2_box"),
    step_3_box = $(".step_3_box"),
    step_4_box = $(".step_4_box"),
    step_5_box = $(".step_5_box"),
    loader_steps = $(".loader_steps"),
    step_1_title = $(".step_1_title"),
    step_1_wheel = $(".step_1_wheel"),
    selectedSignImgClass = $(".selectedSign"),
    selectedSignNameClass = $(".signName"),
    selectedElementNameClass = $(".elementName"),
    selectedConcernImgClass = $(".concernImg"),
    selectedConcernMsgClass = $(".concernMsg"),
    selectedconcernBriefTextClass = $(".concernBriefText"),
    progressValue = $(".progressValue"),
    loadingText = $(".loadingText"),
    step_2_title = $(".step_2_title"),
    elementName = null,
    executedAnimationLoader = false,
    fadeTime =  500;
    timer =  3000;
    

const elements = {
    water: ['cancer', 'scorpio', 'pisces'],
    air: ['gemini', 'libra', 'aquarius'],
    fire: ['aries', 'leo', 'sagittarius'],
    earth: ['taurus', 'virgo', 'capricorn']
};

// $(document).ready(function() {
//     initiateLoader();   
// })


function getZodiacSignForLoader(month, day) {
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

function getElementForLoader(sign) {
    $.each(elements, (type, signs) => {
        if (signs.includes(sign)) {
            return type;
        }
    });
}

function getElementForLoader(sign) {
    $.each(elements, (type, signs) => {
        if (signs.includes(sign)) {
            elementName = type;
            return false;
        }
    });

    return elementName;
}


function fillUserDataForLoader() {
    let month = parseInt($('#gtp_ap_dob_month').val()) || new Date().getMonth() + 1,
        day = parseInt($('#gtm_ap_dob_day').val()) || new Date().getDate(),
        concerns = $('input[name="concerns"]:checked').val().toLowerCase() || 'love',
        sign = getZodiacSignForLoader(month, day),
        selectedSignImg = `${zodiacSetPath}/colored_set/${sign}.png`;
        selectedConcernImg = `${zodiacSetPath}/${concerns}.png`;
        elementName = getElementForLoader(sign);

    // Append Dynamic Values
    $(`.${sign}`).not(loader_step_1).addClass('active');
    selectedSignImgClass.not(loader_step_1).attr('src', selectedSignImg);
    selectedSignNameClass.html(zodiacSignsText[sign]);
    selectedElementNameClass.html(elementsText[elementName]);
    selectedConcernImgClass.attr('src', selectedConcernImg);
    selectedConcernMsgClass.html(concernText[concerns]);
    selectedconcernBriefTextClass.html(concernBriefText[concerns]);

    step_2_title = step_2_title.replace('[Zodiac Sign]', zodiacSignsText[sign]);
    step_2_title = step_2_title.replace('[Element]', elementsText[elementName]);


}

function initiateLoader() {
    loader_step_1.show();
    setTimeout(showZodiacLoader, timer);
}


function showZodiacLoader() {
    fillUserDataForLoader(zodiacSetPath);
    step_1_title.html(step_1_heading);
    progressValue.html('30%');
    $(".left-section").addClass("left-section-0");

    loader_steps.fadeIn(fadeTime, function() {
        setTimeout(showConcernLoader, timer);
    });
    
}

function showConcernLoader() {
    step_2_box.fadeOut(fadeTime, function() {
        progressValue.html('60%');
        step_1_title.html(step_2_heading);

        step_3_box.fadeIn(fadeTime, function() {
            setTimeout(showElementLoader, timer);
        });
    });
}

function showElementLoader() {
    step_3_box.fadeOut(fadeTime, function() {
        progressValue.html('90%');
        step_1_title.html(step_3_heading);

        step_4_box.fadeIn(fadeTime, function() {
            setTimeout(showElementDetailsLoader, timer);
        });
    });
}

function showElementDetailsLoader() {
    step_4_box.fadeOut(fadeTime, function() {
        $(".sign_wheel_div").addClass('opacity_40');
        step_1_title.css('visibility', 'hidden');
        progressValue.html('100%');
        loadingText.hide();

        step_5_box.fadeIn(fadeTime);
        executedAnimationLoader = true;
    });
}
