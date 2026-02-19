var loader_step_1 = $(".loader_step_1"),
    step_2_box = $(".step_2_box"),
    step_3_box = $(".step_3_box"),
    step_4_box = $(".step_4_box"),
    step_5_box = $(".step_5_box"),
    loader_steps = $(".loader_steps"),
    progressValue = $(".progressValue"),
    loadingText = $(".loadingText"),
    executedAnimationLoader = false,
    fadeTime =  500;
    timer =  3000;
    progressValuePercent = 10;

function initiateLoader() {
    loader_step_1.show();
    startProgressUpdate();
}

function startProgressUpdate() {
    const intervalId = setInterval(function() {
        updateProgressBarValue();
        
        if (progressValuePercent >= 100) {
            clearInterval(intervalId);
            executedAnimationLoader = true;
        }
    }, timer);
}

function updateProgressBarValue() {
    if (progressValuePercent >= 100) {
        executedAnimationLoader = true;
        return;
    }

    progressValuePercent = progressValuePercent + 30;
    if (progressValuePercent > 100) {
        progressValuePercent = 100;
    }

    progressValue.html(progressValuePercent + '%');
}
