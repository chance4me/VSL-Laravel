<style>
@import url('https://fonts.googleapis.com/css2?family=Lato:wght@100;300;400;700;900&display=swap');
@font-face {
    font-family: 'Aurora Regular';
    font-style: normal;
    font-weight: normal;
    src: local('Aurora Regular'), url('/astro_assets/common/css/loader-animation/fonts/Aurora-gx4V6.woff') format('woff');
}
@font-face {
    font-family: 'intro_light_capsregular';
    src: url('/astro_assets/common/css/loader-animation/fonts/intro-light-caps-webfont.woff2') format('woff2'),
         url('/astro_assets/common/css/loader-animation/fonts/intro-light-caps-webfont.woff') format('woff');
    font-weight: normal;
    font-style: normal;
}

.lato{
    font-family: 'Lato', sans-serif;
}
.Aurora{
    font-family: 'Aurora Regular';
}
.intro-light{
  font-family: 'intro_light_capsregular';
}




.sign_loader_title{
  font-family: 'Aurora Regular';
  font-size: 44px;
  font-weight: 400;
  line-height: 64px;
  text-align: center;
  color: {{$cssVariables['sign_loader_title_text'] ?? '#fff'}};
  margin-bottom: 30px;
}
.sign_loader_text_design {
  border: 3px solid {{$cssVariables['sign_loader_text_design_border'] ?? '#4556A6'}};
  background-color: {{$cssVariables['sign_loader_text_design_bg'] ?? '#1a1347b4'}};
  border-radius: 55px;
  backdrop-filter: blur(77px);
  display: flex;
  justify-content: center;
  align-items: center;
  flex-direction: column;
  min-height: 320px;
  padding: 16px;
  text-align: center;
}
.display_element_text {
  display: flex;
  justify-content: center;
  align-items: center;
  flex-direction: column;
}

 .sign_display_text img{width: 40%;}
 .sign_display_text h4{
  font-size: 38px;
  font-weight: 400;
  line-height: 64px;
  text-align: center;
  margin-bottom: 8px;
  margin-top: 8px;
}
 .sign_display_text p{
  font-family: 'Lato', sans-serif;
  font-size: 24px;
  font-weight: 400;
  line-height: 37.41px;
  text-align: center;
  margin-bottom: 0px;
}
.display_sign_title{
  font-family: 'Aurora Regular';
  font-size: 32px;
  font-weight: 400;
  line-height: 58.94px;
  text-align: center;
  margin-bottom: 50px;
}
.display_element_text  .element_shadow{
  border-radius: 144px;
  background: {{$cssVariables['element_shadow_bg'] ?? '#4556a62b'}};
  width: 94px;
    height: 16px;
    border-radius: 50%;
    margin-top: 14px;
}
.display_element_text img{
  max-width: 28%;
}
.display_element_text p, .display_lovelife_text p{
  font-family: 'Lato', sans-serif;
  font-size: 24px;
  font-weight: 400;
  line-height: 32.8px;
  text-align: center;
  margin: 31px 0px 0px;
}
.display_lovelife_text .w-70{width: 70%;margin: 0 auto;}
.display_horscope_text p{
  font-family: 'Aurora Regular';
  font-size: 32px;
  font-weight: 400;
  line-height: 52px;
  text-align: center;
  margin-bottom: 0px;
}
.bottom_loading_div{margin-top: 10px;}
.bottom_loading_div .loader_counter h6{
  font-family: 'intro_light_capsregular';
  font-size: 56px;
  font-weight: 300;
  line-height: 66px;
  text-align: center;
  margin-bottom: 0px;
}
.opacity_40{opacity: 40%; transition: 2s all;}
.left-section{transition: transform 0.6s ease;transform: translateX(35%);}
.left-section-0{transform: none;}
/* zodic wheel roataion */
.rotate_wheel{ animation: rotation 20s linear infinite;}
.rotation_stop{animation-play-state: paused;}
@keyframes rotation {
 0%{
    transform: rotate(0deg);
   }
100%{
    transform: rotate(360deg);
   }
}

/* loading text animation */
.loading {
  font-family: 'intro_light_capsregular';
  font-size: 54px;
  font-weight: 300;
  line-height: 66px;
  text-align: center;
  letter-spacing: -8px;
}
.loading span {
  display: inline-block;
}


