<style>
	.animated_envelope_div .envelope_title_text {
		color: #fff;
		letter-spacing: -.5px;
		line-height: normal;
		text-align: center;
		margin-bottom: 20px;
	}

	.animated_envelope_div .countdown_text {
		color: #fff;
		font-size: 18px;
		font-style: normal;
		font-weight: 600;
		line-height: normal;
		text-align: center;
		margin-bottom: 16px;
	}

	.animated_envelope_div {
        background: url(/astro_assets/common/images/horoscope-faded-orange.png);
        border: 2px solid #FF8F4E;
        border-radius: 20px;
        padding: 60px 60px;
        background-size: cover;
        background-position: center;
    }
    .content-manager-step-bg {
        box-shadow: 0 0 3em 5px #140e0b63;
        border-radius: 24px;
        background-color: #140e0c9c;
        border: 1px solid #fff;
        padding: 34px 24px;
    }

	#envelope {
		position: relative;
		width: 280px;
		height: 180px;
		border-bottom-left-radius: 6px;
		border-bottom-right-radius: 6px;
		margin-left: auto;
		margin-right: auto;
		top: 120px;
		background-color: #00334c;
		box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
	}

	.front {
		position: absolute;
		width: 0;
		height: 0;
		z-index: 3;
	}

	.flap {
		border-left: 140px solid transparent;
		border-right: 140px solid transparent;
		border-bottom: 82px solid transparent;
		border-top: 98px solid #ba080a;
		transform-origin: top;
		pointer-events: none;
	}

	.pocket {
		border-left: 140px solid #e30c16;
		border-right: 140px solid #e30c16;
		border-bottom: 90px solid #ea1822;
		border-top: 90px solid transparent;
		border-bottom-left-radius: 6px;
		border-bottom-right-radius: 6px;
	}

	.letter {
		position: relative;
		background-color: #fff;
		width: 90%;
		margin-left: auto;
		margin-right: auto;
		height: 90%;
		top: 5%;
		border-radius: 6px;
		box-shadow: 0 2px 26px rgba(0, 0, 0, 0.12);
	}

	.letter:after {
		content: "";
		position: absolute;
		top: 0;
		bottom: 0;
		left: 0;
		right: 0;
		background-image: linear-gradient(180deg, rgba(255, 255, 255, 0) 25%, rgba(215, 227, 239, 0.7) 55%, #d7e3ef 100%);
	}

	.words {
		position: absolute;
		left: 50%;
		width: 100%;
		text-align: center;
		transform: translateX(-50%);
		color: #000;
		font-size: 16px;
		font-style: normal;
		font-weight: 600;
		line-height: normal;
		text-align: center;
	}

	.words.line1 {
		top: 15%;
		width: 90%;
	}

	.open .flap {
		transform: rotateX(180deg);
		transition: transform 0.4s ease, z-index 0.6s;
		z-index: 1;
	}

	.close .flap {
		transform: rotateX(0deg);
		transition: transform 0.4s 0.6s ease, z-index 1s;
		z-index: 5;
	}

	.close .letter {
		transform: translateY(0px);
		transition: transform 0.4s ease, z-index 1s;
		z-index: 1;
	}

	.open .letter {
		transform: translateY(-60px);
		transition: transform 0.4s 0.6s ease, z-index 0.6s;
		z-index: 2;
	}

	.envlope-wrapper {
		height: 310px;
	}

	.ty_sub_text {
		font-family: "Jost", serif;
        font-weight: 400;
        font-size: 24px;
        line-height: normal;
        margin-top: 20px;
        margin-bottom: 20px;
	}

	@media (max-width: 1390px) {
		#envelope {
			width: 260px;
			height: 160px;
			top: 110px;
		}

		.flap {
			border-left: 130px solid transparent;
			border-right: 130px solid transparent;
			border-bottom: 72px solid transparent;
			border-top: 88px solid #ba080a;
		}

		.pocket {
			border-left: 130px solid #e30c16;
			border-right: 130px solid #e30c16;
			border-bottom: 80px solid #ea1822;
			border-top: 80px solid transparent;
		}

		.envlope-wrapper {
			height: 280px;
		}

		.words.line1 {
			top: 13%;
		}

		.animated_envelope_div .countdown_text {
			font-size: 16px;
		}

		.animated_envelope_div .envelope_title_text {
			font-size: 18px;
		}
	}
	@media (max-width: 768px) {
        .animated_envelope_div {
            padding: 20px 20px;
        }
    }
</style>
<div class="animated_envelope_div date-step-box">
	<div class="row">
		<div class="col-12 text-center content-manager-step-bg">
			<h3 class="envelope_title_text step_title">
				Get ready, <span class="customerName">[Name]</span>! Your free horoscope reading is flying to your email now!
			</h3>
			<p class="countdown_text">Expect it in <span><span id="seconds">10</span> seconds</span> in your inbox/spam!</p>
			<p class="error d-none text-after-coundown">The cosmos had a slight detour, but your horoscope reading is almost there</p>

			<div class="envlope-wrapper">
				<div id="envelope" class="close">
					<div class="front flap"></div>
					<div class="front pocket"></div>
					<div class="letter">
						<div class="words line1 ty_sub_text"><span class="customerName">[Name]</span>'s horoscope reading</div>
						<div class="words line2"></div>
						<div class="words line3"></div>
						<div class="words line4"></div>
					</div>

				</div>
			</div>

		</div>
	</div>
</div>

<script type="text/javascript">
  $(function () {
    const $gtmScreenPending = $(".gtm-screen-pending")[0];
    const secElement = $("#seconds");
    const envelope = $('#envelope');
    const afterCoundownText = $('.text-after-coundown');
    const customerName = $('.customerName');
    let countdownInterval;
    let timeLeft = 10;

    // Countdown function
    const countdown = () => {
      secElement.html(timeLeft);
      countdownInterval = setInterval(() => {
        timeLeft--;
        secElement.html(timeLeft);
        if (timeLeft <= 0) {
          clearInterval(countdownInterval);
          afterCoundownText.removeClass('d-none');
        }
      }, 1000);
    };

    // Function to open the envelope
    const openEnvelope = () => {
      envelope.addClass("open").removeClass("close");
    };

    // Function to observe display changes
    const observeDisplayChange = () => {
      if ($gtmScreenPending) {
        const observer = new MutationObserver(mutations => {
          mutations.forEach(mutation => {
            if (mutation.type === 'attributes') {
              const currentDisplay = window.getComputedStyle($gtmScreenPending).display;
              const hasDnoneClass = $gtmScreenPending.classList.contains('d-none');

              if (currentDisplay === 'block' || !hasDnoneClass) {
				customerName.html($("input[name=first_name]").val());
                countdown();
                openEnvelope();
                observer.disconnect();
              }
            }
          });
        });

        observer.observe($gtmScreenPending, { attributes: true });
      }
    };

    // Initialize observation
    observeDisplayChange();
  });
</script>
