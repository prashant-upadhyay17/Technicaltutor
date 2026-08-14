/**
 * TechnicalTutor Interactive Quiz Engine
 * Handles question pagination, option selections, countdown timer, scoring, and AJAX submission.
 */

window.initQuizEngine = function (quizIdParam, questionsParam, timeLimitParam) {
    let quizId = quizIdParam;
    let timeLimitMinutes = timeLimitParam || 10;
    let questionsData = questionsParam;

    // Fallback to DOM elements if parameters are not provided
    if (!questionsData) {
        const quizContainer = document.querySelector('#quiz-player-container');
        if (quizContainer) {
            quizId = parseInt(quizContainer.dataset.quizId, 10);
            timeLimitMinutes = parseInt(quizContainer.dataset.timeLimit, 10) || 10;
        }
        const jsonEl = document.querySelector('#quiz-questions-json');
        if (jsonEl) {
            questionsData = JSON.parse(jsonEl.textContent);
        }
    }

    if (!questionsData || questionsData.length === 0) return;

    let currentQuestionIndex = 0;
    let userAnswers = {}; // questionId: selectedOptionId
    let timerInterval = null;
    let secondsRemaining = timeLimitMinutes * 60;
    let timeTakenSeconds = 0;

    const progressFill = document.querySelector('#quiz-progress-fill, #quiz-progress-bar');
    const questionCounterText = document.querySelector('#quiz-question-counter');
    const timerDisplay = document.querySelector('#quiz-timer-display');
    const cardBody = document.querySelector('#quiz-card-body, #quiz-card-content');
    const nextBtn = document.querySelector('#btn-quiz-next, #quiz-btn-next');
    const prevBtn = document.querySelector('#btn-quiz-prev, #quiz-btn-prev');
    const submitBtn = document.querySelector('#btn-quiz-submit, #quiz-btn-submit');

    // Initialize Timer
    function startTimer() {
        if (!timerDisplay) return;
        timerInterval = setInterval(() => {
            secondsRemaining--;
            timeTakenSeconds++;

            if (secondsRemaining <= 0) {
                clearInterval(timerInterval);
                finishQuiz();
                return;
            }

            const mins = Math.floor(secondsRemaining / 60);
            const secs = secondsRemaining % 60;
            timerDisplay.textContent = `${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
        }, 1000);
    }

    // Helper to escape HTML tags in questions/options
    function escapeHtml(str) {
        if (!str) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    // Render Current Question
    function renderQuestion(index) {
        const q = questionsData[index];
        if (!q) return;

        // Update progress bar
        const percent = Math.round(((index + 1) / questionsData.length) * 100);
        if (progressFill) progressFill.style.width = `${percent}%`;
        if (questionCounterText) questionCounterText.textContent = `Question ${index + 1} of ${questionsData.length}`;

        let html = `
            <div class="question-header" style="margin-bottom: 1.5rem;">
                <h3 style="font-size: 1.25rem; line-height: 1.4; color: var(--text-primary); margin-bottom: 1rem;">${escapeHtml(q.question_text)}</h3>
                ${q.code_snippet ? `<pre class="code-snippet-box" style="background: #090E1A; padding: 1rem; border-radius: var(--radius-md); font-family: var(--font-mono); font-size: 0.85rem; color: #38BDF8; margin-bottom: 1rem; border: 1px solid var(--border-subtle); overflow-x: auto;"><code>${escapeHtml(q.code_snippet)}</code></pre>` : ''}
            </div>
            <div class="quiz-options-list" style="display: flex; flex-direction: column; gap: 0.85rem;">
        `;

        q.options.forEach((opt) => {
            const isSelected = userAnswers[q.id] === opt.id;
            html += `
                <label class="quiz-option-item ${isSelected ? 'selected' : ''}" style="
                    display: flex; align-items: center; gap: 1rem; padding: 1rem 1.25rem;
                    background: ${isSelected ? 'rgba(99, 102, 241, 0.12)' : 'var(--bg-surface-2)'};
                    border: 1px solid ${isSelected ? 'var(--accent-indigo)' : 'var(--border-subtle)'};
                    border-radius: var(--radius-md); cursor: pointer; transition: all 0.2s ease;
                ">
                    <input type="radio" name="question_${q.id}" value="${opt.id}" ${isSelected ? 'checked' : ''} style="accent-color: var(--accent-indigo);" />
                    <span style="color: var(--text-primary); font-size: 0.95rem; line-height: 1.4;">${escapeHtml(opt.option_text)}</span>
                </label>
            `;
        });

        html += `</div>`;
        cardBody.innerHTML = html;

        // Bind radio selection changes
        const optionLabels = cardBody.querySelectorAll('.quiz-option-item');
        optionLabels.forEach(label => {
            label.addEventListener('click', () => {
                const radio = label.querySelector('input[type="radio"]');
                if (radio) {
                    userAnswers[q.id] = parseInt(radio.value, 10);
                    renderQuestion(currentQuestionIndex);
                }
            });
        });

        // Update nav buttons
        if (prevBtn) prevBtn.style.display = index === 0 ? 'none' : 'inline-flex';
        if (nextBtn) nextBtn.style.display = index === questionsData.length - 1 ? 'none' : 'inline-flex';
        if (submitBtn) submitBtn.style.display = index === questionsData.length - 1 ? 'inline-flex' : 'none';
    }

    if (prevBtn) {
        prevBtn.onclick = () => {
            if (currentQuestionIndex > 0) {
                currentQuestionIndex--;
                renderQuestion(currentQuestionIndex);
            }
        };
    }

    if (nextBtn) {
        nextBtn.onclick = () => {
            if (currentQuestionIndex < questionsData.length - 1) {
                currentQuestionIndex++;
                renderQuestion(currentQuestionIndex);
            }
        };
    }

    if (submitBtn) {
        submitBtn.onclick = () => {
            const unanswered = questionsData.filter(q => !userAnswers[q.id]);
            if (unanswered.length > 0) {
                if (!confirm(`You have ${unanswered.length} unanswered question(s). Are you sure you want to finish the quiz?`)) {
                    return;
                }
            }
            clearInterval(timerInterval);
            finishQuiz();
        };
    }

    // Evaluate Results & Submit
    async function finishQuiz() {
        let correctCount = 0;
        const total = questionsData.length;

        questionsData.forEach(q => {
            const selectedOptId = userAnswers[q.id];
            const correctOpt = q.options.find(o => parseInt(o.is_correct, 10) === 1);
            if (correctOpt && correctOpt.id === selectedOptId) {
                correctCount++;
            }
        });

        const percentage = Math.round((correctCount / total) * 100);

        // Submit via AJAX
        try {
            await fetch('/api/quiz-submit.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    quiz_id: quizId,
                    score: correctCount,
                    total_questions: total,
                    percentage: percentage,
                    time_taken_seconds: timeTakenSeconds
                })
            });
        } catch (e) {
            console.error('Quiz submit error:', e);
        }

        // Render Summary Results Card
        let resultsHtml = `
            <div class="quiz-results-card" style="text-align: center; padding: 2rem 1rem;">
                <div style="width: 80px; height: 80px; border-radius: 50%; background: ${percentage >= 70 ? 'rgba(16, 185, 129, 0.15)' : 'rgba(245, 158, 11, 0.15)'}; border: 2px solid ${percentage >= 70 ? '#10B981' : '#F59E0B'}; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem auto;">
                    <span style="font-family: var(--font-heading); font-size: 1.75rem; font-weight: 800; color: ${percentage >= 70 ? '#059669' : '#D97706'};">${percentage}%</span>
                </div>
                <h2 style="font-size: 1.75rem; margin-bottom: 0.5rem;">${percentage >= 70 ? 'Quiz Completed Successfully!' : 'Good Effort! Keep Practicing.'}</h2>
                <p style="color: var(--text-secondary); margin-bottom: 2rem;">You answered <strong>${correctCount}</strong> out of <strong>${total}</strong> questions correctly in ${Math.floor(timeTakenSeconds / 60)}m ${timeTakenSeconds % 60}s.</p>

                <div class="results-breakdown" style="text-align: left; margin: 2rem 0; display: flex; flex-direction: column; gap: 1.25rem;">
        `;

        questionsData.forEach((q, idx) => {
            const selectedOptId = userAnswers[q.id];
            const selectedOpt = q.options.find(o => o.id === selectedOptId);
            const correctOpt = q.options.find(o => parseInt(o.is_correct, 10) === 1);
            const isCorrect = correctOpt && correctOpt.id === selectedOptId;

            resultsHtml += `
                <div style="background: var(--bg-surface-2); border: 1px solid ${isCorrect ? '#A7F3D0' : '#FECDD3'}; border-radius: var(--radius-md); padding: 1.25rem;">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.5rem;">
                        <span style="font-weight: 700; font-size: 0.9rem; color: var(--text-primary);">Question ${idx + 1}</span>
                        <span class="badge ${isCorrect ? 'badge-beginner' : 'badge-advanced'}">${isCorrect ? 'Correct' : 'Incorrect'}</span>
                    </div>
                    <p style="color: var(--text-primary); font-size: 0.95rem; margin-bottom: 0.5rem;">${escapeHtml(q.question_text)}</p>
                    <div style="font-size: 0.85rem; color: var(--text-secondary);">
                        <div>Your answer: <strong style="color: ${isCorrect ? '#059669' : '#BE123C'};">${selectedOpt ? escapeHtml(selectedOpt.option_text) : 'None selected'}</strong></div>
                        ${!isCorrect && correctOpt ? `<div>Correct answer: <strong style="color: #059669;">${escapeHtml(correctOpt.option_text)}</strong></div>` : ''}
                    </div>
                    ${q.explanation ? `<div style="margin-top: 0.75rem; padding-top: 0.75rem; border-top: 1px solid var(--border-subtle); font-size: 0.82rem; color: var(--text-muted);"><strong style="color: var(--accent-indigo);">Explanation:</strong> ${escapeHtml(q.explanation)}</div>` : ''}
                </div>
            `;
        });

        resultsHtml += `
                </div>
                <div style="display: flex; align-items: center; justify-content: center; gap: 1rem; flex-wrap: wrap;">
                    <button type="button" class="btn btn-primary" onclick="window.location.reload();">Retry Quiz</button>
                    <a href="/practice.html" class="btn btn-secondary">Back to Practice Hub</a>
                    <a href="/dashboard.html" class="btn btn-outline">View Learning Dashboard</a>
                </div>
            </div>
        `;

        cardBody.innerHTML = resultsHtml;
        const footerControls = document.querySelector('#quiz-footer-controls');
        if (footerControls) footerControls.style.display = 'none';
        if (timerDisplay) timerDisplay.style.display = 'none';
    }

    // Start
    startTimer();
    renderQuestion(0);
};