.right_loading_text span {
  
  animation: right_loading_text 0.9s infinite alternate;
}
.right_loading_text span:nth-child(2) {
  animation-delay: 0.1s;
}
.right_loading_text span:nth-child(3) {
  animation-delay: 0.2s;
}
.right_loading_text span:nth-child(4) {
  animation-delay: 0.3s;
}
.right_loading_text span:nth-child(5) {
  animation-delay: 0.4s;
}
.right_loading_text span:nth-child(6) {
  animation-delay: 0.5s;
}
.right_loading_text span:nth-child(7) {
  animation-delay: 0.6s;
}
.right_loading_text span:nth-child(8) {
  animation-delay: 0.7s;
}
.right_loading_text span:nth-child(9) {
  animation-delay: 0.8s;
}
.right_loading_text span:nth-child(10) {
  animation-delay: 0.9s;
}

@keyframes right_loading_text {
  0% {
    transform: scale(1);
    opacity: 1;
  }
  100% {
    transform: scale(0.850);
    opacity: .5;
  }
}

 /* ---- particles.js container ---- */
#particles-js {
  position: fixed;
  width: 100%;
  height: 100%;
  left: 0;
  top: 0;
  z-index: -1;
  background-color: transparent;
  background-image: url("");
  background-repeat: no-repeat;
  background-size: cover;
  background-position: 50% 50%;
} /* ---- stats.js ---- */
.count-particles {
  background: #000022;
  position: absolute;
  top: 48px;
  left: 0;
  width: 80px;
  color: #13e8e9;
  font-size: 0.8em;
  text-align: left;
  text-indent: 4px;
  line-height: 14px;
  padding-bottom: 2px;
  font-family: 'lato', sans-serif;
  font-weight: bold;
}
.js-count-particles {
  font-size: 1.1em;
}
#stats,
.count-particles {
  -webkit-user-select: none;
  margin-top: 5px;
  margin-left: 5px;
}
#stats {
  border-radius: 3px 3px 0 0;
  overflow: hidden;
}
.count-particles {
  border-radius: 0 0 3px 3px;
}

/*WHEEL*/
.sign_wheel_div{
  position: relative;
  display: inline-block;
  width: 500px;
  height: 500px;
}
.sign_wheel_div:before{
  content:'';
  position:absolute;
  border-radius: 675px;
  opacity: 0.2;
  background: {{$cssVariables['sign_wheel_div_bg'] ?? '#fff'}};
  filter: blur(150px); 
  width: 100%;
  height: 100%;
  left: 50%;
  top: 50%;
  transform: translate(-50%, -50%);
}

#wheel{
  width:100%;
  height:100%;
  border-radius:50%;  
  position:relative;
  overflow:hidden;
  border:2px solid {{$cssVariables['wheel_border'] ?? '#fff'}};
  transform: rotate(0deg);
  background: transparent;

}

#inner-wheel{width: 100%;height: 100%;}

#wheel div.sec{
  position: absolute;
    width: 0;
    height: 100%;
    border-left: 70px solid transparent;
    border-right: 70px solid transparent;
    border-top: 248px solid transparent;
    left: 35.5%;
    top: 0;
    opacity: 1;
    transform: translateX(-50%);
    z-index: 1;
    transform-origin: center;
}

#wheel div.sec:before{
  content: "";
    position: absolute;
    height: 100%;
    border-left: 1px solid {{$cssVariables['wheel_div_sec_before_border'] ?? '#fff'}};
    width: 1px;
    bottom: 100%;
    left: -34px;
    z-index: 111111111111;
    transform: rotate(-15deg);
}
/* Apply rotation and positioning to each section */
#wheel div.sec:nth-child(1) { transform: rotate(0deg); }
#wheel div.sec:nth-child(2) { transform: rotate(30deg); }
#wheel div.sec:nth-child(3) { transform: rotate(60deg); }
#wheel div.sec:nth-child(4) { transform: rotate(90deg); }
#wheel div.sec:nth-child(5) { transform: rotate(120deg); }
#wheel div.sec:nth-child(6) { transform: rotate(150deg); }
#wheel div.sec:nth-child(7) { transform: rotate(180deg); }
#wheel div.sec:nth-child(8) { transform: rotate(210deg); }
#wheel div.sec:nth-child(9) { transform: rotate(240deg); }
#wheel div.sec:nth-child(10) { transform: rotate(270deg); }
#wheel div.sec:nth-child(11) { transform: rotate(300deg); }
#wheel div.sec:nth-child(12) { transform: rotate(330deg); }

#wheel div.sec span{
  position: absolute;
  z-index: 10000;
    width: 55px;
    height: auto;
    top: -96%;
    left: 50%;
    transform: translate(-50%, 10px);
}

#wheel div.sec.active {
    border-color: {{$cssVariables['wheel_div_sec_active'] ?? '#FFC436'}} transparent;
}

