function initDatePicker(dayClass, monthClass, yearClass) {
    const monthSelect = $(monthClass);
    const daySelect   = $(dayClass);
    const yearSelect  = $(yearClass);

    function updateDays() {
        const month = parseInt(monthSelect.val());
        const year  = parseInt(yearSelect.val());

        if (!month) return;

        let daysInMonth;

        // Leap year logic
        if (month === 2) {
            if (year && ((year % 4 === 0 && year % 100 !== 0) || year % 400 === 0)) {
                daysInMonth = 29;
            } else {
                daysInMonth = 28;
            }
        } else if ([4, 6, 9, 11].includes(month)) {
            daysInMonth = 30;
        } else {
            daysInMonth = 31;
        }

        const currentDay = parseInt(daySelect.val());

        daySelect.find("option[value!='']").remove();

        for (let i = 1; i <= daysInMonth; i++) {
            daySelect.append(`<option value="${i}">${i}</option>`);
        }

        if (currentDay && currentDay <= daysInMonth) {
            daySelect.val(currentDay);
        }
    }

    monthSelect.on("change", updateDays);
    yearSelect.on("change", updateDays);
}

$(document).ready(function () {
    initDatePicker(".day", ".month", ".year");
    initDatePicker(".partner_day", ".partner_month", ".partner_year");
});
