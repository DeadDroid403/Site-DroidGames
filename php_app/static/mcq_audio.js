/* static/mcq_audio.js */

document.addEventListener('DOMContentLoaded', () => {
    // --- 1. SYSTEM CONFIGURATION ---
    const SOUND_ASSETS = {
        'click':   '/assets/click.wav',
        'correct': '/assets/correct.wav',
        'wrong':   '/assets/wrong.wav',
        'next':    '/assets/click.wav',  // Re-using click for next
        'hover':   '/assets/click.wav'   // Optional: softer click for hovers
    };

    // Global State
    const AudioContext = window.AudioContext || window.webkitAudioContext;
    const audioCtx = new AudioContext();
    const soundBuffers = {}; 
    let isMuted = localStorage.getItem('game_muted') === 'true';

    // --- 2. THE LOADER (Decodes into RAM) ---
    async function preloadSounds() {
        console.log("Audio System: Initializing Buffer...");
        
        const promises = Object.entries(SOUND_ASSETS).map(async ([key, url]) => {
            try {
                const response = await fetch(url);
                const arrayBuffer = await response.arrayBuffer();
                const decodedAudio = await audioCtx.decodeAudioData(arrayBuffer);
                soundBuffers[key] = decodedAudio;
            } catch (e) {
                console.warn(`Failed to load sound: ${key}`, e);
            }
        });

        await Promise.all(promises);
        console.log("Audio System: All Sounds Loaded into RAM");
    }

    // --- 3. PLAYBACK ENGINE (Zero Latency) ---
    window.playSystemSound = function(key) {
        if (isMuted || !soundBuffers[key]) return;

        // Browser Autoplay Policy Fix: Resume context on first interaction
        if (audioCtx.state === 'suspended') {
            audioCtx.resume();
        }

        const source = audioCtx.createBufferSource();
        source.buffer = soundBuffers[key];
        source.connect(audioCtx.destination);
        source.start(0); // Instant start
    };

    // --- 4. GLOBAL UI TRIGGERS ---
    // Attach to standard interactive elements automatically
    document.body.addEventListener('mousedown', (e) => {
        // A. Generic Buttons & Inputs
        if (e.target.closest('button') || 
            e.target.closest('a') || 
            e.target.closest('input[type="radio"]') ||
            e.target.closest('.tech-card')) {
            window.playSystemSound('click');
        }
    });

    // --- 5. MCQ SPECIFIC LOGIC ---
    // (Ported from your old mcq_audio.js but using the new engine)
    const optionsContainer = document.getElementById('options-container');
    if (optionsContainer) {
        optionsContainer.addEventListener('click', (e) => {
            const btn = e.target.closest('.option-btn');
            if (btn && !btn.classList.contains('disabled')) {
                // Wait 10ms for the game engine to apply classes
                setTimeout(() => {
                    if (btn.classList.contains('correct')) {
                        window.playSystemSound('correct');
                    } else if (btn.classList.contains('wrong')) {
                        window.playSystemSound('wrong');
                    } else {
                        window.playSystemSound('click');
                    }
                }, 10);
            }
        });
    }

    // --- 6. MUTE BUTTON UI ---
    // Only create if it doesn't exist yet
    if (!document.getElementById('audio-toggle')) {
        const muteBtn = document.createElement('div');
        muteBtn.id = 'audio-toggle';
        muteBtn.innerHTML = isMuted ? '🔇' : '🔊';
        if(isMuted) muteBtn.classList.add('muted');
        
        // CSS for the button (Injected here to ensure it works everywhere)
        muteBtn.style.cssText = `
            position: fixed; bottom: 20px; right: 20px; width: 50px; height: 50px;
            background: rgba(10, 20, 10, 0.9); border: 1px solid #39ff14;
            border-radius: 50%; display: flex; justify-content: center; align-items: center;
            font-size: 1.5rem; cursor: pointer; z-index: 1000; transition: all 0.3s ease;
            box-shadow: 0 0 8px rgba(57, 255, 20, 0.2); user-select: none; color: white;
        `;
        
        document.body.appendChild(muteBtn);

        muteBtn.addEventListener('click', () => {
            isMuted = !isMuted;
            localStorage.setItem('game_muted', isMuted);
            muteBtn.innerHTML = isMuted ? '🔇' : '🔊';
            muteBtn.classList.toggle('muted', isMuted);
            muteBtn.style.borderColor = isMuted ? '#666' : '#39ff14';
            
            if (!isMuted) window.playSystemSound('click');
        });
    }

    // Start Loading
    preloadSounds();
});