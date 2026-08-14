/**
 * TechnicalTutor Tutorial Reading Experience
 * Reading progress bar, Table of Contents ScrollSpy, code copying, and AJAX actions.
 */

document.addEventListener('DOMContentLoaded', () => {
    initReadingProgress();
    initTocScrollSpy();
    initTutorialActions();
    initFeedbackWidget();
});

/**
 * Reading Progress Indicator Bar
 */
function initReadingProgress() {
    const progressBar = document.querySelector('#reading-progress-bar');
    const article = document.querySelector('#tutorial-content-article');

    if (!progressBar || !article) return;

    window.addEventListener('scroll', () => {
        const articleRect = article.getBoundingClientRect();
        const articleTop = window.scrollY + articleRect.top;
        const articleHeight = article.offsetHeight;
        const windowHeight = window.innerHeight;
        const scrollTop = window.scrollY;

        let progress = 0;
        if (scrollTop > articleTop) {
            const scrollableDistance = articleHeight - windowHeight + 100;
            if (scrollableDistance > 0) {
                progress = Math.min(100, Math.max(0, ((scrollTop - articleTop) / scrollableDistance) * 100));
            } else {
                progress = 100;
            }
        }

        progressBar.style.width = `${progress}%`;
    }, { passive: true });
}

/**
 * Table of Contents ScrollSpy
 */
function initTocScrollSpy() {
    const tocLinks = document.querySelectorAll('.toc-link');
    const headings = document.querySelectorAll('.tutorial-body h2, .tutorial-body h3');

    if (tocLinks.length === 0 || headings.length === 0) return;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const id = entry.target.getAttribute('id');
                tocLinks.forEach(link => {
                    if (link.getAttribute('href') === `#${id}`) {
                        link.classList.add('active');
                    } else {
                        link.classList.remove('active');
                    }
                });
            }
        });
    }, {
        rootMargin: '-80px 0px -70% 0px'
    });

    headings.forEach(h => observer.observe(h));
}

/**
 * Copy Code Snippet to Clipboard
 */
window.copyCodeSnippet = async function(buttonEl) {
    const wrapper = buttonEl.closest('.code-block-wrapper');
    if (!wrapper) return;

    const codeEl = wrapper.querySelector('code');
    if (!codeEl) return;

    const textToCopy = codeEl.innerText;

    try {
        await navigator.clipboard.writeText(textToCopy);
        buttonEl.classList.add('copied');
        const span = buttonEl.querySelector('span');
        if (span) span.textContent = 'Copied!';

        setTimeout(() => {
            buttonEl.classList.remove('copied');
            if (span) span.textContent = 'Copy';
        }, 2000);
    } catch (err) {
        console.error('Failed to copy code: ', err);
    }
};

/**
 * Bookmark and Progress Toggle AJAX Actions
 */
function initTutorialActions() {
    const bookmarkBtn = document.querySelector('#btn-bookmark-tutorial');
    const completeBtn = document.querySelector('#btn-complete-tutorial');

    if (bookmarkBtn) {
        bookmarkBtn.addEventListener('click', async () => {
            const tutorialId = bookmarkBtn.dataset.tutorialId;
            try {
                const res = await fetch('/api/bookmark.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ tutorial_id: parseInt(tutorialId, 10) })
                });
                const data = await res.json();

                if (data.status === 'unauthorized') {
                    window.location.href = `/login.html?redirect=${encodeURIComponent(window.location.pathname + window.location.search)}`;
                    return;
                }

                if (data.success) {
                    bookmarkBtn.classList.toggle('active', data.bookmarked);
                    const label = bookmarkBtn.querySelector('.btn-action-label');
                    if (label) label.textContent = data.bookmarked ? 'Saved in Bookmarks' : 'Bookmark Tutorial';
                    showToast(data.message, 'success');
                } else {
                    showToast(data.message || 'Error updating bookmark.', 'error');
                }
            } catch (err) {
                showToast('Unable to update bookmark.', 'error');
            }
        });
    }

    if (completeBtn) {
        completeBtn.addEventListener('click', async () => {
            const tutorialId = completeBtn.dataset.tutorialId;
            try {
                const res = await fetch('/api/progress.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ tutorial_id: parseInt(tutorialId, 10) })
                });
                const data = await res.json();

                if (data.status === 'unauthorized') {
                    window.location.href = `/login.html?redirect=${encodeURIComponent(window.location.pathname + window.location.search)}`;
                    return;
                }

                if (data.success) {
                    completeBtn.classList.toggle('active', data.completed);
                    const label = completeBtn.querySelector('.btn-action-label');
                    if (label) label.textContent = data.completed ? 'Completed' : 'Mark as Complete';
                    showToast(data.message, 'success');
                } else {
                    showToast(data.message || 'Error updating progress.', 'error');
                }
            } catch (err) {
                showToast('Unable to update tutorial progress.', 'error');
            }
        });
    }
}

/**
 * Helpful Feedback Widget (Yes / No)
 */
function initFeedbackWidget() {
    const feedbackBtns = document.querySelectorAll('.btn-feedback');
    const container = document.querySelector('#feedback-widget-box');

    if (!container || feedbackBtns.length === 0) return;

    feedbackBtns.forEach(btn => {
        btn.addEventListener('click', async () => {
            const isHelpful = parseInt(btn.dataset.vote, 10);
            const tutorialId = container.dataset.tutorialId;

            try {
                const res = await fetch('/api/feedback.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        tutorial_id: parseInt(tutorialId, 10),
                        is_helpful: isHelpful
                    })
                });
                const data = await res.json();

                if (data.success) {
                    container.innerHTML = `
                        <div class="alert alert-success" style="justify-content: center; margin: 0;">
                            <span>Thank you for your feedback! It helps improve TechnicalTutor tutorials.</span>
                        </div>
                    `;
                } else {
                    showToast(data.message || 'Feedback recorded.', 'info');
                }
            } catch (err) {
                showToast('Feedback submitted.', 'info');
            }
        });
    });
}
