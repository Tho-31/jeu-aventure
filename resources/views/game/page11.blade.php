<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>VICTOIRE - Space Invaders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #0A0E2A;
            color: #F8F8F2;
            font-family: 'Courier New', monospace;
            overflow: hidden;
        }

        .victory-header {
            text-align: center;
            padding: 20px;
            background: linear-gradient(135deg, #0A0E2A, #15204B);
            border-bottom: 3px solid #FFB703;
        }

        .victory-header h1 {
            font-size: 2.5em;
            background: linear-gradient(135deg, #FFB703, #fff, #FFB703);
            background-size: 200% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: shimmer 2s linear infinite;
        }

        @keyframes shimmer {
            0% { background-position: -200% center; }
            100% { background-position: 200% center; }
        }

        .victory-header p {
            color: #9BFF56;
            font-size: 1.2em;
            margin-top: 10px;
        }

        #gameContainer {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        #gameCanvas {
            border: 3px solid #FFB703;
            border-radius: 10px;
            box-shadow: 0 0 30px rgba(255, 183, 3, 0.3);
        }

        .game-info {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            text-align: center;
            color: #FFB703;
        }

        .game-info p {
            margin: 5px 0;
        }

        .btn-restart {
            margin-top: 15px;
            padding: 10px 30px;
            background: linear-gradient(135deg, #FFB703, #b8860b);
            border: none;
            border-radius: 50px;
            color: #0A0E2A;
            font-weight: bold;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn-restart:hover {
            transform: scale(1.1);
            box-shadow: 0 0 20px rgba(255, 183, 3, 0.5);
        }

        #startScreen, #gameOverScreen {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(10, 14, 42, 0.95);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 100;
        }

        #gameOverScreen {
            display: none;
        }

        .screen-title {
            font-size: 3em;
            color: #FFB703;
            text-shadow: 0 0 20px #FFB703;
            margin-bottom: 20px;
            animation: pulse 1s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        .screen-subtitle {
            font-size: 1.5em;
            color: #9BFF56;
            margin-bottom: 30px;
        }

        .start-btn {
            padding: 15px 50px;
            font-size: 1.5em;
            background: linear-gradient(135deg, #9BFF56, #2ed573);
            border: none;
            border-radius: 50px;
            color: #0A0E2A;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .start-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 0 30px rgba(155, 255, 86, 0.5);
        }

        .controls-info {
            margin-top: 30px;
            color: #00E5FF;
            text-align: center;
        }

        .controls-info p {
            margin: 5px 0;
        }

        .final-score {
            font-size: 2em;
            color: #F72585;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="victory-header">
        <h1>VICTOIRE {{ $playerName }} !</h1>
        <p>Tu as conquis la pyramide ! Maintenant, défends la galaxie !</p>
    </div>

    <div id="gameContainer">
        <canvas id="gameCanvas"></canvas>
    </div>

    <div class="game-info">
        <p>Flèches: Gauche/Droite | Espace: Tirer | P: Pause</p>
        <a href="{{ route('game.home') }}" class="btn-restart">Nouvelle Aventure</a>
    </div>

    <!-- Start Screen -->
    <div id="startScreen">
        <div class="screen-title">SPACE INVADERS</div>
        <div class="screen-subtitle">Récompense de Victoire !</div>
        <button class="start-btn" onclick="startGame()">JOUER</button>
        <div class="controls-info">
            <p><strong>Contrôles:</strong></p>
            <p>← → : Déplacer le vaisseau</p>
            <p>ESPACE : Tirer</p>
            <p>P : Pause</p>
        </div>
    </div>

    <!-- Game Over Screen -->
    <div id="gameOverScreen">
        <div class="screen-title">GAME OVER</div>
        <div class="final-score" id="finalScore">Score: 0</div>
        <button class="start-btn" onclick="restartGame()">REJOUER</button>
        <a href="{{ route('game.home') }}" class="btn-restart" style="margin-top: 20px; display: inline-block;">Nouvelle Aventure</a>
    </div>

    <script>
        // ==================== CONFIGURATION ====================
        const CONFIG = {
            PLAYER_SPEED: 8,
            LASER_SPEED: 12,
            ALIEN_SPEED: 2,
            ALIEN_DROP: 30,
            MAX_LIVES: 3,
            STAR_COUNT: 80,
            COLORS: {
                BG: '#0A0E2A',
                GRID: '#15204B',
                TEXT: '#F8F8F2',
                ACCENT: '#FFB703',
                PLAYER: '#00E5FF',
                LASER: '#F72585',
                ALIEN: '#9BFF56',
                ALIEN2: '#FF6B6B',
                ALIEN3: '#4ECDC4'
            }
        };

        // ==================== GAME STATE ====================
        let canvas, ctx;
        let gameRunning = false;
        let gamePaused = false;
        let score = 0;
        let lives = CONFIG.MAX_LIVES;
        let level = 1;
        let player, lasers, aliens, stars;
        let keys = {};
        let alienDirection = 1;
        let lastShot = 0;
        let shootCooldown = 250;

        // ==================== INITIALIZATION ====================
        function init() {
            canvas = document.getElementById('gameCanvas');

            // Responsive canvas size
            const maxWidth = window.innerWidth - 40;
            const maxHeight = window.innerHeight - 200;
            canvas.width = Math.min(900, maxWidth);
            canvas.height = Math.min(600, maxHeight);

            ctx = canvas.getContext('2d');

            // Event listeners
            document.addEventListener('keydown', (e) => {
                keys[e.code] = true;
                if (e.code === 'Space') e.preventDefault();
                if (e.code === 'KeyP' && gameRunning) togglePause();
            });
            document.addEventListener('keyup', (e) => keys[e.code] = false);

            createStars();
        }

        function startGame() {
            document.getElementById('startScreen').style.display = 'none';
            document.getElementById('gameOverScreen').style.display = 'none';
            resetGame();
            gameRunning = true;
            gameLoop();
        }

        function restartGame() {
            document.getElementById('gameOverScreen').style.display = 'none';
            resetGame();
            gameRunning = true;
            gameLoop();
        }

        function resetGame() {
            score = 0;
            lives = CONFIG.MAX_LIVES;
            level = 1;
            lasers = [];
            aliens = [];
            alienDirection = 1;

            player = {
                x: canvas.width / 2,
                y: canvas.height - 50,
                width: 40,
                height: 30
            };

            spawnWave();
        }

        function togglePause() {
            gamePaused = !gamePaused;
            if (!gamePaused) gameLoop();
        }

        // ==================== STARS ====================
        function createStars() {
            stars = [];
            for (let i = 0; i < CONFIG.STAR_COUNT; i++) {
                stars.push({
                    x: Math.random() * canvas.width,
                    y: Math.random() * canvas.height,
                    size: Math.random() * 2 + 1,
                    brightness: Math.random()
                });
            }
        }

        function drawStars() {
            stars.forEach(star => {
                star.brightness += (Math.random() - 0.5) * 0.1;
                star.brightness = Math.max(0.3, Math.min(1, star.brightness));
                ctx.fillStyle = `rgba(248, 248, 242, ${star.brightness})`;
                ctx.beginPath();
                ctx.arc(star.x, star.y, star.size, 0, Math.PI * 2);
                ctx.fill();
            });
        }

        // ==================== PLAYER ====================
        function drawPlayer() {
            ctx.save();
            ctx.translate(player.x, player.y);

            // Glow effect
            ctx.shadowColor = CONFIG.COLORS.PLAYER;
            ctx.shadowBlur = 15;

            // Ship body
            ctx.fillStyle = CONFIG.COLORS.PLAYER;
            ctx.beginPath();
            ctx.moveTo(0, -20);
            ctx.lineTo(-20, 15);
            ctx.lineTo(-10, 10);
            ctx.lineTo(0, 15);
            ctx.lineTo(10, 10);
            ctx.lineTo(20, 15);
            ctx.closePath();
            ctx.fill();

            // Cockpit
            ctx.fillStyle = '#fff';
            ctx.beginPath();
            ctx.arc(0, 0, 5, 0, Math.PI * 2);
            ctx.fill();

            ctx.restore();
        }

        function movePlayer() {
            if (keys['ArrowLeft'] || keys['KeyA']) {
                player.x = Math.max(30, player.x - CONFIG.PLAYER_SPEED);
            }
            if (keys['ArrowRight'] || keys['KeyD']) {
                player.x = Math.min(canvas.width - 30, player.x + CONFIG.PLAYER_SPEED);
            }
            if (keys['Space']) {
                shoot();
            }
        }

        // ==================== LASERS ====================
        function shoot() {
            const now = Date.now();
            if (now - lastShot < shootCooldown) return;
            lastShot = now;

            lasers.push({
                x: player.x,
                y: player.y - 25,
                width: 4,
                height: 15
            });
        }

        function drawLasers() {
            ctx.shadowColor = CONFIG.COLORS.LASER;
            ctx.shadowBlur = 10;

            lasers.forEach(laser => {
                // Main laser
                ctx.fillStyle = CONFIG.COLORS.LASER;
                ctx.fillRect(laser.x - laser.width/2, laser.y, laser.width, laser.height);

                // Glow trail
                const gradient = ctx.createLinearGradient(laser.x, laser.y, laser.x, laser.y + laser.height + 10);
                gradient.addColorStop(0, CONFIG.COLORS.LASER);
                gradient.addColorStop(1, 'transparent');
                ctx.fillStyle = gradient;
                ctx.fillRect(laser.x - laser.width/2, laser.y + laser.height, laser.width, 10);
            });

            ctx.shadowBlur = 0;
        }

        function moveLasers() {
            lasers = lasers.filter(laser => {
                laser.y -= CONFIG.LASER_SPEED;
                return laser.y > -20;
            });
        }

        // ==================== ALIENS ====================
        function spawnWave() {
            aliens = [];
            const rows = Math.min(3 + Math.floor(level / 2), 6);
            const cols = Math.min(7 + Math.floor(level / 3), 10);
            const spacingX = 60;
            const spacingY = 45;
            const startX = (canvas.width - (cols - 1) * spacingX) / 2;
            const startY = 80;

            const alienColors = [CONFIG.COLORS.ALIEN, CONFIG.COLORS.ALIEN2, CONFIG.COLORS.ALIEN3];

            for (let row = 0; row < rows; row++) {
                for (let col = 0; col < cols; col++) {
                    aliens.push({
                        x: startX + col * spacingX,
                        y: startY + row * spacingY,
                        radius: 18,
                        color: alienColors[row % alienColors.length],
                        type: row % 3
                    });
                }
            }
        }

        function drawAliens() {
            aliens.forEach(alien => {
                ctx.save();
                ctx.translate(alien.x, alien.y);

                ctx.shadowColor = alien.color;
                ctx.shadowBlur = 10;
                ctx.fillStyle = alien.color;

                if (alien.type === 0) {
                    // Classic invader shape
                    ctx.beginPath();
                    ctx.arc(0, 0, alien.radius, 0, Math.PI * 2);
                    ctx.fill();

                    // Eyes
                    ctx.fillStyle = '#0A0E2A';
                    ctx.beginPath();
                    ctx.arc(-6, -3, 4, 0, Math.PI * 2);
                    ctx.arc(6, -3, 4, 0, Math.PI * 2);
                    ctx.fill();
                } else if (alien.type === 1) {
                    // Square invader
                    ctx.fillRect(-alien.radius, -alien.radius, alien.radius * 2, alien.radius * 2);
                    ctx.fillStyle = '#0A0E2A';
                    ctx.fillRect(-8, -8, 6, 6);
                    ctx.fillRect(2, -8, 6, 6);
                } else {
                    // Triangle invader
                    ctx.beginPath();
                    ctx.moveTo(0, -alien.radius);
                    ctx.lineTo(-alien.radius, alien.radius);
                    ctx.lineTo(alien.radius, alien.radius);
                    ctx.closePath();
                    ctx.fill();
                }

                ctx.restore();
            });
        }

        function moveAliens() {
            let hitEdge = false;
            const speed = CONFIG.ALIEN_SPEED + (level * 0.3);

            aliens.forEach(alien => {
                alien.x += speed * alienDirection;
                if (alien.x > canvas.width - 40 || alien.x < 40) {
                    hitEdge = true;
                }
            });

            if (hitEdge) {
                alienDirection *= -1;
                aliens.forEach(alien => {
                    alien.y += CONFIG.ALIEN_DROP;
                });
            }
        }

        // ==================== COLLISIONS ====================
        function checkCollisions() {
            // Laser vs Alien
            lasers.forEach((laser, laserIndex) => {
                aliens.forEach((alien, alienIndex) => {
                    const dx = laser.x - alien.x;
                    const dy = laser.y - alien.y;
                    const distance = Math.sqrt(dx * dx + dy * dy);

                    if (distance < alien.radius + 5) {
                        lasers.splice(laserIndex, 1);
                        aliens.splice(alienIndex, 1);
                        score += 10 * level;

                        // Explosion effect (visual feedback)
                        createExplosion(alien.x, alien.y, alien.color);
                    }
                });
            });

            // Alien reaches bottom
            aliens.forEach(alien => {
                if (alien.y > canvas.height - 80) {
                    lives--;
                    if (lives <= 0) {
                        gameOver();
                    } else {
                        spawnWave();
                    }
                }
            });

            // Check if wave cleared
            if (aliens.length === 0 && gameRunning) {
                level++;
                spawnWave();
            }
        }

        // ==================== EFFECTS ====================
        let explosions = [];

        function createExplosion(x, y, color) {
            for (let i = 0; i < 8; i++) {
                explosions.push({
                    x: x,
                    y: y,
                    vx: (Math.random() - 0.5) * 8,
                    vy: (Math.random() - 0.5) * 8,
                    radius: Math.random() * 5 + 3,
                    color: color,
                    life: 30
                });
            }
        }

        function updateExplosions() {
            explosions = explosions.filter(p => {
                p.x += p.vx;
                p.y += p.vy;
                p.life--;
                p.radius *= 0.95;
                return p.life > 0;
            });
        }

        function drawExplosions() {
            explosions.forEach(p => {
                ctx.globalAlpha = p.life / 30;
                ctx.fillStyle = p.color;
                ctx.beginPath();
                ctx.arc(p.x, p.y, p.radius, 0, Math.PI * 2);
                ctx.fill();
            });
            ctx.globalAlpha = 1;
        }

        // ==================== HUD ====================
        function drawHUD() {
            ctx.fillStyle = CONFIG.COLORS.TEXT;
            ctx.font = 'bold 20px Courier New';
            ctx.textAlign = 'left';
            ctx.fillText(`Score: ${score}`, 20, 30);
            ctx.fillText(`Niveau: ${level}`, 20, 55);

            ctx.textAlign = 'right';
            ctx.fillStyle = CONFIG.COLORS.LASER;
            let heartsText = '❤️'.repeat(lives);
            ctx.fillText(`Vies: ${heartsText}`, canvas.width - 20, 30);

            if (gamePaused) {
                ctx.fillStyle = 'rgba(10, 14, 42, 0.7)';
                ctx.fillRect(0, 0, canvas.width, canvas.height);
                ctx.fillStyle = CONFIG.COLORS.ACCENT;
                ctx.font = 'bold 40px Courier New';
                ctx.textAlign = 'center';
                ctx.fillText('PAUSE', canvas.width / 2, canvas.height / 2);
                ctx.font = '20px Courier New';
                ctx.fillText('Appuie sur P pour continuer', canvas.width / 2, canvas.height / 2 + 40);
            }
        }

        // ==================== GAME OVER ====================
        function gameOver() {
            gameRunning = false;
            document.getElementById('finalScore').textContent = `Score: ${score}`;
            document.getElementById('gameOverScreen').style.display = 'flex';
        }

        // ==================== GAME LOOP ====================
        function gameLoop() {
            if (!gameRunning) return;
            if (gamePaused) return;

            // Clear canvas
            ctx.fillStyle = CONFIG.COLORS.BG;
            ctx.fillRect(0, 0, canvas.width, canvas.height);

            // Draw grid lines
            ctx.strokeStyle = CONFIG.COLORS.GRID;
            ctx.lineWidth = 1;
            for (let y = 50; y < canvas.height; y += 80) {
                ctx.beginPath();
                ctx.moveTo(0, y);
                ctx.lineTo(canvas.width, y);
                ctx.stroke();
            }

            // Update and draw
            drawStars();
            movePlayer();
            moveLasers();
            moveAliens();
            checkCollisions();
            updateExplosions();

            drawLasers();
            drawAliens();
            drawPlayer();
            drawExplosions();
            drawHUD();

            requestAnimationFrame(gameLoop);
        }

        // Initialize on load
        window.onload = init;
        window.onresize = () => {
            if (canvas) {
                const maxWidth = window.innerWidth - 40;
                const maxHeight = window.innerHeight - 200;
                canvas.width = Math.min(900, maxWidth);
                canvas.height = Math.min(600, maxHeight);
                createStars();
            }
        };
    </script>
</body>
</html>
