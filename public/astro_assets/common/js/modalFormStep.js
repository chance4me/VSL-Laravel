let isActive = false;
let activityTimeout;

// Show modal if no user activity
function showModalIfInactive() {
    if (!isActive) {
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
        activityTimeout = setTimeout(showModalIfInactive, 2000);
    }, 100);
}

startInactivityCheck();