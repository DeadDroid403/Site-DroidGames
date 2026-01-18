document.addEventListener('DOMContentLoaded', () => {
    const game = new Chess();
    const boardEl = document.getElementById('board');
    const statusEl = document.getElementById('status-display');
    const turnEl = document.getElementById('turn-indicator');
    let pendingPromotion = null;
    let victorySaved = false;
    
    // Timer DOM
    const timerPlayerEl = document.getElementById('timer-player');
    const timerOpponentEl = document.getElementById('timer-opponent');

    let selectedSquare = null;
    let stockfish = null;
    let isEngineReady = false;
    let isP2P = (GAME_CONFIG.difficulty === 'p2p');
    let gameStarted = false;

    // --- TIMER STATE ---
    let timeWhite = GAME_CONFIG.initialTime * 60; // Seconds
    let timeBlack = GAME_CONFIG.initialTime * 60;
    let timerInterval = null;


    // --- DIFFICULTY CONFIG ---
    // Generates a random skill between 0 and 20
    const rndSkill = Math.floor(Math.random() * 21); 
    // Depth scales with skill (min 2, max 20)
    const rndDepth = Math.max(2, rndSkill);          
    // Time scales with skill (500ms to 2500ms)
    const rndTime  = 500 + (rndSkill * 100);
    const DIFFICULTY_MAP = {
        // Step: +3 Skill, +3 Depth, +300ms Time (Consistent Gaps)
        'elo_400':  { skill: 0,  depth: 1,  moveTime: 400 },
        'elo_800':  { skill: 3,  depth: 4,  moveTime: 700 },
        'elo_1200': { skill: 6,  depth: 7,  moveTime: 1000 },
        'elo_1600': { skill: 10, depth: 10, moveTime: 1300 },
        'elo_2000': { skill: 13, depth: 14, moveTime: 1600 },
        'elo_2500': { skill: 16, depth: 17, moveTime: 1900 },
        'elo_3000': { skill: 20, depth: 21, moveTime: 2500 },
        'random':   { skill: rndSkill, depth: rndDepth, moveTime: rndTime }
    };

    // --- INIT ---
    updateTimerDisplay(); // Show initial 10:00

    if (isP2P) {
        statusEl.innerText = "MODE: PLAYER VS PLAYER";
        turnEl.innerText = "WHITE TO MOVE";
        isEngineReady = true; 
        renderBoard();
        startGame(); // P2P starts immediately
    } else {
        const settings = DIFFICULTY_MAP[GAME_CONFIG.difficulty] || DIFFICULTY_MAP['random'];
        if (!settings) {
            statusEl.innerText = "CONFIG ERROR";
        } else {
            initStockfish(settings);
        }
        renderBoard();
    }

    // --- TIMER LOGIC ---
    function startGame() {
        if (gameStarted) return;
        gameStarted = true;
        
        if (timerInterval) clearInterval(timerInterval);

        timerInterval = setInterval(() => {
            if (game.game_over()) {
                clearInterval(timerInterval);
                return;
            }

            // Decrement based on active turn
            if (game.turn() === 'w') {
                timeWhite--;
                if (timeWhite <= 0) handleTimeOut('white');
            } else {
                timeBlack--;
                if (timeBlack <= 0) handleTimeOut('black');
            }
            updateTimerDisplay();
        }, 1000);
    }

    function handleTimeOut(color) {
        clearInterval(timerInterval);
        const loser = (color === 'white') ? "WHITE" : "BLACK";
        statusEl.innerText = `${loser} LOST - GAME OVER`;
        statusEl.style.color = "var(--neon-pink)";
        turnEl.innerText = "TIME EXPIRED";
    }

    function updateTimerDisplay() {
        const fmtWhite = formatTime(timeWhite);
        const fmtBlack = formatTime(timeBlack);

        // Map colors to UI based on Player Side
        // If Player is White -> Player UI = White Time
        // If Player is Black -> Player UI = Black Time
        if (GAME_CONFIG.playerSide === 'white') {
            timerPlayerEl.innerText = fmtWhite;
            timerOpponentEl.innerText = fmtBlack;
            highlightActiveTimer(game.turn() === 'w' ? timerPlayerEl : timerOpponentEl);
        } else {
            timerPlayerEl.innerText = fmtBlack;
            timerOpponentEl.innerText = fmtWhite;
            highlightActiveTimer(game.turn() === 'b' ? timerPlayerEl : timerOpponentEl);
        }
    }

    function highlightActiveTimer(activeEl) {
        timerPlayerEl.classList.remove('active-timer');
        timerOpponentEl.classList.remove('active-timer');
        
        if (!game.game_over()) {
            activeEl.classList.add('active-timer');
        }
    }

    function formatTime(seconds) {
        if (seconds < 0) return "00:00";
        const m = Math.floor(seconds / 60);
        const s = seconds % 60;
        return `${m.toString().padStart(2, '0')}:${s.toString().padStart(2, '0')}`;
    }

    // --- ENGINE SETUP ---
    function initStockfish(settings) {
        if (!window.Worker) { alert("No Worker Support"); return; }
        
        try { stockfish = new Worker(GAME_CONFIG.stockfishPath); } 
        catch (e) { statusEl.innerText = "ENGINE ERROR"; return; }

        stockfish.onmessage = function(event) {
            const msg = event.data;
            if (msg === 'uciok') {
                isEngineReady = true;
                statusEl.innerText = "AI ENGINE READY";
                stockfish.postMessage(`setoption name Skill Level value ${settings.skill}`);
                stockfish.postMessage(`setoption name Contempt value 0`);
                updateStatus();
                startGame(); // Start timer now
                if (GAME_CONFIG.playerSide === 'black') makeAiMove(settings);
            }
            if (msg.startsWith('bestmove')) {
                const moveStr = msg.split(' ')[1];
                if (moveStr && moveStr !== '(none)') {
                    const from = moveStr.substring(0, 2);
                    const to = moveStr.substring(2, 4);
                    const promotion = moveStr.length > 4 ? moveStr.substring(4, 5) : 'q';

                    const move = game.move({ from, to, promotion });
                    handleMoveSound(move);
                    renderBoard();
                    updateStatus();
                }
            }
        };
        stockfish.postMessage('uci');
    }

    function makeAiMove(settings) {
        if (game.game_over() || isP2P) return;
        turnEl.innerText = "AI COMPUTING...";
        turnEl.style.color = "var(--neon-pink)";
        stockfish.postMessage(`position fen ${game.fen()}`);
        stockfish.postMessage(`go depth ${settings.depth} movetime ${settings.moveTime}`);
    }

    // --- RENDERING & INTERACTION (Standard) ---
    function renderBoard() {
        boardEl.innerHTML = '';
        const boardState = game.board();
        for (let r = 0; r < 8; r++) {
            for (let c = 0; c < 8; c++) {
                const squareDiv = document.createElement('div');
                const isLight = (r + c) % 2 === 0;
                const file = String.fromCharCode(97 + c);
                const rank = 8 - r;
                const squareId = file + rank;
                
                squareDiv.className = `square ${isLight ? 'light' : 'dark'}`;
                squareDiv.dataset.id = squareId;
                squareDiv.onclick = () => onSquareClick(squareId);

                if (selectedSquare === squareId) squareDiv.classList.add('selected');
                
                const history = game.history({ verbose: true });
                if (history.length > 0) {
                    const lastMove = history[history.length - 1];
                    if (lastMove.from === squareId || lastMove.to === squareId) {
                        squareDiv.classList.add('last-move');
                    }
                }
                
                if (selectedSquare) {
                    const moves = game.moves({ square: selectedSquare, verbose: true });
                    if (moves.find(m => m.to === squareId)) squareDiv.classList.add('valid-move');
                }

                const piece = boardState[r][c];
                if (piece) {
                    const typeCode = piece.type;
                    const colorCode = (piece.color === 'w') ? 'l' : 'd';
                    const filename = `Chess_${typeCode}${colorCode}t45.svg`;
                    const img = document.createElement('img');
                    img.src = GAME_CONFIG.assetsPath + filename;
                    img.className = 'piece-img';
                    squareDiv.appendChild(img);
                }
                boardEl.appendChild(squareDiv);
            }
        }
    }

    function onSquareClick(squareId) {
        if (!isEngineReady || game.game_over()) return;
        
        // 1. Turn Validation
        if (!isP2P) {
            const playerColor = GAME_CONFIG.playerSide === 'white' ? 'w' : 'b';
            if (game.turn() !== playerColor) return;
        }

        // 2. Deselect if clicking same square
        if (selectedSquare === squareId) {
            selectedSquare = null;
            renderBoard();
            return;
        }

        if (selectedSquare) {
            // --- NEW: PROMOTION CHECK ---
            const piece = game.get(selectedSquare);
            const isPawn = piece && piece.type === 'p';
            const targetRank = squareId[1]; // '1' or '8'
            
            // Check if this specific move causes promotion
            const isPromotionMove = isPawn && (
                (piece.color === 'w' && targetRank === '8') || 
                (piece.color === 'b' && targetRank === '1')
            );

            if (isPromotionMove) {
                // Validate move logic first (without promotion param checks strict validity)
                // We cheat slightly by checking if a move *exists* to that square
                const moves = game.moves({ square: selectedSquare, verbose: true });
                const validMove = moves.find(m => m.to === squareId);
                
                if (validMove) {
                    // Valid promotion! Pause and ask user.
                    pendingPromotion = { from: selectedSquare, to: squareId };
                    showPromotionModal(piece.color);
                    return; // STOP HERE, wait for modal
                }
            }
            // -----------------------------

            // Standard Move Attempt
            attemptMove(selectedSquare, squareId);

        } else {
            selectSquareIfFriendly(squareId);
        }
    }

    function attemptMove(from, to, promotionType = 'q') {
        const move = game.move({
            from: from,
            to: to,
            promotion: promotionType // 'q', 'r', 'b', 'n'
        });

        if (move) {
            selectedSquare = null;
            handleMoveSound(move);
            renderBoard();
            updateStatus();
            
            // If PvAI, trigger AI response
            if (!isP2P) {
                const settings = DIFFICULTY_MAP[GAME_CONFIG.difficulty] || DIFFICULTY_MAP['random'];
                setTimeout(() => makeAiMove(settings), 250);
            }
        } else {
            // If move failed (and wasn't a promotion attempt), try selecting the clicked square
            selectSquareIfFriendly(to);
        }
    }

    // --- PROMOTION UI LOGIC ---
    // ... inside static/chess_engine.js ...

    function showPromotionModal(color) {
        const modal = document.getElementById('promotion-modal');
        const container = document.getElementById('promo-options-container');
        container.innerHTML = ''; 

        // 1. Calculate Target Square Color (Matches renderBoard logic)
        // pendingPromotion.to is like "a8", "c1", etc.
        const file = pendingPromotion.to.charCodeAt(0) - 97; // 'a'->0, 'b'->1
        const rank = 8 - parseInt(pendingPromotion.to[1]);   // '8'->0, '1'->7 (Row Index)
        const isLight = (rank + file) % 2 === 0;
        
        // 2. Determine Class
        // We add 'square' and 'light/dark' so it inherits your board's CSS colors
        const squareClass = isLight ? 'light' : 'dark';

        const pieces = ['q', 'r', 'b', 'n'];
        const colorCode = (color === 'w') ? 'l' : 'd'; 

        pieces.forEach(type => {
            const btn = document.createElement('div');
            
            // Apply the classes here
            btn.className = `promo-btn square ${squareClass}`; 
            
            const img = document.createElement('img');
            img.src = `${GAME_CONFIG.assetsPath}Chess_${type}${colorCode}t45.svg`;
            
            btn.appendChild(img);
            btn.onclick = () => confirmPromotion(type);
            container.appendChild(btn);
        });

        modal.style.display = 'flex';
    }

    function confirmPromotion(type) {
        document.getElementById('promotion-modal').style.display = 'none';
        if (pendingPromotion) {
            attemptMove(pendingPromotion.from, pendingPromotion.to, type);
            pendingPromotion = null;
        }
    }

    function selectSquareIfFriendly(squareId) {
        const piece = game.get(squareId);
        if (piece) {
            const isMyTurn = (game.turn() === piece.color);
            if (isP2P) {
                if (isMyTurn) { selectedSquare = squareId; renderBoard(); }
            } else {
                const playerColor = GAME_CONFIG.playerSide === 'white' ? 'w' : 'b';
                if (piece.color === playerColor) { selectedSquare = squareId; renderBoard(); }
            }
        } else {
            selectedSquare = null;
            renderBoard();
        }
    }

    function updateStatus() {
        // Toggle class based on turn for P2P rotation
        if (isP2P) {
            // Clean slate
            boardEl.classList.remove('turn-white', 'turn-black');
            
            if (game.turn() === 'b') {
                boardEl.classList.add('turn-black');
            } else {
                boardEl.classList.add('turn-white');
            }
        }

        let statusText = "";
        let turnText = "";

        // --- 1. CHECKMATE (WIN/LOSS DETECTION) ---
        if (game.in_checkmate()) {
            statusText = "GAME OVER: CHECKMATE";
            clearInterval(timerInterval);

            if (isP2P) {
                // In P2P: If it's White's turn, Black won.
                if (game.turn() === 'w') {
                    turnText = "BLACK WINS";
                } else {
                    turnText = "WHITE WINS";
                }
                turnEl.style.color = "var(--droid-green)";
            } else {
                // In PvAI: Compare turn to player's side
                const playerColor = GAME_CONFIG.playerSide === 'white' ? 'w' : 'b';
                
                // If it is the Player's turn, they have no moves -> Player Lost
                if (game.turn() === playerColor) {
                    turnText = "YOU LOST";
                    turnEl.style.color = "var(--neon-pink)";
                } else {
                    turnText = "YOU WON";
                    turnEl.style.color = "var(--droid-green)";
                    if (!victorySaved) {
                        saveVictory();
                    }
                }
            }
        } 
        // --- 2. DRAW SCENARIOS (SPECIFIC) ---
        else if (game.in_draw()) {
            statusText = "GAME OVER";
            turnEl.style.color = "yellow"; // Neutral color
            clearInterval(timerInterval);

            // Be explicit about the TYPE of draw
            if (game.in_stalemate()) {
                turnText = "STALEMATE";
            } else if (game.insufficient_material()) {
                turnText = "INSUFFICIENT MATERIAL";
            } else if (game.in_threefold_repetition()) {
                turnText = "REPETITION";
            } else {
                turnText = "DRAW (50-MOVE RULE)";
            }
        } 
        // --- 3. GAME ACTIVE ---
        else {
            const turn = game.turn() === 'w' ? "WHITE" : "BLACK";
            statusText = game.in_check() ? "WARNING: CHECK" : "STATUS: ACTIVE";
            
            if (isP2P) {
                turnText = `${turn} TO MOVE`;
                turnEl.style.color = "var(--droid-green)";
            } else {
                const playerColor = GAME_CONFIG.playerSide === 'white' ? 'w' : 'b';
                const isPlayerTurn = (game.turn() === playerColor);
                
                turnText = isPlayerTurn ? "YOUR TURN" : "AI THINKING";
                turnEl.style.color = isPlayerTurn ? "var(--droid-green)" : "var(--neon-pink)";
            }
        }
        statusEl.innerText = statusText;
        turnEl.innerText = turnText;
        updateTimerDisplay(); 
    }

    // --- SOUND LOGIC ---
    function handleMoveSound(move) {
        // Priority 1: Game Over
        if (game.in_checkmate()) {
            playAudio('checkmate');
            return;
        }
        if (game.in_draw()) {
            playAudio('draw');
            return;
        }

        // Priority 2: Check
        if (game.in_check()) {
            playAudio('check');
            return;
        }

        // Priority 3: Capture / Castle
        if (move.captured) {
            playAudio('capture');
            return;
        }
        if (move.flags.includes('k') || move.flags.includes('q')) {
            playAudio('castle');
            return;
        }

        // Default: Move
        playAudio('move_piece');
    }

    function playAudio(soundType) {
        if (window.playChessSound) {
            window.playChessSound(soundType);
        }
    }

    function saveVictory() {
        victorySaved = true; // Stop multiple requests
        console.log("Saving Win...");

        fetch(GAME_CONFIG.saveUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ difficulty: GAME_CONFIG.difficulty })
        }).catch(e => console.log("Save error", e));
    }
});