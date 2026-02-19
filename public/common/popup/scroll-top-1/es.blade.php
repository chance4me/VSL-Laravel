<link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
<style>
    .popup {
        position: fixed;
        bottom: -200px;
        left: 0;
        width: 100%;
        background-color: #f6f2f2;
        color: #000;
        padding: 20px;
        text-align: center;
        display: none;
        z-index: 9999;
        border-radius: 10px 10px 0 0;
        transition: bottom 0.5s ease;
    }

    .popup.show {
        bottom: 0;
    }

    .popup .hand-icon {
        font-size: 50px;
        margin-bottom: 10px;
    }

    .popup .lead-gen {
        font-size: 20px;
        font-weight: bold;
    }

    .scroll-top-cta {
        width: fit-content;
        font-size: 16px;
        background: #4556a6;
        box-shadow: none;
        animation: none;
    }

    /* Hand Animation */
    .dropdown {
        position: relative;
        display: flex;
        justify-content: center;
        align-items: center;
        width: 100%;
        animation: swipeLeft 1.5s infinite ease-in-out;
    }

    .dropdown:hover .dropdown-content {
        display: block;
    }

    .dropdown .dropdown_img {
        width: 250px;
        height: 60px;
        cursor: pointer;
    }

    .dropdown .hand {
        width: 60px;
        height: 60px;
        cursor: pointer;
    }

    .hand {
        position: absolute;
        width: 40px;
        height: 40px;
        bottom: -40px;
        left: 56%;
        transform: translateX(-50%);
        animation: swipeLeft 1.5s infinite ease-in-out;
    }
    @keyframes swipeLeft {
        0% { transform: translateX(0); }
        50% { transform: translateX(-20px); }
        100% { transform: translateX(0); }
    }

    /*Slider Style Start*/
    .swiper-slide img {
        width: 100px;
        justify-content: center;
        display: inline-block;
    }
    .swiper-slide p {
        text-align: center;
        font-size: 16px;
        color: #000000;
    }
    /*Slider Style End*/
    
    @media screen and (max-width: 768px) {
        .dropdown .dropdown_img {
            width: 200px;
        }
        .dropdown .hand {
            width: 50px;
            height: 50px;
        }
        .scroll-top-cta {
            font-size: 12px;
        }
    }
</style>

<!-- Popup -->
<div class="popup" id="popup">
    <div class="dropdown justify-content-center hand-icons">
        <img src="/astro_assets/common/images/menu-slider.png" class="dropdown_img" alt="Menú">
        <img src="/astro_assets/common/images/finger-slide.png" class="hand" alt="Dedo">
    </div>
    <div class="lead-gen mt-5">
        Reclama tu lectura personalizada gratuita
    </div>

    <div class="swiper-container">
        <div class="swiper-wrapper">
            <div class="swiper-slide">
                <img src="/astro_assets/common/images/stars.png" alt="estrellas" class="start">
                <p class="slider_text">
                    ¡Vaya, fue una revelación inesperada! Disfruté mucho leerlo; fue como una pequeña sorpresa cósmica. ¡Gracias por compartirlo!
                </p>
            </div>

            <div class="swiper-slide">
                <img src="/astro_assets/common/images/stars-4.png" alt="estrellas" class="start">
                <p class="slider_text">
                    ¡Qué mensaje tan genial! No me esperaba ese giro, pero hizo que todo fuera aún mejor. ¡Me encantó!
                </p>
            </div>

            <div class="swiper-slide">
                <img src="/astro_assets/common/images/stars.png" alt="estrellas" class="start">
                <p class="slider_text">
                    ¡Fue una lectura tan interesante! Me sorprendió de la mejor manera posible. ¡Me encantó!
                </p>
            </div>

            <div class="swiper-slide">
                <img src="/astro_assets/common/images/stars-4.png" alt="estrellas" class="start">
                <p class="slider_text">
                    ¡Vaya, eso fue inesperado! Disfruté mucho leerlo, ¡una sorpresa genial!
                </p>
            </div>

            <div class="swiper-slide">
                <img src="/astro_assets/common/images/stars-4-5.png" alt="estrellas" class="start">
                <p class="slider_text">
                    ¡No me lo vi venir! Corto pero súper divertido de leer. Me encantó la vibra.
                </p>
            </div>
        </div>
    </div>

    <div class="con_btn mt-3">
        <button class="continue_btn scroll-top-cta px-2">Continúa para recibir tu lectura personalizada gratuita</button>
    </div>
</div>

<script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
<script>
    $(document).ready(function() {
        var popupShown = false;
        var popUpTimer;

        function isBelowFold() {
            var threshold = $(document).height() * 0.3;
            return $(window).scrollTop() > threshold;
        }

        function showPopUp() {
            if (!popupShown) {
                $("#popup").fadeIn().addClass('show');
                popupShown = true;
            }
        }

        function hidePopUp() {
            $("#popup").removeClass('show').fadeOut();
            popupShown = false;
        }

        // Timer to show pop-up after 10 seconds if user is below the fold
        $(window).scroll(function() {
            clearTimeout(popUpTimer);

            popUpTimer = setTimeout(function() {
                if (isBelowFold() && !popupShown) {
                    setTimeout(showPopUp, 10000);
                }
                if (popupShown && !isBelowFold()) {
                    hidePopUp();
                }
                if (isBelowFold() && popupShown) {
                    clearTimeout(popUpTimer);
                }
            }, 50); 
        });

        $(".scroll-top-cta, .hand-icons").on("click", function() {
            $('body,html').animate({
                scrollTop: 0
            }, 100);
            hidePopUp();
        });

        var swiper = new Swiper('.swiper-container', {
            slidesPerView: 1,
            spaceBetween: 100,
            loop: true,
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
            }
        });
    });
</script>