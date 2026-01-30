<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Jeu d'Aventure - La Pyramide Oubliée</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-1024x1024.png') }}">
    <style>
        :root {
            --bs-body-color: #fff;
            --bs-body-bg: #212529;
            --gold: #ffd700;
            --gold-dark: #b8860b;
            --mystic-purple: #6a0dad;
            --mystic-blue: #1e90ff;
        }

        /* === ANIMATIONS KEYFRAMES === */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        @keyframes glow {
            0%, 100% { box-shadow: 0 0 5px var(--gold), 0 0 10px var(--gold-dark); }
            50% { box-shadow: 0 0 20px var(--gold), 0 0 30px var(--gold-dark); }
        }

        @keyframes shimmer {
            0% { background-position: -200% center; }
            100% { background-position: 200% center; }
        }

        @keyframes borderGlow {
            0%, 100% { border-color: #495057; }
            50% { border-color: var(--gold); }
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        @keyframes rotateIn {
            from {
                opacity: 0;
                transform: rotate(-10deg) scale(0.9);
            }
            to {
                opacity: 1;
                transform: rotate(0) scale(1);
            }
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes speakingPulse {
            0%, 100% { box-shadow: 0 0 10px var(--gold); }
            50% { box-shadow: 0 0 30px var(--gold), 0 0 50px var(--gold-dark); }
        }

        /* === BASE STYLES === */
        body {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            background-attachment: fixed;
            color: #fff;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* === AUDIO CONTROLS === */
        .audio-controls {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
            display: flex;
            gap: 10px;
        }

        .audio-btn {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            border: 2px solid var(--gold);
            background: rgba(26, 26, 46, 0.9);
            color: var(--gold);
            font-size: 1.5em;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .audio-btn:hover {
            background: var(--gold);
            color: #1a1a2e;
            transform: scale(1.1);
        }

        .audio-btn.active {
            background: var(--gold);
            color: #1a1a2e;
        }

        .audio-btn.speaking {
            animation: speakingPulse 0.5s ease-in-out infinite;
        }

        /* === CONTAINER ANIMATION === */
        .container {
            animation: fadeInUp 0.8s ease-out;
        }

        /* === IMAGE STYLES === */
        .full_div {
            width: 100%;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
            transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            animation: rotateIn 1s ease-out;
        }

        .full_div:hover {
            transform: scale(1.02) rotate(1deg);
            box-shadow: 0 15px 50px rgba(255, 215, 0, 0.3);
        }

        /* === TEXT BOX STYLES === */
        .border {
            border: 2px solid #495057 !important;
            border-radius: 15px;
            background: linear-gradient(145deg, rgba(33, 37, 41, 0.9), rgba(26, 26, 46, 0.9));
            backdrop-filter: blur(10px);
            animation: fadeInUp 1s ease-out 0.3s both, borderGlow 3s ease-in-out infinite;
            transition: all 0.3s ease;
        }

        .border:hover {
            border-color: var(--gold) !important;
            box-shadow: 0 0 20px rgba(255, 215, 0, 0.2);
        }

        .border p {
            line-height: 1.8;
            animation: fadeIn 1.5s ease-out 0.5s both;
        }

        .border.speaking {
            border-color: var(--gold) !important;
            animation: speakingPulse 1s ease-in-out infinite;
        }

        /* === FORM STYLES === */
        .form-control:focus,
        .form-control,
        .form-select:focus,
        .form-select {
            background-color: rgba(33, 37, 41, 0.8);
            color: #fff;
            border: 2px solid #495057;
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--gold);
            box-shadow: 0 0 15px rgba(255, 215, 0, 0.3);
            transform: scale(1.02);
        }

        .form-select option {
            background-color: #212529;
            color: #fff;
        }

        /* === RADIO & CHECKBOX STYLES === */
        .form-check {
            padding: 15px 15px 15px 45px;
            margin: 10px 0;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.05);
            transition: all 0.3s ease;
            animation: slideInLeft 0.6s ease-out both;
        }

        .form-check:nth-child(2) {
            animation: slideInRight 0.6s ease-out both;
        }

        .form-check:hover {
            background: rgba(255, 215, 0, 0.1);
            transform: translateX(10px);
            box-shadow: -5px 0 15px rgba(255, 215, 0, 0.2);
        }

        .form-check-input {
            background-color: #212529;
            border: 2px solid var(--gold-dark);
            width: 20px;
            height: 20px;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .form-check-input:checked {
            background-color: var(--gold);
            border-color: var(--gold);
            animation: pulse 0.3s ease;
        }

        .form-check-input:hover {
            transform: scale(1.2);
            box-shadow: 0 0 10px var(--gold);
        }

        .form-check-label {
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .form-check:hover .form-check-label {
            color: var(--gold);
        }

        /* === BUTTON STYLES === */
        .btn {
            position: relative;
            padding: 12px 30px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
            border-radius: 50px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            animation: fadeInUp 1s ease-out 0.6s both;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--gold) 0%, var(--gold-dark) 100%);
            border: none;
            color: #1a1a2e;
        }

        .btn-primary:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 10px 30px rgba(255, 215, 0, 0.5);
            background: linear-gradient(135deg, var(--gold-dark) 0%, var(--gold) 100%);
            color: #1a1a2e;
        }

        .btn-primary:active {
            transform: translateY(-2px) scale(1.02);
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            transition: left 0.5s;
        }

        .btn-primary:hover::before {
            left: 100%;
        }

        .btn-danger {
            background: linear-gradient(135deg, #dc3545 0%, #a71d2a 100%);
            border: none;
        }

        .btn-danger:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 10px 30px rgba(220, 53, 69, 0.5);
            animation: shake 0.5s ease;
        }

        .btn-success {
            background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);
            border: none;
        }

        .btn-success:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 10px 30px rgba(40, 167, 69, 0.5);
        }

        /* === TITLES === */
        h1, h2 {
            background: linear-gradient(135deg, var(--gold), #fff, var(--gold));
            background-size: 200% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: shimmer 3s linear infinite, fadeInUp 0.8s ease-out;
        }

        .text-danger {
            background: linear-gradient(135deg, #ff4757, #ff6b81, #ff4757);
            background-size: 200% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: shimmer 2s linear infinite, shake 0.5s ease 1s;
        }

        .text-success {
            background: linear-gradient(135deg, #2ed573, #7bed9f, #2ed573);
            background-size: 200% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: shimmer 2s linear infinite, pulse 1s ease infinite;
        }

        /* === GAME BOX === */
        .game-box {
            max-width: 500px;
            margin: 100px auto;
            padding: 30px;
            background: linear-gradient(145deg, rgba(26, 26, 26, 0.95), rgba(33, 37, 41, 0.95));
            border-radius: 20px;
            box-shadow: 0 0 30px rgba(255, 215, 0, 0.2);
            border: 2px solid var(--gold-dark);
            animation: fadeInUp 0.8s ease-out, glow 3s ease-in-out infinite;
        }

        /* === CELL BOX (Puzzle) === */
        .cell-box {
            width: 20px;
            height: 20px;
            cursor: pointer;
            background-color: rgba(204, 204, 204, 0.3);
            border: 1px solid rgba(153, 153, 153, 0.5);
            border-radius: 3px;
            transition: all 0.2s ease;
        }

        .cell-box:hover {
            background-color: rgba(255, 215, 0, 0.5);
            transform: scale(1.3);
            box-shadow: 0 0 10px var(--gold);
        }

        .cell-box:checked {
            background-color: var(--gold);
            box-shadow: 0 0 5px var(--gold);
        }

        .cell-box.key-hint {
            background-color: rgba(255, 215, 0, 0.1);
        }

        /* === SCROLLBAR === */
        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: #1a1a2e;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(var(--gold), var(--gold-dark));
            border-radius: 5px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--gold);
        }

        /* === LINK STYLES === */
        a {
            color: var(--gold);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        a:hover {
            color: #fff;
            text-shadow: 0 0 10px var(--gold);
        }

        /* === LOADING ANIMATION FOR PAGE === */
        .page-loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #1a1a2e;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            animation: fadeOut 0.5s ease 0.5s forwards;
        }

        @keyframes fadeOut {
            to {
                opacity: 0;
                visibility: hidden;
            }
        }

        .loader-pyramid {
            width: 0;
            height: 0;
            border-left: 30px solid transparent;
            border-right: 30px solid transparent;
            border-bottom: 50px solid var(--gold);
            animation: float 1s ease-in-out infinite, glow 1s ease-in-out infinite;
        }

        /* Volume slider */
        .volume-control {
            position: fixed;
            top: 80px;
            right: 20px;
            z-index: 1000;
            display: none;
            flex-direction: column;
            align-items: center;
            background: rgba(26, 26, 46, 0.95);
            padding: 15px;
            border-radius: 10px;
            border: 2px solid var(--gold);
        }

        .volume-control.show {
            display: flex;
        }

        .volume-control input[type="range"] {
            width: 100px;
            accent-color: var(--gold);
        }

        .volume-control label {
            color: var(--gold);
            font-size: 0.8em;
            margin-top: 5px;
        }

        @yield('additional-styles')
    </style>
</head>
<body>
    <!-- Audio Controls -->
    <div class="audio-controls">
        <button class="audio-btn" id="musicBtn" onclick="toggleMusic()" title="Musique">
            🎵
        </button>
        <button class="audio-btn" id="voiceBtn" onclick="toggleVoice()" title="Lecture vocale">
            🔊
        </button>
    </div>

    <!-- Volume Control -->
    <div class="volume-control" id="volumeControl">
        <input type="range" id="musicVolume" min="0" max="100" value="30" onchange="setMusicVolume(this.value)">
        <label>Musique: <span id="volumeValue">30</span>%</label>
        <input type="range" id="voiceSpeed" min="0.5" max="1.5" step="0.1" value="0.9" onchange="setVoiceSpeed(this.value)" style="margin-top: 10px;">
        <label>Vitesse voix: <span id="speedValue">0.9</span>x</label>
    </div>

    <!-- Page Loader -->
    <div class="page-loader">
        <div class="loader-pyramid"></div>
    </div>

    @yield('content')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // ==================== AUDIO SYSTEM ====================
        let audioContext;
        let musicPlaying = false;
        let voiceEnabled = true;
        let currentUtterance = null;
        let musicGain;
        let voiceSpeed = 0.9;

        // Initialize Audio Context
        function initAudio() {
            if (!audioContext) {
                audioContext = new (window.AudioContext || window.webkitAudioContext)();
                musicGain = audioContext.createGain();
                musicGain.connect(audioContext.destination);
                musicGain.gain.value = 0.3;
            }
        }

        // ==================== AMBIENT MUSIC ====================
        let musicInterval;
        let oscillators = [];

        function createAmbientMusic() {
            initAudio();

            // Clear previous oscillators
            oscillators.forEach(osc => {
                try { osc.stop(); } catch(e) {}
            });
            oscillators = [];

            // Mystical ambient chord progression
            const chords = [
                [130.81, 164.81, 196.00], // C minor
                [146.83, 174.61, 220.00], // D minor
                [123.47, 155.56, 185.00], // B diminished
                [130.81, 155.56, 196.00], // C suspended
            ];

            let chordIndex = 0;

            function playChord() {
                if (!musicPlaying) return;

                const chord = chords[chordIndex];
                chordIndex = (chordIndex + 1) % chords.length;

                chord.forEach((freq, i) => {
                    const osc = audioContext.createOscillator();
                    const gain = audioContext.createGain();

                    osc.type = i === 0 ? 'sine' : 'triangle';
                    osc.frequency.value = freq;

                    gain.gain.setValueAtTime(0, audioContext.currentTime);
                    gain.gain.linearRampToValueAtTime(0.08, audioContext.currentTime + 0.5);
                    gain.gain.linearRampToValueAtTime(0.05, audioContext.currentTime + 2);
                    gain.gain.linearRampToValueAtTime(0, audioContext.currentTime + 4);

                    osc.connect(gain);
                    gain.connect(musicGain);

                    osc.start(audioContext.currentTime);
                    osc.stop(audioContext.currentTime + 4);

                    oscillators.push(osc);
                });

                // Add atmospheric pad
                const pad = audioContext.createOscillator();
                const padGain = audioContext.createGain();
                pad.type = 'sine';
                pad.frequency.value = chord[0] / 2;
                padGain.gain.setValueAtTime(0, audioContext.currentTime);
                padGain.gain.linearRampToValueAtTime(0.03, audioContext.currentTime + 1);
                padGain.gain.linearRampToValueAtTime(0, audioContext.currentTime + 4);
                pad.connect(padGain);
                padGain.connect(musicGain);
                pad.start(audioContext.currentTime);
                pad.stop(audioContext.currentTime + 4);
                oscillators.push(pad);
            }

            playChord();
            musicInterval = setInterval(playChord, 3500);
        }

        function toggleMusic() {
            const btn = document.getElementById('musicBtn');
            const volumeControl = document.getElementById('volumeControl');

            if (musicPlaying) {
                musicPlaying = false;
                clearInterval(musicInterval);
                oscillators.forEach(osc => {
                    try { osc.stop(); } catch(e) {}
                });
                oscillators = [];
                btn.classList.remove('active');
                btn.textContent = '🔇';
            } else {
                musicPlaying = true;
                createAmbientMusic();
                btn.classList.add('active');
                btn.textContent = '🎵';
            }

            volumeControl.classList.toggle('show');
        }

        function setMusicVolume(value) {
            document.getElementById('volumeValue').textContent = value;
            if (musicGain) {
                musicGain.gain.value = value / 100;
            }
        }

        function setVoiceSpeed(value) {
            document.getElementById('speedValue').textContent = value;
            voiceSpeed = parseFloat(value);
        }

        // ==================== TEXT-TO-SPEECH ====================
        function toggleVoice() {
            const btn = document.getElementById('voiceBtn');
            voiceEnabled = !voiceEnabled;

            if (voiceEnabled) {
                btn.classList.add('active');
                btn.textContent = '🔊';
                // Read the story text
                readStoryText();
            } else {
                btn.classList.remove('active');
                btn.textContent = '🔈';
                stopSpeaking();
            }
        }

        function speak(text, onEnd = null) {
            if (!voiceEnabled || !text) return;

            // Stop any current speech
            stopSpeaking();

            const utterance = new SpeechSynthesisUtterance(text);
            utterance.lang = 'fr-FR';
            utterance.rate = voiceSpeed;
            utterance.pitch = 0.9;
            utterance.volume = 1;

            // Try to get a French voice
            const voices = speechSynthesis.getVoices();
            const frenchVoice = voices.find(voice => voice.lang.startsWith('fr'));
            if (frenchVoice) {
                utterance.voice = frenchVoice;
            }

            // Visual feedback
            const storyBox = document.querySelector('.border');
            const voiceBtn = document.getElementById('voiceBtn');

            utterance.onstart = () => {
                if (storyBox) storyBox.classList.add('speaking');
                if (voiceBtn) voiceBtn.classList.add('speaking');
            };

            utterance.onend = () => {
                if (storyBox) storyBox.classList.remove('speaking');
                if (voiceBtn) voiceBtn.classList.remove('speaking');
                currentUtterance = null;
                if (onEnd) onEnd();
            };

            utterance.onerror = () => {
                if (storyBox) storyBox.classList.remove('speaking');
                if (voiceBtn) voiceBtn.classList.remove('speaking');
                currentUtterance = null;
            };

            currentUtterance = utterance;
            speechSynthesis.speak(utterance);
        }

        function stopSpeaking() {
            speechSynthesis.cancel();
            currentUtterance = null;

            const storyBox = document.querySelector('.border');
            const voiceBtn = document.getElementById('voiceBtn');
            if (storyBox) storyBox.classList.remove('speaking');
            if (voiceBtn) voiceBtn.classList.remove('speaking');
        }

        function readStoryText() {
            // Find the story text in the page
            const storyElement = document.querySelector('.border p, .border .story-text');
            if (storyElement && voiceEnabled) {
                const text = storyElement.textContent.trim();
                if (text) {
                    speak(text);
                }
            }
        }

        // ==================== INITIALIZATION ====================
        // Load voices (needed for some browsers)
        if (speechSynthesis.onvoiceschanged !== undefined) {
            speechSynthesis.onvoiceschanged = () => {};
        }

        // Auto-read story on page load
        window.addEventListener('load', () => {
            // Small delay to ensure everything is loaded
            setTimeout(() => {
                // Set initial button states
                const voiceBtn = document.getElementById('voiceBtn');
                if (voiceBtn && voiceEnabled) {
                    voiceBtn.classList.add('active');
                }

                // Auto-read the story
                if (voiceEnabled) {
                    readStoryText();
                }
            }, 1500);
        });

        // Stop speaking when leaving page
        window.addEventListener('beforeunload', () => {
            stopSpeaking();
        });

        // ==================== EXISTING ANIMATIONS ====================
        // Add staggered animation to form checks
        document.querySelectorAll('.form-check').forEach((el, index) => {
            el.style.animationDelay = `${0.3 + index * 0.15}s`;
        });

        // Add click ripple effect to buttons
        document.querySelectorAll('.btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                let ripple = document.createElement('span');
                ripple.style.cssText = `
                    position: absolute;
                    background: rgba(255,255,255,0.5);
                    border-radius: 50%;
                    transform: scale(0);
                    animation: ripple 0.6s linear;
                    pointer-events: none;
                `;

                let rect = this.getBoundingClientRect();
                let size = Math.max(rect.width, rect.height);
                ripple.style.width = ripple.style.height = size + 'px';
                ripple.style.left = (e.clientX - rect.left - size/2) + 'px';
                ripple.style.top = (e.clientY - rect.top - size/2) + 'px';

                this.appendChild(ripple);
                setTimeout(() => ripple.remove(), 600);
            });
        });

        // Add ripple animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes ripple {
                to {
                    transform: scale(4);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>
