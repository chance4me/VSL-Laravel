<input type="text" class="{{ $inputClasses }}" placeholder="{{ $texts->first_name }}" name="first_name" id="{{ getDynamicVariables('gtm_firstname_id') }}" onkeypress="validateInputName(event)" onpaste="return false;">

<script>
    function validateInputName(event) {
        const charCode = event.which ? event.which : event.keyCode;
        
        // Check for disallowed characters (including digits and specific symbols)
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
</script>