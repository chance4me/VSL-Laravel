(function ($) {
    $.prefillFields = function (options) {
        let settings = $.extend({
            data: {},
        }, options);

        const inputMap = {
            "fname": "first_name",
            "lname": "last_name",
            "dob": {
                "day": "day",
                "month": "month",
                "year": "year"
            },
            "tob": {
                "hour": "hour",
                "minute": "minute"
            },
            "zodiac": "sign",
            "gender": "gender",
            "pob": "city",
            "concern": "concerns",
            "email": "email"
        };

        function splitDate(dateString) {
            const [day, month, year] = dateString.split("-");
            return {day, month, year};
        }

        function splitTime(timeString) {
            const [hour, minute] = timeString.split(":");
            return {hour, minute};
        }

        $.each(inputMap, function (key, inputName) {
            const value = settings.data[key];

            if (value) {
                if (key === "dob") {
                    const dateParts = splitDate(value);

                    const day = parseInt(dateParts.day, 10);
                    const month = parseInt(dateParts.month, 10);

                    $(`[name="${inputName.day}"]`).val(day);
                    $(`[name="${inputName.month}"]`).val(month);
                    $(`[name="${inputName.year}"]`).val(dateParts.year);
                } else if (key === "tob") {
                    const timeParts = splitTime(value);

                    const hour = parseInt(timeParts.hour, 10);
                    const minute = parseInt(timeParts.minute, 10);
                    
                    $(`[name="tobhr"]`).val(hour);
                    $(`[name="tobmin"]`).val(minute);

                } else if (key === "gender") {
                    $(`[name="${inputName}"][value="${value}"]`).prop('checked', true);
                    $(`[name="${inputName}"][value="${value}"]`).closest('div').addClass('selected');
                } else if (key === "concern") {
                        $(`[name="${inputName}"][value="${value}"]`).prop('checked', true);
                        $(`[name="${inputName}"][value="${value}"]`).closest('label').find('span').addClass('selected-span');
                } else if (key === "zodiac") {
                    $('.step_1').find(`div[data-sign="${value}"] a`).addClass('selected-sign');
                } else {
                    const $input = $(`[name="${inputName}"]`);
                    if ($input.is('select')) {
                        $input.find(`option[value="${value}"]`).prop('selected', true);
                    } else {
                        $input.val(value);
                    }
                }
            }
        });
    };
}(jQuery));
