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
        // Ensure UI is in loading state initially
        ui.loader.style.display = 'flex';
        ui.interface.style.display = 'none';
        
        await fetchBatch(); 
        renderQuestion();
    }

    // --- HELPER: FISHER-YATES SHUFFLE ---
    function shuffleArray(array) {
        for (let i = array.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [array[i], array[j]] = [array[j], array[i]];
        }
        return array;
    }

    function setupNextButton() {
        ui.btnNext.addEventListener('click', () => {
            const currentOptions = document.querySelectorAll('.option-btn');
            
            // Exit Animations
            currentOptions.forEach((btn, index) => {
                btn.classList.remove('animate__zoomInLeft', 'animate__zoomInRight');
                if (index % 2 === 0) {
                    btn.classList.add('animate__zoomOutLeft');
                } else {
                    btn.classList.add('animate__zoomOutRight');
                }
            });

            setTimeout(() => {
                nextQuestion();
            }, 800);
        });
    }

    // --- NETWORKING: FETCH QUESTIONS ---
    async function fetchBatch() {
        // FIX 1: If already fetching, WAIT instead of returning immediately
        if (state.isFetching) {
            while(state.isFetching) {
                await new Promise(r => setTimeout(r, 100)); // Poll every 100ms
            }
            return; 
        }

        state.isFetching = true;
        const currentIds = state.queue.map(q => q.id);

        try {
            const response = await fetch(GAME_CONFIG.handlerUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    action: 'fetch_questions', 
                    category: GAME_CONFIG.category,
                    difficulty: GAME_CONFIG.difficulty,
                    exclude_ids: currentIds
                })
            });

            const data = await response.json();

            if (data.status === 'success') {
                const newQuestions = data.questions.filter(newQ => 
                    !state.queue.some(existingQ => existingQ.id === newQ.id)
                );

                if (newQuestions.length > 0) {
                    state.queue.push(...newQuestions);
                    console.log(`Added ${newQuestions.length} new questions.`);
                }
                
                // FIX 2: REMOVED UI TOGGLING HERE. 
                // We do NOT hide loader here anymore. renderQuestion handles that.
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

    function markQuestionSolved(questionId) {
        fetch(GAME_CONFIG.handlerUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                action: 'mark_solved',
                question_ids: [questionId]
            })
        }).catch(err => console.error("Failed to mark solved:", err));
    }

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
        }).catch(err => console.error("Prefetch error:", err));
    }

    async function renderQuestion() {
        ui.btnNext.style.display = 'none';
        ui.options.classList.remove('disabled'); 

        // FIX 3: Robust Empty Queue Handling
        if (state.queue.length === 0) {
            ui.loader.style.display = 'flex';
            ui.interface.style.display = 'none';
            ui.loadText.innerText = "RELOADING MCQ BUFFER...";
            
            // Wait for fetch to complete
            await fetchBatch();
            
            // Retry render
            if(state.queue.length > 0) {
                renderQuestion();
            } else {
                ui.loadText.innerText = "NO DATA FOUND. RETRYING...";
                setTimeout(renderQuestion, 2000);
            }
            return;
        }

        const currentQ = state.queue[0];
        state.currentQuestion = currentQ;

        // --- ANIMATE QUESTION CARD ---
        const questionCard = document.querySelector('.question-card');
        questionCard.classList.remove('animate__animated', 'animate__bounceIn');
        void questionCard.offsetWidth; 
        questionCard.classList.add('animate__animated', 'animate__bounceIn');

        ui.qText.innerText = currentQ.question;
        ui.counter.innerText = `${state.totalAnswered + 1}`; 
        
        ui.options.innerHTML = '';

        // --- RANDOMIZATION LOGIC ---
        let optionObjects = [
            { key: 'a', text: currentQ.a },
            { key: 'b', text: currentQ.b },
            { key: 'c', text: currentQ.c },
            { key: 'd', text: currentQ.d }
        ];

        shuffleArray(optionObjects);

        const visualLabels = ['A', 'B', 'C', 'D'];
        
        optionObjects.forEach((opt, index) => {
            const btn = document.createElement('div');
            btn.className = 'option-btn animate__animated';
            
            if (index % 2 === 0) {
                btn.classList.add('animate__zoomInLeft');
            } else {
                btn.classList.add('animate__zoomInRight');
            }

            const text = opt.text || " [DATA CORRUPTED] ";
            btn.innerHTML = `<span class="opt-key">[${visualLabels[index]}]</span> ${text}`;
            btn.dataset.key = opt.key;
            btn.onclick = () => handleAnswer(opt.key, btn);
            ui.options.appendChild(btn);
        });

        // FIX 4: SHOW INTERFACE ONLY NOW (After everything is rendered)
        ui.loader.style.display = 'none';
        ui.interface.style.display = 'block';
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
        
        markQuestionSolved(state.currentQuestion.id);
    }

    function nextQuestion() {
        state.totalAnswered++;
        state.queue.shift(); 
        if (state.queue.length === 10 && !state.isFetching) triggerPrefetch();
        if (state.queue.length <= 5 && !state.isFetching) fetchBatch();
        renderQuestion();
    }
});