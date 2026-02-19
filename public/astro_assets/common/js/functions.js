// Check for disallowed characters
function validateInputName(event) {
    const charCode = event.which ? event.which : event.keyCode;
    const disallowedChars = [
        48, 49, 50, 51, 52, 53, 54, 55, 56, 57, // Digits 0-9
        58, 59, 60, 61, 62, 63, 64, // : ; < = > ?
        40, 41, 38, 64, 34, 33, 126, 60, 62, // ( ) & @ " ! ~ < >
        42, 35, 37, 91, 93, 123, 125, 44, 39, // * # % [ ] { } , '
        92, 47, 36, 94, 95, 43, 124 // \ and / $ ^ _ + |
    ];

    if (disallowedChars.includes(charCode)) {
        event.preventDefault(); // Prevent disallowed characters
    }
}

$('input[name="first_name"]').on('keypress paste', validateInputName);
$('input[name="city"]').on('keypress paste', validateInputName);

// Get Zodiac Based On Birth Date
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

// Open Terms Modal Script

$(".terms-modal-open").click(function () {
    $("#include_terms").modal("show");
});
$(".privacy-modal-open").click(function () {
    $("#include_privacy_policy").modal("show");
});
$(".ethical-rule-modal-open").click(function () {
    $("#terms_pp").modal("show");
    $("#ethical_popup").modal("show");
});
$(".gdpr-modal-open").click(function () {
    $("#gdpr_popup").modal("show");
});
$(".cookie-policy-modal-open").click(function () {
    $("#cookie_policy").modal("show");
});