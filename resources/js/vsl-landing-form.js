/**
 * VSL Landing Form Handler
 * Intercepts "GET MY READING" button click and submits to VSL API
 * 
 * This script handles the form submission from the Laravel landing page (231922)
 * and redirects to the VSL player after successful submission.
 */
class VSLLandingFormHandler {
    constructor() {
        this.init();
    }

    init() {
        // Wait for DOM to be ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => this.setupHandler());
        } else {
            this.setupHandler();
        }
    }

    setupHandler() {
        // Find the "GET MY READING" button - it has classes: step_9_next emailButtonClick
        const getReadingBtn = document.querySelector('.step_9_next.emailButtonClick, .step_9_next, .emailButtonClick');
        
        if (!getReadingBtn) {
            console.warn('[VSL Landing Form] GET MY READING button not found');
            return;
        }

        // Intercept button click
        getReadingBtn.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            
            // Prevent default form submission
            const form = document.getElementById('nameForm');
            if (form) {
                const originalSubmit = form.onsubmit;
                form.onsubmit = (e) => {
                    e.preventDefault();
                    return false;
                };
            }
            
            this.handleGetReadingClick();
        });
    }

    async handleGetReadingClick() {
        try {
            // Collect form data
            const formData = this.collectFormData();
            
            if (!this.validateFormData(formData)) {
                console.error('[VSL Landing Form] Form validation failed');
                return;
            }

            // Show loading state
            this.setLoadingState(true);

            // Submit to API
            const response = await fetch('/api/quiz/submit', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                },
                body: JSON.stringify(formData),
            });

            const result = await response.json();

            if (result.success && result.data?.userData) {
                // Store userData in localStorage (temporary until sessions are implemented)
                localStorage.setItem('vsl_userData', JSON.stringify(result.data.userData));
                
                // Redirect to VSL player
                window.location.href = '/vsl/player';
            } else {
                throw new Error(result.error?.message || 'Failed to submit quiz');
            }
        } catch (error) {
            console.error('[VSL Landing Form] Error:', error);
            this.setLoadingState(false);
            alert('Failed to submit. Please try again.');
        }
    }

    collectFormData() {
        const form = document.getElementById('nameForm');
        if (!form) {
            throw new Error('Form not found');
        }

        // Get name - combine first_name and last_name
        const firstName = form.querySelector('input[name="first_name"]')?.value?.trim() || '';
        const lastName = form.querySelector('input[name="last_name"]')?.value?.trim() || '';
        const name = `${firstName} ${lastName}`.trim() || firstName || lastName || 'User';

        // Get date of birth - day, month, year
        const dateOfBirth = this.getDateOfBirth(form);

        // Get time of birth - tobhr (hour) and tobmin (minute)
        const timeOfBirth = this.getTimeOfBirth(form);

        // Get birth location - city, latitude, longitude
        const birthLocation = this.getBirthLocation(form);

        // Get gender - male, female, or non-binary
        const gender = this.getGender(form);

        // Get concern - work, finance, love, or general
        const concern = this.getConcern(form);

        return {
            name: name,
            dateOfBirth: dateOfBirth,
            timeOfBirth: timeOfBirth,
            birthLocation: birthLocation,
            gender: gender,
            concern: concern,
        };
    }

    getDateOfBirth(form) {
        // Try to get from hidden inputs first (mobile date picker)
        let day = form.querySelector('input[name="day"]')?.value || '';
        let month = form.querySelector('input[name="month"]')?.value || '';
        let year = form.querySelector('input[name="year"]')?.value || '';

        // If not found, try select elements (desktop)
        if (!day || !month || !year) {
            day = form.querySelector('select[name="day"]')?.value || '';
            month = form.querySelector('select[name="month"]')?.value || '';
            year = form.querySelector('select[name="year"]')?.value || '';
        }

        // Validate and format
        if (!day || !month || !year) {
            throw new Error('Date of birth is incomplete');
        }

        // Format as YYYY-MM-DD
        const dayPadded = String(day).padStart(2, '0');
        const monthPadded = String(month).padStart(2, '0');
        const yearPadded = String(year);

        return `${yearPadded}-${monthPadded}-${dayPadded}`;
    }

    getTimeOfBirth(form) {
        // Get hour and minute from hidden inputs (mobile) or select elements (desktop)
        let hour = form.querySelector('input[name="tobhr"]')?.value || 
                   form.querySelector('select[name="tobhr"]')?.value || '';
        let minute = form.querySelector('input[name="tobmin"]')?.value || 
                    form.querySelector('select[name="tobmin"]')?.value || '';

        // Check if user knows birth time
        const knowBirthTime = form.querySelector('input[name="know_birth_time"]:checked');
        if (knowBirthTime && knowBirthTime.value === 'no') {
            // Default to 12:00 if user doesn't know
            hour = '12';
            minute = '00';
        }

        // If still empty, default to 12:00
        if (!hour || !minute) {
            hour = '12';
            minute = '00';
        }

        // Format as HH:MM
        const hourPadded = String(hour).padStart(2, '0');
        const minutePadded = String(minute).padStart(2, '0');

        return `${hourPadded}:${minutePadded}`;
    }

    getBirthLocation(form) {
        const cityInput = form.querySelector('input[name="city"]');
        const cityName = cityInput?.value?.trim() || '';

        // Get latitude and longitude from hidden fields
        const latField = form.querySelector('input[name="latitude"]');
        const lngField = form.querySelector('input[name="longitude"]');

        let lat = parseFloat(latField?.value || '0');
        let lng = parseFloat(lngField?.value || '0');

        // If coordinates are not set, use default for common cities
        if (lat === 0 || lng === 0) {
            const defaultCoords = this.getDefaultCoordinates(cityName);
            lat = defaultCoords.lat;
            lng = defaultCoords.lng;
        }

        // Get timezone - try to get from form or default to -5.0 (US Eastern)
        const timezoneField = form.querySelector('input[name="timezone"], input[name="tzone"]');
        const timezone = parseFloat(timezoneField?.value || '-5.0');

        return {
            name: cityName || 'Unknown',
            lat: lat,
            lng: lng,
            timezone: timezone,
        };
    }

    getDefaultCoordinates(cityName) {
        const cityLower = cityName.toLowerCase();
        const defaultCoords = {
            'new york': { lat: 40.7128, lng: -74.0060 },
            'los angeles': { lat: 34.0522, lng: -118.2437 },
            'chicago': { lat: 41.8781, lng: -87.6298 },
            'houston': { lat: 29.7604, lng: -95.3698 },
            'phoenix': { lat: 33.4484, lng: -112.0740 },
            'philadelphia': { lat: 39.9526, lng: -75.1652 },
            'san antonio': { lat: 29.4241, lng: -98.4936 },
            'san diego': { lat: 32.7157, lng: -117.1611 },
            'dallas': { lat: 32.7767, lng: -96.7970 },
            'san jose': { lat: 37.3382, lng: -121.8863 },
            'london': { lat: 51.5074, lng: -0.1278 },
            'paris': { lat: 48.8566, lng: 2.3522 },
            'tokyo': { lat: 35.6762, lng: 139.6503 },
            'toronto': { lat: 43.6532, lng: -79.3832 },
            'sydney': { lat: -33.8688, lng: 151.2093 },
            'melbourne': { lat: -37.8136, lng: 144.9631 },
        };

        // Try to find matching city
        for (const [key, coords] of Object.entries(defaultCoords)) {
            if (cityLower.includes(key)) {
                return coords;
            }
        }

        // Default to New York if not found
        return { lat: 40.7128, lng: -74.0060 };
    }

    getGender(form) {
        const genderField = form.querySelector('input[name="gender"]:checked');
        const genderValue = genderField?.value || 'male';

        // Map non-binary to other
        if (genderValue === 'non-binary') {
            return 'other';
        }

        return genderValue;
    }

    getConcern(form) {
        const concernField = form.querySelector('input[name="concerns"]:checked');
        const concernValue = concernField?.value || 'general';

        // Map concern values to API format
        const concernMap = {
            'work': 'career',
            'finance': 'finance',
            'love': 'love',
            'general': 'general',
            'health': 'health',
            'spirituality': 'spirituality',
        };

        return concernMap[concernValue.toLowerCase()] || 'general';
    }

    validateFormData(data) {
        if (!data.name || data.name.trim().length < 2) {
            alert('Please enter your name');
            return false;
        }

        if (!data.dateOfBirth) {
            alert('Please enter your date of birth');
            return false;
        }

        // Validate date format
        const dateRegex = /^\d{4}-\d{2}-\d{2}$/;
        if (!dateRegex.test(data.dateOfBirth)) {
            alert('Please enter a valid date of birth');
            return false;
        }

        if (!data.birthLocation || !data.birthLocation.name || data.birthLocation.name.trim().length < 2) {
            alert('Please enter your birth location');
            return false;
        }

        return true;
    }

    setLoadingState(loading) {
        const button = document.querySelector('.step_9_next.emailButtonClick, .step_9_next, .emailButtonClick');
        if (button) {
            if (loading) {
                button.disabled = true;
                const originalText = button.innerHTML;
                button.setAttribute('data-original-text', originalText);
                button.innerHTML = '<i class="fa fa-spinner fa-spin px-2"></i>Loading...';
            } else {
                button.disabled = false;
                const originalText = button.getAttribute('data-original-text');
                if (originalText) {
                    button.innerHTML = originalText;
                }
            }
        }
    }
}

// Initialize when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        new VSLLandingFormHandler();
    });
} else {
    new VSLLandingFormHandler();
}
