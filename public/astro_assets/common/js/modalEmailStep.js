let isActive = false;
let activityTimeout;

// Show modal if no user activity
function showModalIfInactive() {
    if (!isActive) {
        $('.gtm-screen-city, .gtm-screen-birthtimeknown, .gtm-screen-concern').addClass('d-none');
        $('.gtm-screen-email').removeClass('d-none');
        $('.gtm-screen-email').show();
        $('.gtm-concern[value="work"]').prop('checked', true);
        $('#modalFormContainer').append($('#nameForm'));
        $('#formModal').modal('show');
    }
}

// Reset activity on interaction
function setUserActive() {
    isActive = true;
    clearTimeout(activityTimeout);
}

// Start inactivity timer
function startInactivityCheck() {
    isActive = false;
    clearTimeout(activityTimeout);

    setTimeout(() => {
        document.addEventListener('mousemove', setUserActive, { once: true });
        document.addEventListener('keydown', setUserActive, { once: true });
        document.addEventListener('click', setUserActive, { once: true });
        activityTimeout = setTimeout(showModalIfInactive, 10000);
    }, 100);
}