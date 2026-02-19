    function launchConfetti() {
        confetti({
            particleCount: 3, // Reduced number of confetti
            spread: 100, // Wider spread for full-width effect
            startVelocity: 15, // Slow falling motion
            gravity: 0.7, // Faster natural falling speed
            ticks: 1080, // Confetti lasts longer before disappearing
            shapes: ["square"], // Only square confetti
            colors: ["#FFDF00", "#FFC300", "#FFD700", "#FFAA00", "#FFB90F", "#FFDD44", "#FFD200", "#FFCC33"], // Bright golden colors
            scalar: window.innerWidth < 912 ? 0.7 : 1.2, // Smaller confetti on mobile
            origin: { 
                x: Math.random(), // Random X position across full width
                y: 0 // Always start from the top
            },
        });

        // Continuously generate confetti for full-screen effect
        setTimeout(launchConfetti, 300); // Adjust timing for density
    }

    // Start confetti rain
    launchConfetti();
