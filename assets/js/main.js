/**
 * TechnicalTutor Main JavaScript
 * Global UI interactions, sticky navigation, search modal, toast alerts, and mobile drawer.
 */

document.addEventListener('DOMContentLoaded', () => {
    initHeaderScroll();
    initUserMenu();
    initMobileMenu();
    initSearchModal();
    initFaqAccordion();
});

/**
 * Header sticky scroll elevation
 */
function initHeaderScroll() {
    const header = document.querySelector('.site-header');
    if (!header) return;

    window.addEventListener('scroll', () => {
        if (window.scrollY > 20) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    }, { passive: true });
}

/**
 * User profile dropdown menu
 */
function initUserMenu() {
    const avatarBtn = document.querySelector('#user-avatar-btn');
    const dropdown = document.querySelector('#user-dropdown-menu');

    if (!avatarBtn || !dropdown) return;

    avatarBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        const isOpen = dropdown.classList.contains('show');
        dropdown.classList.toggle('show', !isOpen);
        avatarBtn.setAttribute('aria-expanded', String(!isOpen));
    });

    document.addEventListener('click', (e) => {
        if (!dropdown.contains(e.target) && !avatarBtn.contains(e.target)) {
            dropdown.classList.remove('show');
            avatarBtn.setAttribute('aria-expanded', 'false');
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && dropdown.classList.contains('show')) {
            dropdown.classList.remove('show');
            avatarBtn.focus();
        }
    });
}

/**
 * Mobile Navigation Drawer
 */
function initMobileMenu() {
    const toggleBtn = document.querySelector('#mobile-menu-toggle');
    const drawer = document.querySelector('#mobile-drawer');

    if (!toggleBtn || !drawer) return;

    toggleBtn.addEventListener('click', () => {
        const isOpen = drawer.classList.contains('open');
        drawer.classList.toggle('open', !isOpen);
        toggleBtn.setAttribute('aria-expanded', String(!isOpen));
        document.body.style.overflow = isOpen ? '' : 'hidden';
    });
}

/**
 * Global Search Modal (Ctrl/Cmd + K & Live AJAX Suggestions)
 */
function initSearchModal() {
    const modal = document.querySelector('#search-modal');
    const triggers = document.querySelectorAll('.search-trigger-btn');
    const input = document.querySelector('#global-search-input');
    const resultsContainer = document.querySelector('#search-modal-results');
    const closeBtn = document.querySelector('#search-modal-close');

    if (!modal || !input || !resultsContainer) return;

    const openModal = () => {
        modal.classList.add('open');
        document.body.style.overflow = 'hidden';
        setTimeout(() => input.focus(), 50);
    };

    const closeModal = () => {
        modal.classList.remove('open');
        document.body.style.overflow = '';
        input.value = '';
        resultsContainer.innerHTML = '<p class="text-muted text-center" style="padding: 1.5rem 0;">Type to search tutorials, categories, and developer tools...</p>';
    };

    triggers.forEach(btn => btn.addEventListener('click', openModal));
    if (closeBtn) closeBtn.addEventListener('click', closeModal);

    modal.addEventListener('click', (e) => {
        if (e.target === modal) closeModal();
    });

    // Keyboard shortcut: Ctrl + K / Cmd + K / Esc
    document.addEventListener('keydown', (e) => {
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
            e.preventDefault();
            modal.classList.contains('open') ? closeModal() : openModal();
        }
        if (e.key === 'Escape' && modal.classList.contains('open')) {
            closeModal();
        }
    });

    // Debounced Live AJAX Query
    let debounceTimer;
    input.addEventListener('input', () => {
        clearTimeout(debounceTimer);
        const query = input.value.trim();

        if (query.length < 2) {
            resultsContainer.innerHTML = '<p class="text-muted text-center" style="padding: 1.5rem 0;">Type at least 2 characters to search...</p>';
            return;
        }

        resultsContainer.innerHTML = '<p class="text-muted text-center" style="padding: 1.5rem 0;">Searching TechnicalTutor resources...</p>';

        debounceTimer = setTimeout(async () => {
            try {
                const response = await fetch(`/api/search-suggest.php?q=${encodeURIComponent(query)}`);
                const data = await response.json();

                if (data.results && data.results.length > 0) {
                    let html = '<div class="search-suggestions-list">';
                    data.results.forEach(item => {
                        html += `
                            <a href="${item.url}" class="search-suggestion-item">
                                <div>
                                    <strong style="color: var(--text-primary);">${item.title}</strong>
                                    <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 2px;">${item.type} &bull; ${item.category}</div>
                                </div>
                                <span class="badge ${item.difficulty ? 'badge-' + item.difficulty.toLowerCase() : 'badge-category'}">${item.badge}</span>
                            </a>
                        `;
                    });
                    html += `
                        <div style="text-align: center; margin-top: 1rem; padding-top: 0.75rem; border-top: 1px solid var(--border-subtle);">
                            <a href="/search.html?q=${encodeURIComponent(query)}" style="font-size: 0.88rem; font-weight: 600;">View all results for "${query}" &rarr;</a>
                        </div>
                    </div>`;
                    resultsContainer.innerHTML = html;
                } else {
                    resultsContainer.innerHTML = `<p class="text-muted text-center" style="padding: 1.5rem 0;">No matching tutorials found for "${query}".</p>`;
                }
            } catch (err) {
                resultsContainer.innerHTML = '<p class="text-muted text-center">Unable to fetch search results.</p>';
            }
        }, 250);
    });
}

/**
 * FAQ Accordion Toggles
 */
function initFaqAccordion() {
    const faqItems = document.querySelectorAll('.faq-item');
    faqItems.forEach(item => {
        const header = item.querySelector('.faq-question');
        if (!header) return;

        header.addEventListener('click', () => {
            const isOpen = item.classList.contains('open');
            // Close other FAQs
            faqItems.forEach(i => i.classList.remove('open'));
            if (!isOpen) {
                item.classList.add('open');
            }
        });
    });
}

/**
 * Toast Notification System
 */
function showToast(message, type = 'info') {
    let container = document.querySelector('#toast-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toast-container';
        container.style.cssText = 'position: fixed; bottom: 24px; right: 24px; z-index: 9999; display: flex; flex-direction: column; gap: 10px; pointer-events: none;';
        document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    toast.className = `alert alert-${type === 'error' ? 'error' : (type === 'success' ? 'success' : 'info')}`;
    toast.style.cssText = 'pointer-events: auto; min-width: 280px; box-shadow: var(--shadow-lg); animation: fadeInSlide 0.3s ease; margin: 0;';
    toast.innerHTML = `<span>${message}</span>`;

    container.appendChild(toast);

    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateY(10px)';
        toast.style.transition = 'all 0.3s ease';
        setTimeout(() => toast.remove(), 300);
    }, 3500);
}
