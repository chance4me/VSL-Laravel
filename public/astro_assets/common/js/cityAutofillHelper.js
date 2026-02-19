function initCityAutocomplete() {
    var form = $('#nameForm');
    var input = $("input[name='city']");

    if (!form.length || !input.length) return;

    if (!$("input[name='latitude']").length) {
        form.append('<input type="hidden" name="latitude" value="">');
    }

    if (!$("input[name='longitude']").length) {
        form.append('<input type="hidden" name="longitude" value="">');
    }

    if (typeof google === "undefined" || !google.maps?.places) return;

    var options = {
        types: ['(cities)']
    };

    var autocomplete = new google.maps.places.Autocomplete(input.get(0), options);

    autocomplete.addListener('place_changed', function () {
        var place = autocomplete.getPlace();

        if (place.geometry && place.geometry.location) {
            const lat = place.geometry.location.lat();
            const lng = place.geometry.location.lng();

            form.find("input[name='latitude']").val(lat);
            form.find("input[name='longitude']").val(lng);
            form.find("input[name='city']").val(input.val());
        }
    });

    $.getJSON('https://ipapi.co/json/', function (data) {
        if (!data) return;

        var city = data.city || '';
        var country = data.country_name || '';
        var lat = data.latitude;
        var lng = data.longitude;

        if (city) {
            var cityString = country ? `${city}, ${country}` : city;
            input.val(cityString);
            form.find("input[name='city']").val(cityString);
        }

        if (lat && lng) {
            form.find("input[name='latitude']").val(lat);
            form.find("input[name='longitude']").val(lng);
        }
    });
}


$(document).ready(function () {
    initCityAutocomplete();
});
