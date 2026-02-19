<style>
    .sticky_btn_audio {
        background-color: #87ceeb;
        position: fixed;
        bottom: 20px;
        right: 10px;
        width: auto;
        padding: 0px 30px;
    }

    .sticky_btn_audio:before {

        background: url(/astro_assets/common/images/santa-claus.png) no-repeat;
        background-size: contain;
        position: absolute;
        content: "";
        width: 95px;
        height: 120%;
        top: -64px;
        left: 50%;
        transform: translateX(-50%);
        z-index: -14;
    }
    .sticky_btn_audio:hover{
        background-color: #87ceeb;
        border-color: transparent;
    }

    .tree_icon {
        width: 40px;
        bottom: 0;

    }

    .left_tree {
        position: absolute;
        left: 10px;
    }

    .right_tree {
        position: absolute;
        right: 10px;
    }
    .play_btn{
        z-index: 1;
    }
    @media screen and (max-width: 768px) {
        .sticky_btn_audio {
            right: auto;
            left: 10px;
        }
    }
</style>

<audio id="bg-audio" autoplay loop muted>
    <source src="/astro_assets/common/audios/Jingle-Bells.mp3" type="audio/mp3">
</audio>
<div class="play_sticky_btn">
    <a href="javascript:void(0);" class="continue_btn play_btn sticky_btn_audio font-18 text-decoration-none text-center d-inline-block text-white step_3_next">
        <img src="/astro_assets/common/images/play.png" class="img-fluid w-75 play_audio_btn" alt="christmas-tree.png">
        <img src="/astro_assets/common/images/pause.png" class="img-fluid w-75 pause_btn d-none" alt="christmas-tree.png">
    </a>
</div>

<script>
    $(document).ready(function() {
        $('.sticky_btn_audio').click(function() {

            var audio = $('#bg-audio')[0];

            if (audio.muted) {
                audio.muted = false;
            }

            if (audio.paused) {
                audio.play();
                $(".play_audio_btn").addClass('d-none');
                $(".pause_btn").removeClass('d-none');
            } else {
                audio.pause();
                $(".play_audio_btn").removeClass('d-none');
                $(".pause_btn").addClass('d-none');
            }
        });
    });
</script>