#spin{
  width: 35%;
  height: 35%;
  position:absolute;
  top:50%;
  left:50%;
  transform: translate(-50%, -50%);
  border-radius:50%;
  box-shadow:rgba(0,0,0,0.1) 0px 3px 0px;
  z-index:1000;
  background: {{$cssVariables['spin_bg'] ?? '#393766'}};
  border: 1.5px solid {{$cssVariables['spin_border'] ?? '#fff'}};
}

#spin:before{
  content: "";
  width: 118%;
  height: 118%;
  position: absolute;
  top:50%;
  left:50%;
  transform: translate(-50%, -50%);
  border-radius:50%;
  border: 1.5px solid {{$cssVariables['spin_border'] ?? '#fff'}};
   z-index:1000;
}
#spin:after{
  content: "";
  width: 140%;
  height: 140%;
  position: absolute;
  top:50%;
  left:50%;
  transform: translate(-50%, -50%);
  border-radius:50%;
  border: 1.5px solid {{$cssVariables['spin_border'] ?? '#fff'}};
   z-index:1000;
}

#spin #inner-spin{
  display: flex;
  align-items: center;
  justify-content: center;
  width: 100%;
  height: 100%;
}
.gtm-screen-pending h6, .right_loading_text span {
  color: {{$cssVariables['sign_loader_title_text'] ?? '#fff'}};
}

#spin #inner-spin img{max-width: 50%;}


/* animation */


.zoom-in {
  animation: 2s zoomIn ease forwards; /* Adjust duration as needed */

}

@keyframes zoomIn {
  0% {
    transform: scale(0.5); /* Start with a smaller scale */
    opacity: 0;
  }
  95% {
    transform: scale(1); /* End with normal scale */
    opacity: 1;
  }
}


.opacity_ani {
  animation: 2s opacity_ani ease forwards; /* Adjust duration as needed */
}

@keyframes opacity_ani {
  0% {

    opacity: 0;
  }
  95% {
    opacity: 1;
  }
}



/*responsive */
@media (max-width: 1610px) { 
  .sign_wheel_div{width: 450px;height: 450px;}
  #spin {width: 30%;height: 30%;}
  #wheel div.sec span{width: 50px;}
  #wheel div.sec{
    border-left: 62px solid transparent;
    border-right: 62px solid transparent;
    border-top: 223px solid transparent;
    left: 36%;
  }
  #wheel div.sec:before{left: -31px;}
  .bottom_loading_div .loader_counter h6, .loading{font-size: 48px;line-height: 50px;}
  .bottom_loading_div {margin-top: 0px;margin-bottom: 20px;}
  .sign_loader_title{font-size: 34px;margin-bottom: 15px;}
   .display_sign_title{font-size: 24px;margin-bottom: 24px;line-height: 38px;}
  #inner-spin.sign_srlrct_center img{max-width: 54%;}
  .sign_loader_text_design{min-height: 280px;width: 85%;margin: 0 auto;}
   /*.sign_display_text img {width: 23%;}*/
   .sign_display_text h4{font-size: 32px;line-height: 50px;margin-top: 12px;}
   .sign_display_text p{font-size: 22px;line-height: 28px;}
  .display_element_text img{max-width: 25%;}
  .display_element_text .element_shadow{width: 90px;height: 16px;border-radius: 50%;margin-top: 14px;}
  .display_element_text p, .display_lovelife_text p{font-size: 22px;margin: 28px 0px 0px;}
  .display_lovelife_text .w-70 {width: 80%;}
  .display_horscope_text p {
   font-size: 28px;
    line-height: 48px;}
}

@media (max-width: 1440px) {
   .display_sign_title {
    font-size: 20px;}
    #spin {width: 30%;height: 30%;}
  #wheel div.sec span{width: 43px;}
  #wheel div.sec span{top: -100%;}
  .sign_wheel_div {width: 380px;height: 380px;}
    #wheel div.sec {
    border-left: 51px solid transparent;
    border-right: 51px solid transparent;
    border-top: 190px solid transparent;
    left: 36.5%;
  }
  #wheel div.sec::before {
    left: -26px;
  }
}

