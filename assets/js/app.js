/**
 * TechnicalTutor Global Client State & UI Manager
 * Handles dynamic auth detection, navigation rendering, search modal, and notifications.
 */

(function () {
    'use strict';

    window.TechnicalTutor = {
        user: null,
        isLoggedIn: false,
        isAdmin: false,
        csrfToken: '',

        // Resolve API URL (handles both port 8000 and Live Server 5500/3000 cross-port dev)
        apiUrl: function (path) {
            const cleanPath = path.startsWith('/') ? path : '/' + path;
            if (window.location.protocol === 'file:' || (window.location.port && window.location.port !== '8000' && window.location.port !== '80' && window.location.port !== '443')) {
                return `http://127.0.0.1:8000${cleanPath}`;
            }
            return cleanPath;
        },

        // Escape HTML
        escapeHtml: function (str) {
            if (!str) return '';
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        },

        // Toast notifications
        showToast: function (message, type = 'info') {
            let container = document.getElementById('toast-container');
            if (!container) {
                container = document.createElement('div');
                container.id = 'toast-container';
                container.style.cssText = `
                    position: fixed;
                    bottom: 24px;
                    right: 24px;
                    z-index: 9999;
                    display: flex;
                    flex-direction: column;
                    gap: 10px;
                    pointer-events: none;
                `;
                document.body.appendChild(container);
            }

            const toast = document.createElement('div');
            const bgMap = {
                success: '#ECFDF5',
                error: '#FFF1F2',
                info: '#EEF2FF'
            };
            const borderMap = {
                success: '#A7F3D0',
                error: '#FECDD3',
                info: '#C7D2FE'
            };
            const colorMap = {
                success: '#065F46',
                error: '#9F1239',
                info: '#3730A3'
            };

            toast.style.cssText = `
                background: ${bgMap[type] || bgMap.info};
                border: 1px solid ${borderMap[type] || borderMap.info};
                color: ${colorMap[type] || colorMap.info};
                padding: 12px 18px;
                border-radius: 8px;
                font-size: 0.9rem;
                font-weight: 500;
                box-shadow: 0 4px 16px rgba(0,0,0,0.1);
                pointer-events: auto;
                transition: all 0.3s ease;
                opacity: 0;
                transform: translateY(10px);
                max-width: 380px;
            `;
            toast.textContent = message;
            container.appendChild(toast);

            requestAnimationFrame(() => {
                toast.style.opacity = '1';
                toast.style.transform = 'translateY(0)';
            });

            setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transform = 'translateY(10px)';
                setTimeout(() => toast.remove(), 300);
            }, 4000);
        },

        // Initialize Authentication State
        initAuth: async function () {
            try {
                const res = await fetch(TechnicalTutor.apiUrl('/api/auth.php?action=me'), {
                    credentials: 'include'
                });
                if (res.ok) {
                    const data = await res.json();
                    TechnicalTutor.isLoggedIn = data.logged_in;
                    TechnicalTutor.isAdmin = data.is_admin;
                    TechnicalTutor.user = data.user;
                    TechnicalTutor.csrfToken = data.csrf_token;
                    TechnicalTutor.renderNavAuth();
                }
            } catch (e) {
                console.warn('Auth state fetch warning:', e);
            }
        },

        // Render Navbar Auth State
        renderNavAuth: function () {
            const authContainer = document.getElementById('nav-auth-container');
            if (!authContainer) return;

            if (TechnicalTutor.isLoggedIn && TechnicalTutor.user) {
                const initials = TechnicalTutor.user.name
                    ? TechnicalTutor.user.name.split(' ').map(n => n[0]).join('').substring(0, 2).toUpperCase()
                    : 'U';

                authContainer.innerHTML = `
                    <div class="user-menu-wrapper" style="position: relative;">
                        <button type="button" class="user-avatar-btn" id="btn-user-menu" aria-label="User Account Menu" aria-expanded="false">
                            <span class="user-avatar-img">${initials}</span>
                            <span style="max-width: 110px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">${TechnicalTutor.escapeHtml(TechnicalTutor.user.name)}</span>
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"></polyline></svg>
                        </button>
                        <div class="user-dropdown" id="user-dropdown-menu">
                            <div style="padding: 0.5rem 0.85rem; font-size: 0.8rem; color: var(--text-muted); border-bottom: 1px solid var(--border-subtle); margin-bottom: 0.4rem;">
                                Signed in as<br><strong>${TechnicalTutor.escapeHtml(TechnicalTutor.user.email)}</strong>
                            </div>
                            <a href="/dashboard.html" class="dropdown-item">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
                                <span>Learning Dashboard</span>
                            </a>
                            <a href="/profile.html" class="dropdown-item">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                                <span>Profile Settings</span>
                            </a>
                            ${TechnicalTutor.isAdmin ? `
                                <a href="/admin/index.html" class="dropdown-item" style="color: var(--accent-indigo);">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                                    <span>Admin Panel</span>
                                </a>
                            ` : ''}
                            <div class="dropdown-divider"></div>
                            <button type="button" class="dropdown-item" id="btn-logout-action" style="background: none; border: none; width: 100%; cursor: pointer; text-align: left; color: #BE123C;">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                                <span>Sign Out</span>
                            </button>
                        </div>
                    </div>
                `;

                // Bind dropdown toggle
                const userBtn = document.getElementById('btn-user-menu');
                const dropdownMenu = document.getElementById('user-dropdown-menu');
                if (userBtn && dropdownMenu) {
                    userBtn.addEventListener('click', (e) => {
                        e.stopPropagation();
                        dropdownMenu.classList.toggle('show');
                    });
                }

                // Bind logout
                const logoutBtn = document.getElementById('btn-logout-action');
                if (logoutBtn) {
                    logoutBtn.addEventListener('click', async () => {
                        await fetch(TechnicalTutor.apiUrl('/api/auth.php?action=logout'), { credentials: 'include' });
                        window.location.href = '/index.html?logged_out=1';
                    });
                }
            } else {
                authContainer.innerHTML = `
                    <a href="/login.html" class="btn btn-secondary btn-sm">Log In</a>
                    <a href="/register.html" class="btn btn-primary btn-sm">Get Started</a>
                `;
            }
        },

        // Setup Global Search Modal
        initSearchModal: function () {
            const modal = document.getElementById('search-modal');
            const searchInput = document.getElementById('search-modal-input');
            const searchResults = document.getElementById('search-modal-results');
            const triggerButtons = document.querySelectorAll('.btn-search-trigger, [data-search-trigger]');

            if (!modal) return;

            const openModal = () => {
                modal.classList.add('open');
                if (searchInput) {
                    searchInput.value = '';
                    searchInput.focus();
                }
                if (searchResults) searchResults.innerHTML = '<div style="padding: 1.5rem; text-align: center; color: var(--text-muted); font-size: 0.9rem;">Type to search tutorials, categories, and developer tools...</div>';
            };

            const closeModal = () => {
                modal.classList.remove('open');
            };

            triggerButtons.forEach(btn => btn.addEventListener('click', openModal));

            modal.addEventListener('click', (e) => {
                if (e.target === modal) closeModal();
            });

            document.addEventListener('keydown', (e) => {
                if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                    e.preventDefault();
                    if (modal.classList.contains('open')) closeModal();
                    else openModal();
                }
                if (e.key === 'Escape' && modal.classList.contains('open')) {
                    closeModal();
                }
            });

            // Debounced Live Suggestions
            let debounceTimer = null;
            if (searchInput && searchResults) {
                searchInput.addEventListener('input', () => {
                    clearTimeout(debounceTimer);
                    const q = searchInput.value.trim();
                    if (q.length < 2) {
                        searchResults.innerHTML = '<div style="padding: 1.5rem; text-align: center; color: var(--text-muted); font-size: 0.9rem;">Type at least 2 characters...</div>';
                        return;
                    }

                    debounceTimer = setTimeout(async () => {
                        try {
                            const res = await fetch(TechnicalTutor.apiUrl(`/api/search-suggest.php?q=${encodeURIComponent(q)}`), { credentials: 'include' });
                            if (res.ok) {
                                const items = await res.json();
                                if (!items || items.length === 0) {
                                    searchResults.innerHTML = `<div style="padding: 1.5rem; text-align: center; color: var(--text-muted); font-size: 0.9rem;">No results found for "<strong>${TechnicalTutor.escapeHtml(q)}</strong>".</div>`;
                                    return;
                                }

                                let html = '';
                                items.forEach(item => {
                                    html += `
                                        <a href="${item.url}" class="search-suggestion-item">
                                            <div>
                                                <strong style="color: var(--text-primary);">${TechnicalTutor.escapeHtml(item.title)}</strong>
                                                ${item.category ? `<small style="color: var(--text-muted); margin-left: 0.5rem;">(${TechnicalTutor.escapeHtml(item.category)})</small>` : ''}
                                            </div>
                                            <span class="badge ${item.type === 'tutorial' ? 'badge-beginner' : (item.type === 'tool' ? 'badge-intermediate' : 'badge-category')}">${item.type}</span>
                                        </a>
                                    `;
                                });
                                searchResults.innerHTML = html;
                            }
                        } catch (e) {
                            console.error('Search suggest error:', e);
                        }
                    }, 200);
                });

                searchInput.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter') {
                        const q = searchInput.value.trim();
                        if (q.length > 0) {
                            window.location.href = `/search.html?q=${encodeURIComponent(q)}`;
                        }
                    }
                });
            }
        },

        // Setup Header Navigation and Mobile Drawer
        initNav: function () {
            // Sticky header scroll shadow
            const header = document.querySelector('.site-header');
            if (header) {
                window.addEventListener('scroll', () => {
                    if (window.scrollY > 20) header.classList.add('scrolled');
                    else header.classList.remove('scrolled');
                }, { passive: true });
            }

            // Mobile toggle
            const toggle = document.querySelector('.mobile-toggle');
            const drawer = document.querySelector('.mobile-menu-drawer');
            if (toggle && drawer) {
                toggle.addEventListener('click', () => {
                    drawer.classList.toggle('open');
                });
            }

            // Close user dropdown on outside click
            document.addEventListener('click', (e) => {
                const userDropdown = document.getElementById('user-dropdown-menu');
                if (userDropdown && !e.target.closest('.user-menu-wrapper')) {
                    userDropdown.classList.remove('show');
                }
            });

            // Highlight Active Nav Link
            const currentPath = window.location.pathname.replace(/^\//, '').split('.')[0] || 'index';
            const links = document.querySelectorAll('.nav-link, .mobile-nav-link');
            links.forEach(link => {
                const linkHref = (link.getAttribute('href') || '').replace(/^\//, '').split('.')[0] || 'index';
                if (linkHref === currentPath) {
                    link.classList.add('active');
                }
            });
        }
    };

    // Backwards compatibility alias
    window.TechForge = window.TechnicalTutor;

    // Auto initialize on DOM Ready
    document.addEventListener('DOMContentLoaded', () => {
        TechnicalTutor.initNav();
        TechnicalTutor.initSearchModal();
        TechnicalTutor.initAuth();
    });
})();
