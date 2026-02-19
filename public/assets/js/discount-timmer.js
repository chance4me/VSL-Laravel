(function () {
  const second = 1000,
        minute = second * 60,
        hour = minute * 60,
        day = hour * 24;

  // Set the fixed initial time to 10 minutes
  const initialTime = 10; // 10 minutes
  const initialCountDown = new Date().getTime() + initialTime * minute;

  const x = setInterval(function() {    
    const now = new Date().getTime(),
          distance = initialCountDown - now;

    // document.getElementById("days").innerText = Math.floor(distance / (day)),
    // document.getElementById("hours").innerText = Math.floor((distance % (day)) / (hour)),
    document.getElementById("minutes").innerText = Math.floor((distance % (hour)) / (minute)),
    document.getElementById("seconds").innerText = Math.floor((distance % (minute)) / second);

    //do something later when date is reached
    if (distance < 0) {
        document.getElementById("minutes").innerText = '0',
        document.getElementById("seconds").innerText = '0';
      clearInterval(x);
    }
    //seconds
  }, 0)
}());