@media (max-width: 1390px) { 
  #spin {width: 30%;height: 30%;}
  #wheel div.sec span{width: 43px;}
  #wheel div.sec span{top: -100%;}
  .sign_wheel_div {width: 380px;height: 380px;}
    #wheel div.sec {
    border-left: 51px solid transparent;
    border-right: 51px solid transparent;
    border-top: 190px solid transparent;
    left: 36.5%;
  }
  .sign_loader_text_design {
        min-height: 250px;
        width: 82%;
        margin: 0 auto;
    }
   #wheel div.sec::before {
    left: -25px;
  }

  .bottom_loading_div .loader_counter h6, .loading {
        font-size: 38px;line-height: 50px;
    }
    .sign_loader_title {
        font-size: 26px;
        margin-bottom: 15px;
        line-height: 38px;
    }
    .bottom_loading_div {
        margin-top: -10px;
    }
     .display_sign_title {
        font-size: 20px;
        margin-bottom: 20px;
        line-height: 30px;
    }
     /*.sign_display_text img {
        width: 28%;
    }*/
     .sign_display_text h4 {
        font-size: 28px;line-height: 40px;
    }
     .sign_display_text p {
        font-size: 18px;
    }
    .display_element_text .element_shadow {width: 60px;height: 10px;}
    .sign_loader_text_design{border-radius: 45px;}
    .display_element_text p, .display_lovelife_text p{font-size: 20px;}
    .display_horscope_text p {font-size: 25px;line-height: 40px;}
}

@media (max-width: 1290px) { 
    .sign_wheel_div {
        width: 330px;
        height: 330px;
    }
    #wheel div.sec{
      border-left: 46px solid transparent;
      border-right: 46px solid transparent;
      border-top: 163px solid transparent;
      left: 34.5;}
    
}

@media (max-width: 1040px){
  .w-450{width: 100%;}
  .sign_loader_title{line-height: 44px;}
   .sign_wheel_div {width: 380px;height: 380px;}
    #wheel div.sec {
    border-left: 51px solid transparent;
    border-right: 51px solid transparent;
    border-top: 190px solid transparent;
    left: 36%;
  }
  #wheel div.sec span{top: -100%;}
   #wheel div.sec::before {
    left: -25px;
  }
  .sign_loader_text_design{width: 100%;border-radius: 50px;min-height: 270px;}
   .sign_display_text img {
    width: 44%;
  }
    .sign_display_text h4 {
    font-size: 28px;
    line-height: 40px;
  }
   .sign_display_text p {
    font-size: 18px;
  }
  .display_element_text img {
    max-width: 35%;
  }
   .display_element_text p, .display_lovelife_text p {
    font-size: 22px;
    margin: 14px 0px 0px;line-height: 30.8px;
  }
  .display_lovelife_text .w-70 {
    width: 100%;
  }
  .display_element_text p, .display_lovelife_text p {
      font-size: 21px;
  }
  .display_horscope_text p {
    font-size: 24px;
    line-height: 40px;
  }
}


@media (max-width: 768px){
   .sign_wheel_div {
    width: 250px;
    height: 250px;
  }
  #wheel div.sec {
    border-left: 34px solid transparent;
    border-right: 34px solid transparent;
    border-top: 125px solid transparent;
    left: 36.5%;
  }
   #wheel div.sec span {
    width: 30px;
  }
  #wheel div.sec::before {
    left: -17px;
    bottom: 106%;
  }
  #wheel div.sec span {
    top: -104%;
  }
  .bottom_loading_div .loader_counter h6, .loading {
    font-size: 28px;
    line-height: 40px;
  }
  .bottom_loading_div{flex-direction: column;}
  .loading{letter-spacing: -4px;}
  .bottom_loading_div .loader_counter h6, .loading {
    font-size: 28px;
    line-height: 27px;
  }
   .bottom_loading_div {
    margin-top: 10px;
  }
   .sign_loader_title {
    font-size: 22px;
    margin-bottom: 15px;
    line-height: 34px;
  }
   .display_sign_title {
    font-size: 14px;
    margin-bottom: 10px;
    line-height: 22px;
  }
  .sign_display_text {display: flex;
    align-content: center;
    justify-content: center;}
   .sign_display_text h4{font-size: 18px;line-height: 24px;}
  .sign_loader_text_design{
    border-radius: 40px;
    min-height: 90px;
    margin-top: 10px;
  }
  .sign_loader_text_design.sign_display_text {
    min-height: 80px;
    padding: 8px 16px;
  }
   .sign_display_text img {
    width: 22%;margin-right: 12px;
    flex-shrink: 0;
  }
  .display_element_text img {
    max-width: 23%;
  }
  .display_element_text .element_shadow {
    width: 75px;
    height: 10px;
    margin-top: 12px;
  }
  .display_element_text p, .display_lovelife_text p {
    font-size: 19px;
  }
  .display_horscope_text p {
    font-size: 22px;
    line-height: 36px;
  }
  .w-450 {
    width: 100%;
    margin: 0 auto;
  }
  .loading {margin-top: 5px;}
  .sign_loader_text_design.sign_display_text{margin-top: 5px;}
  .left-section{transform: none;}
}
</style>