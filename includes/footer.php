<?php
/**
 * TechnicalTutor Global Footer Template
 * Categorized links, transparent educational demo disclosures, live platform metrics, and scripts.
 */

declare(strict_types=1);

$stats = getPlatformStats();
$activePage = basename($_SERVER['SCRIPT_NAME'], '.php');
?>
    </main>

    <!-- Global Footer -->
    <footer class="site-footer" role="contentinfo">
        <div class="container">
            <!-- Transparent Project Disclaimer Notice -->
            <div class="footer-disclaimer-card">
                <div class="footer-disclaimer-icon" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
                </div>
                <p class="footer-disclaimer-text">
                    <strong>Educational Demo Notice:</strong> TechnicalTutor is an open educational demonstration platform built to demonstrate production-grade PHP 8, MySQL, accessible CSS, and modern web architecture. All tutorials and developer tools are fully functional and provided freely for learning.
                </p>
            </div>

            <!-- Footer Columns Grid -->
            <div class="footer-grid">
                <!-- Brand Info -->
                <div class="footer-brand">
                    <a href="/index.php" class="brand-logo" aria-label="TechnicalTutor Home">
                        <div class="brand-icon" aria-hidden="true">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M16 16L9 24L16 32" stroke="#FFFFFF" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M32 16L39 24L32 32" stroke="#FFFFFF" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/><polygon points="24,14 30,17.5 24,21 18,17.5" fill="#FFFFFF"/><path d="M20 20.5V24C20 26.2 24 27.5 24 27.5C24 27.5 28 26.2 28 24V20.5" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round"/><circle cx="24" cy="33" r="2.5" fill="#38BDF8"/></svg>
                        </div>
                        <span>Technical<span class="text-gradient">Tutor</span></span>
                    </a>
                    <p><?= e(APP_TAGLINE) ?></p>
                    <p style="font-size: 0.82rem; color: var(--text-muted);">
                        Real Database Counts: <strong><?= $stats['tutorials'] ?></strong> tutorials, <strong><?= $stats['categories'] ?></strong> learning paths, and <strong><?= $stats['tools'] ?></strong> developer tools available.
                    </p>
                </div>

                <!-- Explore Pillar -->
                <div class="footer-col">
                    <h4>Explore</h4>
                    <ul class="footer-links">
                        <li><a href="/tutorials.php">Browse Tutorials</a></li>
                        <li><a href="/categories.php">Topic Categories</a></li>
                        <li><a href="/practice.php">Interactive Quizzes</a></li>
                        <li><a href="/tools.php">Developer Tools</a></li>
                        <li><a href="/roadmap.php">Career Roadmaps</a></li>
                    </ul>
                </div>

                <!-- Categories Pillar -->
                <div class="footer-col">
                    <h4>Topics</h4>
                    <ul class="footer-links">
                        <li><a href="/category.php?slug=html">HTML5 & A11y</a></li>
                        <li><a href="/category.php?slug=css">CSS Layout & Grid</a></li>
                        <li><a href="/category.php?slug=javascript">Modern JavaScript</a></li>
                        <li><a href="/category.php?slug=php">PHP 8 & PDO</a></li>
                        <li><a href="/category.php?slug=mysql">MySQL & Relational</a></li>
                    </ul>
                </div>

                <!-- About & Support -->
                <div class="footer-col">
                    <h4>Platform</h4>
                    <ul class="footer-links">
                        <li><a href="/about.php">About Project</a></li>
                        <li><a href="/contact.php">Contact & Feedback</a></li>
                        <li><a href="/sitemap.xml">XML Sitemap</a></li>
                        <li><a href="/admin/login.php">Admin Portal</a></li>
                    </ul>
                </div>

                <!-- Legal Disclosures -->
                <div class="footer-col">
                    <h4>Legal</h4>
                    <ul class="footer-links">
                        <li><a href="/privacy-policy.php">Privacy Policy</a></li>
                        <li><a href="/terms.php">Terms of Service</a></li>
                        <li><a href="/cookie-policy.php">Cookie Policy</a></li>
                    </ul>
                </div>
            </div>

            <!-- Footer Bottom Bar -->
            <div class="footer-bottom">
                <div>
                    &copy; <?= date('Y') ?> TechnicalTutor Platform. All educational tutorials are free and open-access.
                </div>
                <div style="display: flex; gap: 1.5rem; align-items: center;">
                    <a href="/privacy-policy.php">Privacy</a>
                    <a href="/terms.php">Terms</a>
                    <a href="/cookie-policy.php">Cookies</a>
                    <a href="/sitemap.xml">Sitemap</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Global Core Scripts -->
    <script src="/assets/js/main.js?v=<?= APP_VERSION ?>"></script>
    <?php if ($activePage === 'index'): ?>
        <script src="/assets/js/hero-terminal.js?v=<?= APP_VERSION ?>"></script>
    <?php endif; ?>
    <?php if ($activePage === 'tutorial'): ?>
        <script src="/assets/js/tutorial.js?v=<?= APP_VERSION ?>"></script>
    <?php endif; ?>
    <?php if (in_array($activePage, ['tools', 'tool'])): ?>
        <script src="/assets/js/tools.js?v=<?= APP_VERSION ?>"></script>
    <?php endif; ?>
    <?php if ($activePage === 'quiz'): ?>
        <script src="/assets/js/quiz.js?v=<?= APP_VERSION ?>"></script>
    <?php endif; ?>
</body>
</html>
