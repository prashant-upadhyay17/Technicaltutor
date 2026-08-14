/**
 * TechnicalTutor Admin Panel JavaScript Engine
 * Handles admin session checks, data binding, and CRUD operations.
 */

(function () {
    'use strict';

    window.AdminApp = {
        // Resolve API URL (handles both port 8000 and Live Server 5500/3000 cross-port dev)
        apiUrl: function (path) {
            if (window.TechnicalTutor && window.TechnicalTutor.apiUrl) {
                return window.TechnicalTutor.apiUrl(path);
            }
            const cleanPath = path.startsWith('/') ? path : '/' + path;
            if (window.location.protocol === 'file:' || (window.location.port && window.location.port !== '8000' && window.location.port !== '80' && window.location.port !== '443')) {
                return `http://127.0.0.1:8000${cleanPath}`;
            }
            return cleanPath;
        },

        checkAuth: async function () {
            try {
                const url = AdminApp.apiUrl('/api/auth.php?action=me');
                const res = await fetch(url, {
                    credentials: 'include'
                });

                if (res.ok) {
                    const data = await res.json();
                    if (!data.logged_in || !data.is_admin) {
                        console.warn('User not authenticated as administrator. Redirecting to login...');
                        window.location.href = '/admin/login.html';
                        return false;
                    }
                    // Populate user info in topbar
                    const nameEl = document.getElementById('admin-user-name');
                    if (nameEl && data.user) nameEl.textContent = data.user.name;
                    return true;
                } else {
                    console.warn('Auth check non-200 status. Redirecting to login...');
                    window.location.href = '/admin/login.html';
                    return false;
                }
            } catch (e) {
                console.error('Admin auth check connection error:', e);
                window.location.href = '/admin/login.html';
                return false;
            }
        },

        initLogout: function () {
            const btn = document.getElementById('btn-admin-logout');
            if (btn) {
                btn.addEventListener('click', async (e) => {
                    e.preventDefault();
                    await fetch(AdminApp.apiUrl('/api/auth.php?action=logout'), {
                        credentials: 'include'
                    });
                    window.location.href = '/admin/login.html?logged_out=1';
                });
            }
        },

        highlightNav: function () {
            const currentPath = window.location.pathname.replace(/^\/admin\//, '').split('.')[0] || 'index';
            const links = document.querySelectorAll('.admin-nav a');
            links.forEach(link => {
                const href = (link.getAttribute('href') || '').replace(/^\/admin\//, '').split('.')[0] || 'index';
                if (href === currentPath) {
                    link.classList.add('active');
                }
            });
        }
    };

    document.addEventListener('DOMContentLoaded', () => {
        AdminApp.highlightNav();
        AdminApp.initLogout();
    });
})();
