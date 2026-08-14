<?php
/**
 * TechnicalTutor Global Header Template
 * SEO Meta, Navigation bar, Search Modal, and Accessibility landmarks.
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$currentUser = getCurrentUser();
$currentUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost:8000') . ($_SERVER['REQUEST_URI'] ?? '/');
$activePage = basename($_SERVER['SCRIPT_NAME'], '.php');

// Page metadata defaults
$metaTitle = isset($pageTitle) ? $pageTitle . ' | TechnicalTutor' : 'TechnicalTutor — Learn Technology. Build Skills. Create the Future.';
$metaDesc = isset($pageDescription) ? $pageDescription : APP_DESCRIPTION;
$metaImage = isset($pageImage) ? APP_URL . '/assets/images/' . $pageImage : APP_URL . '/assets/images/technicaltutor-og.svg';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    
    <!-- Primary Meta Tags -->
    <title><?= e($metaTitle) ?></title>
    <meta name="title" content="<?= e($metaTitle) ?>">
    <meta name="description" content="<?= e($metaDesc) ?>">
    <link rel="canonical" href="<?= e($currentUrl) ?>">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="<?= isset($ogType) ? e($ogType) : 'website' ?>">
    <meta property="og:url" content="<?= e($currentUrl) ?>">
    <meta property="og:title" content="<?= e($metaTitle) ?>">
    <meta property="og:description" content="<?= e($metaDesc) ?>">
    <meta property="og:image" content="<?= e($metaImage) ?>">
    <meta property="og:site_name" content="TechnicalTutor">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="<?= e($currentUrl) ?>">
    <meta property="twitter:title" content="<?= e($metaTitle) ?>">
    <meta property="twitter:description" content="<?= e($metaDesc) ?>">
    <meta property="twitter:image" content="<?= e($metaImage) ?>">

    <!-- Fonts & Core Stylesheets -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="/assets/css/style.css?v=<?= APP_VERSION ?>">
    <?php if ($activePage === 'index'): ?>
        <link rel="stylesheet" href="/assets/css/hero.css?v=<?= APP_VERSION ?>">
    <?php endif; ?>
    <?php if ($activePage === 'tutorial'): ?>
        <link rel="stylesheet" href="/assets/css/tutorial.css?v=<?= APP_VERSION ?>">
    <?php endif; ?>
    <?php if (in_array($activePage, ['tools', 'tool'])): ?>
        <link rel="stylesheet" href="/assets/css/tools.css?v=<?= APP_VERSION ?>">
    <?php endif; ?>

    <!-- JSON-LD Structured Data Schema -->
    <?php if (isset($schemaJson)): ?>
        <script type="application/ld+json">
            <?= json_encode($schemaJson, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) ?>
        </script>
    <?php else: ?>
        <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "WebSite",
            "name": "TechnicalTutor",
            "url": "<?= APP_URL ?>",
            "description": "<?= APP_DESCRIPTION ?>",
            "potentialAction": {
                "@type": "SearchAction",
                "target": "<?= APP_URL ?>/search.php?q={search_term_string}",
                "query-input": "required name=search_term_string"
            }
        }
        </script>
    <?php endif; ?>
</head>
<body>
    <!-- Skip to Content Accessibility Landmark -->
    <a href="#main-content" class="skip-to-content">Skip to main content</a>

    <!-- Top Site Navigation Header -->
    <header class="site-header" role="banner">
        <div class="container container-wide">
            <nav class="navbar" aria-label="Main Navigation">
                <!-- Brand Logo -->
                <a href="/index.php" class="brand-logo" aria-label="TechnicalTutor Home">
                    <div class="brand-icon" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="16 18 22 12 16 6"></polyline>
                            <polyline points="8 6 2 12 8 18"></polyline>
                        </svg>
                    </div>
                    <span>Technical<span class="text-gradient">Tutor</span></span>
                </a>

                <!-- Desktop Nav Links -->
                <ul class="nav-menu" role="menubar">
                    <li role="none"><a href="/index.php" class="nav-link <?= $activePage === 'index' ? 'active' : '' ?>" role="menuitem">Home</a></li>
                    <li role="none"><a href="/tutorials.php" class="nav-link <?= in_array($activePage, ['tutorials', 'tutorial']) ? 'active' : '' ?>" role="menuitem">Tutorials</a></li>
                    <li role="none"><a href="/categories.php" class="nav-link <?= in_array($activePage, ['categories', 'category']) ? 'active' : '' ?>" role="menuitem">Categories</a></li>
                    <li role="none"><a href="/practice.php" class="nav-link <?= in_array($activePage, ['practice', 'quiz']) ? 'active' : '' ?>" role="menuitem">Practice</a></li>
                    <li role="none"><a href="/tools.php" class="nav-link <?= in_array($activePage, ['tools', 'tool']) ? 'active' : '' ?>" role="menuitem">Tools</a></li>
                    <li role="none"><a href="/roadmap.php" class="nav-link <?= $activePage === 'roadmap' ? 'active' : '' ?>" role="menuitem">Roadmaps</a></li>
                    <li role="none"><a href="/about.php" class="nav-link <?= $activePage === 'about' ? 'active' : '' ?>" role="menuitem">About</a></li>
                </ul>

                <!-- Nav Right Actions -->
                <div class="nav-actions">
                    <!-- Quick Search Trigger Button -->
                    <button type="button" class="btn-search-trigger search-trigger-btn" aria-label="Search tutorials and resources">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                        <span>Search...</span>
                        <kbd class="search-kbd">Ctrl K</kbd>
                    </button>

                    <!-- Authentication / User State -->
                    <?php if ($currentUser): ?>
                        <div class="user-menu-wrapper">
                            <button type="button" class="user-avatar-btn" id="user-avatar-btn" aria-expanded="false" aria-haspopup="true">
                                <div class="user-avatar-img"><?= strtoupper(substr($currentUser['name'], 0, 1)) ?></div>
                                <span><?= e($currentUser['name']) ?></span>
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
                            </button>
                            <div class="user-dropdown" id="user-dropdown-menu" role="menu">
                                <a href="/dashboard.php" class="dropdown-item" role="menuitem">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                                    <span>My Dashboard</span>
                                </a>
                                <a href="/profile.php" class="dropdown-item" role="menuitem">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                                    <span>Profile Settings</span>
                                </a>
                                <?php if ($currentUser['role'] === 'admin'): ?>
                                    <div class="dropdown-divider"></div>
                                    <a href="/admin/dashboard.php" class="dropdown-item" role="menuitem" style="color: #F87171;">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
                                        <span>Admin Console</span>
                                    </a>
                                <?php endif; ?>
                                <div class="dropdown-divider"></div>
                                <a href="/logout.php" class="dropdown-item" role="menuitem">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                                    <span>Log Out</span>
                                </a>
                            </div>
                        </div>
                    <?php else: ?>
                        <a href="/login.php" class="btn btn-secondary btn-sm">Log In</a>
                        <a href="/register.php" class="btn btn-primary btn-sm">Sign Up</a>
                    <?php endif; ?>

                    <!-- Mobile Menu Hamburger Button -->
                    <button type="button" class="mobile-toggle" id="mobile-menu-toggle" aria-label="Toggle navigation menu" aria-expanded="false">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
                    </button>
                </div>
            </nav>
        </div>

        <!-- Mobile Drawer Navigation -->
        <div class="mobile-menu-drawer" id="mobile-drawer" aria-label="Mobile Navigation Menu">
            <a href="/index.php" class="mobile-nav-link <?= $activePage === 'index' ? 'active' : '' ?>">Home</a>
            <a href="/tutorials.php" class="mobile-nav-link <?= in_array($activePage, ['tutorials', 'tutorial']) ? 'active' : '' ?>">Tutorials</a>
            <a href="/categories.php" class="mobile-nav-link <?= in_array($activePage, ['categories', 'category']) ? 'active' : '' ?>">Categories</a>
            <a href="/practice.php" class="mobile-nav-link <?= in_array($activePage, ['practice', 'quiz']) ? 'active' : '' ?>">Practice & Quizzes</a>
            <a href="/tools.php" class="mobile-nav-link <?= in_array($activePage, ['tools', 'tool']) ? 'active' : '' ?>">Developer Tools</a>
            <a href="/roadmap.php" class="mobile-nav-link <?= $activePage === 'roadmap' ? 'active' : '' ?>">Roadmaps</a>
            <a href="/about.php" class="mobile-nav-link <?= $activePage === 'about' ? 'active' : '' ?>">About & Transparency</a>
            <a href="/contact.php" class="mobile-nav-link <?= $activePage === 'contact' ? 'active' : '' ?>">Contact Support</a>
            <div style="margin-top: 1rem; display: flex; flex-direction: column; gap: 0.75rem;">
                <?php if ($currentUser): ?>
                    <a href="/dashboard.php" class="btn btn-primary" style="width: 100%;">My Dashboard</a>
                    <a href="/logout.php" class="btn btn-secondary" style="width: 100%;">Log Out</a>
                <?php else: ?>
                    <a href="/login.php" class="btn btn-secondary" style="width: 100%;">Log In</a>
                    <a href="/register.php" class="btn btn-primary" style="width: 100%;">Create Free Account</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <!-- Global Live Search Modal -->
    <div class="search-modal-backdrop" id="search-modal" role="dialog" aria-modal="true" aria-label="Search tech tutorials and tools">
        <div class="search-modal-content">
            <div class="search-input-wrapper">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--accent-cyan)" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                <input type="text" id="global-search-input" placeholder="Search tutorials, topics, or developer tools..." autocomplete="off">
                <button type="button" id="search-modal-close" aria-label="Close search modal" style="background: transparent; border: none; color: var(--text-muted); cursor: pointer; padding: 4px;">
                    <kbd class="search-kbd">ESC</kbd>
                </button>
            </div>
            <div class="search-results-area" id="search-modal-results">
                <p class="text-muted text-center" style="padding: 1.5rem 0;">Type to search tutorials, categories, and developer tools...</p>
            </div>
        </div>
    </div>

    <!-- Main Content Shell -->
    <main id="main-content" class="main-layout" role="main">
