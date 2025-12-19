document.addEventListener('DOMContentLoaded', () => {
    let state = {
        queue: [],          
        totalAnswered: 0,   
        correctCount: 0,    
        isFetching: false,
        currentQuestion: null
    };

    const ui = {
        loader: document.getElementById('loading-overlay'),
        loadText: document.getElementById('loading-text'),
        interface: document.getElementById('game-interface'),
        qText: document.getElementById('question-text'),
        options: document.getElementById('options-container'),
        score: document.getElementById('score-display'),
        counter: document.getElementById('q-counter'),
        btnNext: document.getElementById('btn-next') 
    };

    initGame();
    setupNextButton();

    async function initGame() {
        console.log("System Initialized. Requesting Data...");
        await fetchBatch(); 
        renderQuestion();
    }

    function setupNextButton() {
        ui.btnNext.addEventListener('click', () => {
            nextQuestion();
        });
    }

    // --- NETWORKING: FETCH QUESTIONS ---
    async function fetchBatch() {
        if (state.isFetching) return;
        state.isFetching = true;

        // NEW: Collect IDs currently in queue to prevent duplicates
        const currentIds = state.queue.map(q => q.id);

        try {
            const response = await fetch(GAME_CONFIG.handlerUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    action: 'fetch_questions', 
                    category: GAME_CONFIG.category,
                    difficulty: GAME_CONFIG.difficulty,
                    exclude_ids: currentIds // Tell server what we already have
                })
            });

            const data = await response.json();

            if (data.status === 'success') {
                // Filter again client-side just to be 100% safe
                const newQuestions = data.questions.filter(newQ => 
                    !state.queue.some(existingQ => existingQ.id === newQ.id)
                );

                if (newQuestions.length > 0) {
                    state.queue.push(...newQuestions);
                    console.log(`Added ${newQuestions.length} new questions.`);
                }
                
                ui.loader.style.display = 'none';
                ui.interface.style.display = 'block';
            } else {
                if(state.queue.length === 0) {
                    ui.loadText.innerText = "UPLINK FAILED: " + data.message;
                    ui.loadText.style.color = "var(--neon-pink)";
                }
            }
        } catch (error) {
            console.error(error);
        } finally {
            state.isFetching = false;
        }
    }

    // --- NETWORKING: MARK SOLVED (Immediate) ---
    function markQuestionSolved(questionId) {
        fetch(GAME_CONFIG.handlerUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                action: 'mark_solved',
                question_ids: [questionId] // Send array of 1
            })
        }).catch(err => console.error("Failed to mark solved:", err));
    }

    // --- NETWORKING: PREFETCH ---
    function triggerPrefetch() {
        console.log("Queue low. Sending Prefetch Signal...");
        fetch(GAME_CONFIG.handlerUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                action: 'prefetch',
                category: GAME_CONFIG.category,
                difficulty: GAME_CONFIG.difficulty
            })
        });
    }

    function renderQuestion() {
        ui.btnNext.style.display = 'none';
        ui.options.classList.remove('disabled'); 

        if (state.queue.length === 0) {
            ui.loader.style.display = 'flex';
            ui.interface.style.display = 'none';
            ui.loadText.innerText = "RELOADING BUFFER...";
            fetchBatch().then(() => {
                if(state.queue.length > 0) renderQuestion();
            });
            return;
        }

        const currentQ = state.queue[0];
        state.currentQuestion = currentQ;

        ui.qText.innerText = currentQ.question;
        ui.counter.innerText = `${state.totalAnswered + 1}`; 
        
        ui.options.innerHTML = '';
        const opts = ['a', 'b', 'c', 'd'];
        
        opts.forEach(key => {
            const btn = document.createElement('div');
            btn.className = 'option-btn';
            // Safety check for empty option text
            const text = currentQ[key] || " [DATA CORRUPTED] ";
            btn.innerHTML = `<span class="opt-key">[${key.toUpperCase()}]</span> ${text}`;
            btn.dataset.key = key;
            btn.onclick = () => handleAnswer(key, btn);
            ui.options.appendChild(btn);
        });
    }

    function handleAnswer(selectedKey, btnElement) {
        if (ui.options.classList.contains('disabled')) return;
        ui.options.classList.add('disabled'); 

        const dbAnswer = String(state.currentQuestion.answer).toLowerCase().trim();
        const userSelection = String(selectedKey).toLowerCase().trim();
        const isCorrect = (userSelection === dbAnswer);

        if (isCorrect) {
            btnElement.classList.add('correct');
            state.correctCount++; 
        } else {
            btnElement.classList.add('wrong');
            const correctBtn = [...ui.options.children].find(b => {
                const btnKey = String(b.dataset.key).toLowerCase().trim();
                return btnKey === dbAnswer;
            });
            if(correctBtn) correctBtn.classList.add('correct');
        }

        ui.score.innerText = state.correctCount;
        ui.btnNext.style.display = 'inline-block';
        
        // 1. Mark Solved IMMEDIATELY
        markQuestionSolved(state.currentQuestion.id);

        // 2. Prefetch Logic (Buffer < 10)
        if (state.queue.length === 10) {
            triggerPrefetch();
        }

        // 3. Seamless Fetch (Buffer <= 2)
        if (state.queue.length <= 3 && !state.isFetching) {
            fetchBatch();
        }
    }

    function nextQuestion() {
        state.totalAnswered++;
        state.queue.shift(); 
        renderQuestion();
    }
});