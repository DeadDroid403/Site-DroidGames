document.addEventListener('DOMContentLoaded', () => {
    // --- 1. CONFIGURATION ---
    const SOUND_ASSETS = {
        'click': '/assets/click.wav',
        'checkmate': '/assets/checkmate.mp3',
        'capture': '/assets/capture.mp3',
        'castle': '/assets/castle.mp3',
        'check': '/assets/check.mp3',
        'draw': '/assets/draw.mp3',
        'move_piece': '/assets/move_piece.mp3'
    };

    // --- 2. ZERO LATENCY ENGINE ---
    const AudioContext = window.AudioContext || window.webkitAudioContext;
    const audioCtx = new AudioContext();
    const soundBuffers = {};
    let isMuted = localStorage.getItem('game_muted') === 'true';

    // --- 3. AUTO-TRIM FUNCTION (Removes silence from start) ---
    function removeSilence(buffer) {
        const channelData = buffer.getChannelData(0); // Check first channel
        const threshold = 0.01; // Sensitivity (0.01 is standard for "quiet")
        
        let startSample = 0;
        // Find the first sample that is loud enough
        for (let i = 0; i < channelData.length; i++) {
            if (Math.abs(channelData[i]) > threshold) {
                startSample = i;
                break;
            }
        }

        // If silence found, create a new shorter buffer
        if (startSample > 0) {
            const newLength = buffer.length - startSample;
            const newBuffer = audioCtx.createBuffer(
                buffer.numberOfChannels,
                newLength,
                buffer.sampleRate
            );

            // Copy data for all channels
            for (let ch = 0; ch < buffer.numberOfChannels; ch++) {
                const oldData = buffer.getChannelData(ch);
                const newData = newBuffer.getChannelData(ch);
                // Copy from startSample to end
                for (let i = 0; i < newLength; i++) {
                    newData[i] = oldData[i + startSample];
                }
            }
            return newBuffer;
        }
        return buffer; // No silence found
    }

    // --- 4. PRELOADER ---
    async function preloadSounds() {
        console.log("Chess Audio: Initializing...");
        const promises = Object.entries(SOUND_ASSETS).map(async ([key, url]) => {
            try {
                const response = await fetch(url);
                const arrayBuffer = await response.arrayBuffer();
                const rawBuffer = await audioCtx.decodeAudioData(arrayBuffer);
                
                // Trim silence and store
                soundBuffers[key] = removeSilence(rawBuffer);
                
            } catch (e) {
                console.warn(`Chess Audio: Failed to load ${key}`, e);
            }
        });
        await Promise.all(promises);
        console.log("Chess Audio: Ready (Silence Trimmed).");
    }

    // --- 5. PLAYBACK EXPORT ---
    window.playChessSound = function(key) {
        if (isMuted || !soundBuffers[key]) return;

        // Browser Autoplay Policy Fix
        if (audioCtx.state === 'suspended') {
            audioCtx.resume();
        }

        // Overlap Logic: Create a new source for every play
        const source = audioCtx.createBufferSource();
        source.buffer = soundBuffers[key];
        source.connect(audioCtx.destination);
        source.start(0);
    };

    // --- 6. MUTE BUTTON UI ---
    if (!document.getElementById('audio-toggle')) {
        const muteBtn = document.createElement('div');
        muteBtn.id = 'audio-toggle';
        muteBtn.innerHTML = isMuted ? '🔇' : '🔊';
        if (isMuted) muteBtn.classList.add('muted');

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

            if (!isMuted) window.playChessSound('click');
        });
    }

    preloadSounds();
});