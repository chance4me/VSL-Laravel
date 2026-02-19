    document.addEventListener('DOMContentLoaded', function () {
        let currentSlideIndex = 0;
        const slides = [...document.querySelectorAll('[id^="confirmationpage_"]')];
        slides.sort((a, b) => {
            const indexA = parseInt(a.id.split('_')[1], 10);
            const indexB = parseInt(b.id.split('_')[1], 10);
            return indexA - indexB;
        });

        const prevButton = document.getElementById('btnPrev');
        const nextButton = document.getElementById('btnNext');
        const buyerInfo = document.getElementById('buyerInfo');
        const buyerIds = [...slides].map(slide => slide.getAttribute('data-buyer-id'));
        const buyerNames = [...slides].map(slide => slide.getAttribute('data-buyer-name'));

        function updateSlides() {
            slides.forEach((slide, index) => {
                slide.style.display = index === currentSlideIndex ? 'block' : 'none';
            });
            if (buyerInfo) {
                document.getElementById('buyerId').textContent = buyerIds[currentSlideIndex] || 'Unknown';
                document.getElementById('buyerName').textContent = buyerNames[currentSlideIndex] || 'Unknown';
            }
        }

        prevButton.addEventListener('click', function () {
            currentSlideIndex = (currentSlideIndex > 0) ? currentSlideIndex - 1 : slides.length - 1;
            updateSlides();
        });

        nextButton.addEventListener('click', function () {
            currentSlideIndex = (currentSlideIndex < slides.length - 1) ? currentSlideIndex + 1 : 0;
            updateSlides();
        });

        updateSlides();
    });
