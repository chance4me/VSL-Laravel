//Spanish Phone Number Validation
function isValidSpanishPhoneNumber(phone) {
    const regex = /^[6789]\d{8}$/;
    return regex.test(phone);
}