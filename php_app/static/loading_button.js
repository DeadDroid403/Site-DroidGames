document.addEventListener('DOMContentLoaded', () => {
    // 1. Preload the audio to ensure zero latency
    const loadSound = new Audio('assets/loading.wav');
    loadSound.preload = 'auto';
    loadSound.volume = 0.9; // Adjust volume as needed

    // Interactive Launch Script
    document.querySelectorAll('.btn-launch').forEach(btn => {
        btn.addEventListener('click', function() {
            const targetUrl = this.getAttribute('data-url');

            // Prevent double-clicking
            if (this.classList.contains('loading')) return;

            // --- PLAY SOUND (Synchronized Start) ---
            // Reset time in case it was played previously
            loadSound.currentTime = 0;
            loadSound.play().catch(e => console.warn("Audio blocked:", e));

            // 1. START LOADING (0ms)
            // Add class to trigger CSS width transition
            this.classList.add('loading');
            let originalText = this.innerText;
            this.innerText = "INITIALIZING..."; 

            // 2. FINISH LOADING & GLITCH EFFECT (2100ms)
            // We delay this slightly longer than before so the "Initialized" state 
            // holds while the sound is in its middle phase.
            setTimeout(() => {
                this.innerText = "RUNNING_";
                // High-intensity glow matched to the sound's likely climax
                this.style.boxShadow = "0 0 30px var(--droid-green)"; 
            }, 2100);

            // 3. REDIRECT (2630ms)
            // Exact match to the 2.63s duration of loading.wav
            setTimeout(() => {
                if (targetUrl) {
                    window.location.href = targetUrl;
                } else {
                    alert("Error: Game module link missing.");
                    // Reset State
                    this.classList.remove('loading');
                    this.innerText = originalText;
                    this.style.boxShadow = "none";
                }
            }, 2630);
        });
    });
});