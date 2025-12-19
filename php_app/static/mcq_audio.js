/* static/audio.js */
document.addEventListener('DOMContentLoaded', () => {
    // --- AUDIO CONFIG ---
    const sounds = {
        click: new Audio('/assets/click.wav'),
        correct: new Audio('/assets/correct.wav'), // Make sure you have this file
        wrong: new Audio('/assets/wrong.wav'),     // Make sure you have this file
        next: new Audio('/assets/click.wav')        // Make sure you have this file
    };

    // Preload and Volume Settings
    Object.values(sounds).forEach(s => {
        s.preload = 'auto';
        s.volume = 0.5; // Default volume 50%
    });

    let isMuted = localStorage.getItem('game_muted') === 'true';

    // --- SOUND ENGINE ---
    function playSound(type) {
        if (isMuted || !sounds[type]) return;
        
        // Clone node allows overlapping sounds (rapid clicks)
        const soundClone = sounds[type].cloneNode();
        soundClone.volume = sounds[type].volume;
        soundClone.play().catch(e => console.warn("Audio blocked:", e));
    }

    // --- EVENT LISTENERS (The "Hook" into your existing Game) ---
    
    // 1. Listen for Option Clicks (Global Delegation)
    document.getElementById('options-container').addEventListener('click', (e) => {
        // Find the closest button if user clicked the span or text inside
        const btn = e.target.closest('.option-btn');
        
        if (btn && !btn.classList.contains('disabled')) {
            // Wait a tiny bit for the 'correct'/'wrong' class to be added by mcq_engine.js
            setTimeout(() => {
                if (btn.classList.contains('correct')) {
                    playSound('correct');
                } else if (btn.classList.contains('wrong')) {
                    playSound('wrong');
                } else {
                    playSound('click'); // Fallback
                }
            }, 10); // 10ms delay is imperceptible but allows class update
        }
    });

    // 2. Listen for Next Button
    const nextBtn = document.getElementById('btn-next');
    if (nextBtn) {
        nextBtn.addEventListener('click', () => {
            playSound('next');
        });
    }

    // --- MUTE BUTTON UI ---
    const muteBtn = document.createElement('div');
    muteBtn.id = 'audio-toggle';
    muteBtn.innerHTML = isMuted ? '🔇' : '🔊';
    document.body.appendChild(muteBtn);

    // Mute Button Logic
    muteBtn.addEventListener('click', () => {
        isMuted = !isMuted;
        localStorage.setItem('game_muted', isMuted);
        muteBtn.innerHTML = isMuted ? '🔇' : '🔊';
        muteBtn.classList.toggle('muted', isMuted);
        
        if (!isMuted) playSound('click'); // Feedback sound
    });
});