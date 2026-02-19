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
        <img src="/astro_assets/common/images/menu-slider.png" class="dropdown_img" alt="Menu">
        <img src="/astro_assets/common/images/finger-slide.png" class="hand" alt="Doigt">
    </div>
    <div class="lead-gen mt-5">
        Réclamez votre lecture personnalisée gratuite
    </div>

    <div class="swiper-container">
        <div class="swiper-wrapper">
            <div class="swiper-slide">
                <img src="/astro_assets/common/images/stars.png" alt="étoiles" class="start">
                <p class="slider_text">
                    Waouh, c'était une révélation inattendue ! J'ai vraiment aimé le lire – c'était comme une petite surprise cosmique. Merci de partager !
                </p>
            </div>

            <div class="swiper-slide">
                <img src="/astro_assets/common/images/stars-4.png" alt="étoiles" class="start">
                <p class="slider_text">
                    Quel message cool ! Je ne m'attendais pas à ce retournement, mais cela a rendu le tout encore mieux. J'ai adoré !
                </p>
            </div>

            <div class="swiper-slide">
                <img src="/astro_assets/common/images/stars.png" alt="étoiles" class="start">
                <p class="slider_text">
                    C'était une lecture vraiment intéressante ! Complètement inattendue de la meilleure façon possible. J'ai adoré !
                </p>
            </div>

            <div class="swiper-slide">
                <img src="/astro_assets/common/images/stars-4.png" alt="étoiles" class="start">
                <p class="slider_text">
                    Waouh, c'était inattendu ! J'ai vraiment aimé le lire – une super surprise !
                </p>
            </div>

            <div class="swiper-slide">
                <img src="/astro_assets/common/images/stars-4-5.png" alt="étoiles" class="start">
                <p class="slider_text">
                    Je ne m'y attendais pas ! Court mais super amusant à lire. J'ai adoré l'ambiance.
                </p>
            </div>
        </div>
    </div>

    <div class="con_btn mt-3">
        <button class="continue_btn scroll-top-cta px-2">Continuez pour obtenir votre lecture personnalisée gratuite</button>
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