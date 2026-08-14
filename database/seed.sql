-- =======================================================
-- TechnicalTutor Seed Data
-- =======================================================

USE `techforge`;

-- 1. Insert Initial Users
INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `avatar`, `bio`, `github_username`, `is_active`) VALUES
(1, 'TechnicalTutor Administrator', 'admin@technicaltutor.com', '$2y$10$w7M2x1Y3tPcZzD4bleJL5u6oulyZVn5H6cmP6s2OH2z7FI0N9AusO', 'admin', 'admin-avatar.svg', 'Lead architect and technical editor at TechnicalTutor. Passionate about web standards and accessible education.', 'technicaltutor-admin', 1),
(2, 'Alex Rivers', 'demo@technicaltutor.com', '$2y$10$xKYCcmSHEi0uUrW3XR.D2u4B4mxmSUAm1aejpC9DYKPaAao8jhF3m', 'student', 'student-avatar.svg', 'Aspiring full-stack developer learning modern web technologies and building hands-on projects.', 'alexrivers-dev', 1)
ON DUPLICATE KEY UPDATE `name`=VALUES(`name`);

-- 2. Insert Categories
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `icon`, `color_accent`, `display_order`) VALUES
(1, 'HTML', 'html', 'The foundational markup language that structures content across the World Wide Web, from semantic layout to accessibility.', 'code', '#F97316', 1),
(2, 'CSS', 'css', 'Modern styling techniques, responsive layout architectures with Flexbox and Grid, dynamic animations, and design tokens.', 'palette', '#06B6D4', 2),
(3, 'JavaScript', 'javascript', 'The core scripting engine of the web. Asynchronous programming, DOM manipulation, functional patterns, and browser APIs.', 'terminal', '#EAB308', 3),
(4, 'PHP', 'php', 'Server-side programming, robust session architectures, PDO database interactions, and secure backend APIs.', 'server', '#8B5CF6', 4),
(5, 'MySQL', 'mysql', 'Relational database management, relational algebra, SQL optimization, query indexing, and data normalization.', 'database', '#3B82F6', 5),
(6, 'Git & GitHub', 'git-github', 'Version control fundamentals, distributed branching models, merge conflict resolution, and pull request workflows.', 'git-branch', '#EC4899', 6),
(7, 'Web Development', 'web-development', 'End-to-end full stack concepts, architectural patterns, RESTful APIs, and performance optimization.', 'globe', '#10B981', 7),
(8, 'Cybersecurity Basics', 'cybersecurity-basics', 'Web security fundamentals: preventing SQL Injection, XSS, CSRF, secure headers, and encryption standards.', 'shield', '#EF4444', 8)
ON DUPLICATE KEY UPDATE `name`=VALUES(`name`);

-- 3. Insert Tags
INSERT INTO `tags` (`id`, `name`, `slug`) VALUES
(1, 'Semantic HTML', 'semantic-html'),
(2, 'Accessibility', 'accessibility'),
(3, 'Flexbox', 'flexbox'),
(4, 'CSS Grid', 'css-grid'),
(5, 'Responsive Design', 'responsive-design'),
(6, 'Animations', 'animations'),
(7, 'Async/Await', 'async-await'),
(8, 'Fetch API', 'fetch-api'),
(9, 'DOM', 'dom'),
(10, 'PDO', 'pdo'),
(11, 'Security', 'security'),
(12, 'SQL Queries', 'sql-queries'),
(13, 'JOINs', 'joins'),
(14, 'Database Design', 'database-design'),
(15, 'Indexing', 'indexing'),
(16, 'Git Branching', 'git-branching'),
(17, 'Form Handling', 'form-handling'),
(18, 'Clean Code', 'clean-code')
ON DUPLICATE KEY UPDATE `name`=VALUES(`name`);

-- 4. Insert Comprehensive Tutorials (with properly escaped single quotes)
INSERT INTO `tutorials` (`id`, `category_id`, `title`, `slug`, `description`, `content`, `difficulty`, `reading_time`, `author`, `image`, `is_featured`, `is_published`, `views`) VALUES
(
    1,
    1,
    'Semantic HTML5: Building Meaningful Web Documents',
    'semantic-html5-building-meaningful-web-documents',
    'Master the semantic elements of HTML5 to improve document structure, search engine indexing, and screen reader accessibility.',
    '## Introduction to Semantic HTML\n\nSemantic HTML refers to using HTML elements that clearly convey their meaning and purpose to both the browser and the developer. Unlike generic container elements like `<div>` or `<span>`, semantic tags describe the type of content they contain.\n\n### Why Does Semantics Matter?\n\n1. **Accessibility (a11y)**: Screen readers and assistive technologies use semantic landmarks to provide page outlines and shortcut navigation to visually impaired users.\n2. **SEO Optimization**: Search engine crawlers (Googlebot, Bingbot) leverage semantic tags to understand the hierarchy and importance of your content.\n3. **Maintainability**: Clean, semantic markup makes codebases self-documenting and easier for engineering teams to collaborate on.\n\n---\n\n## Core Document Structure Elements\n\nHTML5 introduces clear structural landmarks that should replace generic wrapper divs:\n\n```html\n<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n    <meta charset=\"UTF-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n    <title>Semantic Page Architecture - TechnicalTutor</title>\n</head>\n<body>\n    <!-- Global Header -->\n    <header class=\"site-header\">\n        <nav aria-label=\"Main Navigation\">\n            <a href=\"/\" class=\"brand-logo\">TechnicalTutor</a>\n            <ul>\n                <li><a href=\"/tutorials.php\">Tutorials</a></li>\n                <li><a href=\"/practice.php\">Practice</a></li>\n            </ul>\n        </nav>\n    </header>\n\n    <!-- Main Content Landmark -->\n    <main id=\"main-content\">\n        <article class=\"tutorial-post\">\n            <header>\n                <h1>Understanding Semantic HTML</h1>\n                <p class=\"meta\">Published on <time datetime=\"2026-03-15\">March 15, 2026</time></p>\n            </header>\n            \n            <section>\n                <h2>The Role of Section vs Article</h2>\n                <p>An article represents a self-contained piece of content, while a section represents a thematic grouping.</p>\n            </section>\n        </article>\n    </main>\n\n    <!-- Global Footer -->\n    <footer class=\"site-footer\">\n        <p>&copy; 2026 TechnicalTutor. Educational Project.</p>\n    </footer>\n</body>\n</html>\n```\n\n### `<header>`, `<nav>`, `<main>`, and `<footer>`\n\n- `<header>`: Contains introductory content, site branding, or page titles. Can be used for the entire page or within an `<article>`.\n- `<nav>`: Dedicated for major navigational blocks. Not every group of links needs `<nav>`, only primary or secondary navigation hierarchies.\n- `<main>`: Represents the dominant content of the `<body>`. There should only be one visible `<main>` landmark per document.\n- `<footer>`: Contains author information, copyright, legal disclosures, and related links.\n\n---\n\n## `<article>` vs `<section>` vs `<aside>`\n\nOne of the most frequent points of confusion in modern frontend engineering is distinguishing between these three containers:\n\n| Element | Primary Purpose | Real-World Example |\n| :--- | :--- | :--- |\n| `<article>` | Independent, distributable content block | Blog post, news item, forum thread, product card |\n| `<section>` | Thematic grouping of content with a heading | \"Features\", \"Pricing Table\", \"FAQ\" chapter |\n| `<aside>` | Content tangentially related to main flow | Related links sidebar, author bio callout, glossary |\n\n> [!NOTE]\n> Always provide a heading (`<h1>` - `<h6>`) inside each `<section>` to maintain a logical document outline for assistive devices.\n\n---\n\n## Best Practices and Accessibility Checkpoints\n\n- **Never use `<section>` purely for CSS styling**: Use a `<div>` when no semantic meaning is intended.\n- **Use `<time>` for dates**: Always provide machine-readable ISO-8601 strings in the `datetime` attribute: `<time datetime=\"2026-08-14\">Today</time>`.\n- **Use `<figure>` and `<figcaption>`**: Bind images and diagrams directly to their captions.\n\nBy committing to semantic markup, your web pages achieve superior SEO ranking, pristine accessibility scores, and clean architectural maintainability.',
    'Beginner',
    8,
    'TechnicalTutor Editorial',
    'html-semantic.svg',
    1,
    1,
    342
),
(
    2,
    1,
    'Mastering Accessible HTML Forms and Client-Side Validation',
    'mastering-accessible-html-forms-and-validation',
    'Learn how to create robust, accessible HTML forms with proper labels, ARIA states, and native HTML5 validation constraints.',
    '## The Anatomy of an Accessible Form\n\nForms are the primary interactive mechanism through which users communicate data to your web applications. Creating accessible, intuitive forms requires rigorous adherence to HTML standards and WCAG guidelines.\n\n---\n\n## Explicit Labeling and Input Binding\n\nEvery form input MUST have an associated `<label>`. Never rely on `placeholder` attributes alone as replacements for labels, as placeholders disappear once typing begins and often fail color contrast requirements.\n\n```html\n<!-- Explicit binding via \"for\" and \"id\" -->\n<div class=\"form-group\">\n    <label for=\"user-email\" class=\"form-label\">\n        Email Address <span class=\"required\" aria-hidden=\"true\">*</span>\n    </label>\n    <input \n        type=\"email\" \n        id=\"user-email\" \n        name=\"email\" \n        class=\"form-control\"\n        required \n        autocomplete=\"email\"\n        aria-describedby=\"email-help\"\n        placeholder=\"alex@example.com\"\n    >\n    <small id=\"email-help\" class=\"form-hint\">We will never share your email address.</small>\n</div>\n```\n\n---\n\n## Native HTML5 Form Validation Constraints\n\nHTML5 provides native validation without requiring immediate JavaScript overhead:\n\n- `required`: Ensures the field cannot be submitted blank.\n- `type=\"email\"` / `type=\"url\"` / `type=\"number\"`: Enforces structural data format.\n- `minlength` / `maxlength`: Defines allowable character boundaries.\n- `pattern=\"[A-Za-z0-9]{6,}\"`: Enforces RegEx criteria (e.g. alphanumeric strings).\n\n```html\n<form action=\"/register.php\" method=\"POST\" class=\"auth-form\" novalidate>\n    <fieldset>\n        <legend>Account Credentials</legend>\n\n        <div class=\"field\">\n            <label for=\"pwd\">Password (min 8 characters):</label>\n            <input \n                type=\"password\" \n                id=\"pwd\" \n                name=\"password\" \n                minlength=\"8\" \n                required \n                aria-required=\"true\"\n            >\n        </div>\n    </fieldset>\n\n    <button type=\"submit\" class=\"btn btn-primary\">Create Account</button>\n</form>\n```\n\n> [!TIP]\n> Use `novalidate` on the `<form>` element if you intend to implement custom JavaScript validation feedback UI while still relying on the browser ValidityState API (`input.checkValidity()`).\n\n---\n\n## Grouping Related Inputs with `<fieldset>` and `<legend>`\n\nWhen dealing with radio button groups, checkbox clusters, or multi-part address inputs, always encapsulate them within a `<fieldset>`:\n\n```html\n<fieldset>\n    <legend>Preferred Notification Method</legend>\n    <label>\n        <input type=\"radio\" name=\"notify\" value=\"email\" checked> Email\n    </label>\n    <label>\n        <input type=\"radio\" name=\"notify\" value=\"sms\"> SMS\n    </label>\n</fieldset>\n```',
    'Beginner',
    6,
    'TechnicalTutor Editorial',
    'html-forms.svg',
    0,
    1,
    215
),
(
    3,
    2,
    'Modern CSS Flexbox: The Complete Visual and Practical Guide',
    'modern-css-flexbox-complete-guide',
    'Understand flex containers, main vs cross axes, flex-grow, flex-shrink, and flex-basis with real-world layout recipes.',
    '## The Philosophy of CSS Flexible Box Layout\n\nCSS Flexbox (Flexible Box Layout) is a one-dimensional layout model designed to distribute space along a single axis (either horizontally in a row or vertically in a column) and align items efficiently within a container.\n\n---\n\n## Container Properties (The Flex Parent)\n\nTo establish a flex context, apply `display: flex` or `display: inline-flex` to the parent container element:\n\n```css\n.flex-container {\n    display: flex;\n    flex-direction: row; /* row | row-reverse | column | column-reverse */\n    flex-wrap: wrap;       /* nowrap | wrap | wrap-reverse */\n    justify-content: space-between; /* flex-start | flex-end | center | space-between | space-around | space-evenly */\n    align-items: center;   /* stretch | flex-start | flex-end | center | baseline */\n    gap: 1.5rem;          /* Modern gutter spacing between children */\n}\n```\n\n### Understanding Axes\n\n1. **Main Axis**: Defined by `flex-direction`. If `row`, main axis is horizontal (left-to-right in LTR). `justify-content` controls alignment on this axis.\n2. **Cross Axis**: Perpendicular to the main axis. If main axis is horizontal, cross axis is vertical. `align-items` controls alignment on this axis.\n\n---\n\n## Item Properties (The Flex Children)\n\nFlex items have three powerful sizing properties commonly written using the shorthand `flex: grow shrink basis`:\n\n```css\n.flex-item {\n    /* flex: <flex-grow> <flex-shrink> <flex-basis> */\n    flex: 1 1 300px;\n}\n```\n\n- **`flex-grow: 1`**: Specifies how much the item will grow relative to the rest of the flex items when positive free space is available.\n- **`flex-shrink: 1`**: Dictates how the item shrinks when space is insufficient.\n- **`flex-basis: 300px`**: The default initial size of the item before remaining space is distributed.\n\n---\n\n## Real-World Recipe: Responsive Card Navbar\n\n```html\n<header class=\"navbar\">\n    <div class=\"logo\">TechnicalTutor</div>\n    <nav class=\"nav-links\">\n        <a href=\"#tutorials\">Tutorials</a>\n        <a href=\"#roadmaps\">Roadmaps</a>\n        <a href=\"#tools\">Tools</a>\n    </nav>\n    <div class=\"nav-actions\">\n        <button class=\"btn btn-secondary\">Sign In</button>\n        <button class=\"btn btn-primary\">Join Free</button>\n    </div>\n</header>\n```\n\n```css\n.navbar {\n    display: flex;\n    justify-content: space-between;\n    align-items: center;\n    padding: 1rem 2rem;\n    background: rgba(18, 24, 41, 0.85);\n    backdrop-filter: blur(12px);\n}\n\n.nav-links {\n    display: flex;\n    gap: 2rem;\n    align-items: center;\n}\n\n.nav-actions {\n    display: flex;\n    gap: 1rem;\n    align-items: center;\n}\n```',
    'Beginner',
    9,
    'TechnicalTutor Editorial',
    'css-flexbox.svg',
    1,
    1,
    490
),
(
    4,
    2,
    'Mastering CSS Grid: Two-Dimensional Layouts and Responsive Templates',
    'mastering-css-grid-two-dimensional-layouts',
    'Learn how to create complex, responsive website grid layouts using grid-template-areas, repeat(), minmax(), and auto-fit.',
    '## Introduction to CSS Grid\n\nUnlike Flexbox, which operates in one dimension at a time, CSS Grid is a true two-dimensional layout system. It enables developers to design complex layouts by defining columns and rows simultaneously.\n\n---\n\n## The Core Grid Container\n\n```css\n.grid-container {\n    display: grid;\n    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));\n    gap: 1.5rem;\n}\n```\n\n### The Magic of `repeat(auto-fit, minmax(...))`\n\nThis single CSS rule eliminates the need for media queries when building responsive card grids:\n- `auto-fit`: Dynamically computes how many columns can fit within the container viewport.\n- `minmax(280px, 1fr)`: Guarantees each column is at least `280px` wide, but expands up to a flexible fraction (`1fr`) to fill leftover space.\n\n---\n\n## Template Areas for Full Application Layouts\n\n```css\n.app-shell {\n    display: grid;\n    grid-template-columns: 260px 1fr 300px;\n    grid-template-rows: 70px 1fr 60px;\n    grid-template-areas:\n        \"header  header  header\"\n        \"sidebar main    details\"\n        \"footer  footer  footer\";\n    min-height: 100vh;\n}\n\n.site-header { grid-area: header; }\n.site-sidebar { grid-area: sidebar; }\n.site-main { grid-area: main; }\n.site-details { grid-area: details; }\n.site-footer { grid-area: footer; }\n```',
    'Intermediate',
    10,
    'TechnicalTutor Editorial',
    'css-grid.svg',
    1,
    1,
    512
),
(
    5,
    3,
    'JavaScript Async/Await and Promises: A Practical Guide',
    'javascript-async-await-and-promises-practical-guide',
    'Understand the JavaScript event loop, asynchronous execution, Promise states, error handling with try/catch, and Promise.all.',
    '## Asynchronous Programming in Modern JavaScript\n\nJavaScript is single-threaded, meaning it executes one task at a time on its main execution stack. To handle long-running operations like network requests, database queries, and file reads without freezing the browser UI, JavaScript uses an asynchronous event loop architecture.\n\n---\n\n## Understanding Promises\n\nA `Promise` represents an eventual completion or failure of an asynchronous operation and its resulting value.\n\n```javascript\n// Constructing a standard Promise\nfunction fetchUserProfile(userId) {\n    return new Promise((resolve, reject) => {\n        if (!userId) {\n            reject(new Error(\"Invalid user ID provided\"));\n            return;\n        }\n\n        setTimeout(() => {\n            resolve({\n                id: userId,\n                username: \"alex_coder\",\n                skills: [\"HTML\", \"CSS\", \"JS\", \"PHP\"]\n            });\n        }, 800);\n    });\n}\n```\n\n---\n\n## Transitioning to Async / Await\n\n```javascript\nasync function loadUserData(userId) {\n    try {\n        console.log(\"Fetching profile...\");\n        const response = await fetch(`/api/user.php?id=${encodeURIComponent(userId)}`);\n        \n        if (!response.ok) {\n            throw new Error(`HTTP error! Status: ${response.status}`);\n        }\n\n        const data = await response.json();\n        console.log(\"User data retrieved:\", data);\n        return data;\n    } catch (error) {\n        console.error(\"Failed to load user profile:\", error.message);\n    }\n}\n```',
    'Intermediate',
    11,
    'TechnicalTutor Editorial',
    'js-async.svg',
    1,
    1,
    630
),
(
    6,
    3,
    'DOM Manipulation and Modern Event Handling in Vanilla JS',
    'dom-manipulation-and-modern-event-handling',
    'Learn how to query elements efficiently, manipulate CSS classes, handle events with delegation, and avoid memory leaks.',
    '## The Document Object Model (DOM)\n\nThe DOM is an object-oriented representation of the web page, allowing scripting languages like JavaScript to dynamically modify document structure, style, and content.\n\n---\n\n## Event Delegation: The High-Performance Pattern\n\n```javascript\nconst tutorialList = document.querySelector(\"#tutorial-grid\");\n\ntutorialList.addEventListener(\"click\", (event) => {\n    const bookmarkBtn = event.target.closest(\".btn-bookmark\");\n    if (bookmarkBtn) {\n        event.preventDefault();\n        const tutorialId = bookmarkBtn.dataset.id;\n        toggleBookmark(tutorialId, bookmarkBtn);\n    }\n});\n```',
    'Beginner',
    8,
    'TechnicalTutor Editorial',
    'js-dom.svg',
    0,
    1,
    380
),
(
    7,
    4,
    'PHP 8+ Fundamentals: Types, Match Expressions, and Modern Syntax',
    'php-8-fundamentals-modern-syntax',
    'Explore modern PHP 8 features including named arguments, constructor promotion, union types, match expressions, and nullsafe operators.',
    '## The Renaissance of Modern PHP\n\nPHP 8+ represents a massive leap forward in server-side web development. With strict type systems, Just-In-Time (JIT) compilation, and expressive syntax additions, PHP powers modern, secure, high-performance backends.\n\n---\n\n## Constructor Property Promotion\n\n```php\n<?php\ndeclare(strict_types=1);\n\nclass Tutorial {\n    public function __construct(\n        public int $id,\n        public string $title,\n        public string $slug,\n        public string $difficulty = \"Beginner\",\n        public int $readingTimeMinutes = 5,\n        public bool $isFeatured = false\n    ) {}\n}\n```',
    'Intermediate',
    9,
    'TechnicalTutor Editorial',
    'php-fundamentals.svg',
    1,
    1,
    420
),
(
    8,
    4,
    'Secure Database Operations in PHP using PDO and Prepared Statements',
    'secure-database-operations-php-pdo',
    'Master PHP Data Objects (PDO), parameterized queries, SQL injection prevention, transaction handling, and singleton connections.',
    '## Why PDO (PHP Data Objects)?\n\nPDO provides a unified data-access abstraction layer across multiple database management systems (MySQL, PostgreSQL, SQLite). Crucially, PDO supports parameterized prepared statements, providing ironclad protection against SQL injection vulnerabilities.\n\n---\n\n## Prepared Statements with PDO\n\n```php\n<?php\n$pdo = Database::getConnection();\n\n$sql = \"SELECT id, title, slug FROM tutorials WHERE category_id = :cat_id AND is_published = 1\";\n$stmt = $pdo->prepare($sql);\n$stmt->execute([\':cat_id\' => 1]);\n$results = $stmt->fetchAll();\n```',
    'Intermediate',
    12,
    'TechnicalTutor Editorial',
    'php-pdo.svg',
    1,
    1,
    580
),
(
    9,
    5,
    'SQL Query Fundamentals: SELECT, WHERE, Aggregations, and Grouping',
    'sql-query-fundamentals-select-where-group-by',
    'Master relational database queries: filtering with logical operators, aggregate functions (COUNT, SUM, AVG), GROUP BY, and HAVING.',
    '## Core SQL Query Operations\n\nSQL is the universal language for interacting with relational databases.\n\n```sql\nSELECT \n    c.name AS category_name,\n    COUNT(t.id) AS tutorial_count,\n    AVG(t.reading_time) AS avg_reading_time\nFROM categories c\nLEFT JOIN tutorials t ON c.id = t.category_id\nGROUP BY c.name\nHAVING COUNT(t.id) > 0\nORDER BY tutorial_count DESC;\n```',
    'Beginner',
    8,
    'TechnicalTutor Editorial',
    'mysql-queries.svg',
    1,
    1,
    395
),
(
    10,
    5,
    'Mastering SQL JOINs: INNER, LEFT, RIGHT, and Outer Joins',
    'mastering-sql-joins-inner-left-right',
    'Visual guide and practical queries explaining how to combine multiple tables using primary and foreign key relationships.',
    '## Understanding Relational JOINs\n\nRelational schemas separate data to eliminate duplication. Joins combine them back when querying.\n\n```sql\nSELECT \n    u.name, \n    t.title, \n    b.created_at \nFROM bookmarks b\nJOIN users u ON b.user_id = u.id\nJOIN tutorials t ON b.tutorial_id = t.id;\n```',
    'Intermediate',
    9,
    'TechnicalTutor Editorial',
    'mysql-joins.svg',
    0,
    1,
    310
),
(
    11,
    6,
    'Git Essentials: Branching, Rebasing, and Collaborative Workflows',
    'git-essentials-branching-rebasing-workflows',
    'Learn Git version control from scratch: staging, commits, feature branching, merge strategies, rebasing, and resolving conflicts.',
    '## Git Command Reference\n\n```bash\n# Staging and committing\ngit add .\ngit commit -m \"feat: add interactive developer tools suite\"\n\n# Branching and switching\ngit switch -c feature/color-converter\n```',
    'Beginner',
    7,
    'TechnicalTutor Editorial',
    'git-basics.svg',
    1,
    1,
    440
),
(
    12,
    8,
    'Web Security Fundamentals: Defending Against SQLi, XSS, and CSRF',
    'web-security-fundamentals-sqli-xss-csrf',
    'Practical security guide for web developers: input sanitization, output encoding, CSRF tokens, secure session cookies, and CSP headers.',
    '## Web Security Essentials\n\nPrevent common vulnerabilities through defensive coding.\n\n```php\n<?php\n// Context-aware escaping\nfunction e(?string $v): string {\n    return htmlspecialchars($v ?? \'\', ENT_QUOTES | ENT_SUBSTITUTE, \'UTF-8\');\n}\n```',
    'Intermediate',
    10,
    'TechnicalTutor Editorial',
    'security-basics.svg',
    1,
    1,
    610
)
ON DUPLICATE KEY UPDATE `title`=VALUES(`title`);

-- 5. Attach Tags to Tutorials
INSERT INTO `tutorial_tags` (`tutorial_id`, `tag_id`) VALUES
(1, 1), (1, 2),
(2, 2), (2, 17),
(3, 3), (3, 5),
(4, 4), (4, 5),
(5, 7), (5, 8),
(6, 9), (6, 18),
(7, 18),
(8, 10), (8, 11),
(9, 12),
(10, 13), (10, 14),
(11, 16),
(12, 11), (12, 18)
ON DUPLICATE KEY UPDATE `tag_id`=VALUES(`tag_id`);

-- 6. Insert Quizzes
INSERT INTO `quizzes` (`id`, `category_id`, `title`, `slug`, `description`, `difficulty`, `time_limit_mins`) VALUES
(1, 1, 'HTML5 & Accessibility Fundamentals Quiz', 'html5-accessibility-quiz', 'Test your knowledge of semantic HTML tags, document structure, forms, and WCAG accessibility guidelines.', 'Beginner', 10),
(2, 2, 'CSS Flexbox & Grid Master Quiz', 'css-flexbox-grid-quiz', 'Challenge yourself with questions covering CSS axis alignment, flex properties, grid template areas, and responsive units.', 'Intermediate', 10),
(3, 3, 'JavaScript Asynchronous & DOM Quiz', 'javascript-async-dom-quiz', 'Evaluate your understanding of Promises, async/await, event delegation, closures, and modern ES6+ features.', 'Intermediate', 12),
(4, 4, 'PHP 8 & PDO Security Quiz', 'php-8-pdo-security-quiz', 'Test your expertise on modern PHP 8 type systems, PDO prepared statements, sessions, and security defenses.', 'Intermediate', 10),
(5, 5, 'SQL Queries & Relational JOINs Quiz', 'sql-queries-joins-quiz', 'Assess your skills in SELECT filtering, aggregate functions, GROUP BY, HAVING, and relational JOIN types.', 'Beginner', 10)
ON DUPLICATE KEY UPDATE `title`=VALUES(`title`);

-- 7. Insert Quiz Questions & Options
-- Quiz 1: HTML5
INSERT INTO `questions` (`id`, `quiz_id`, `question_text`, `code_snippet`, `explanation`, `order_num`) VALUES
(1, 1, 'Which HTML5 element represents an independent, self-contained piece of content that could theoretically be syndicated?', NULL, '<article> represents an independent piece of content such as a blog post or news item, whereas <section> is a generic thematic grouping.', 1),
(2, 1, 'What is the correct way to make an input field explicitly required in HTML5 without JavaScript?', '<input type="text" name="username" ... >', 'The native HTML5 `required` boolean attribute enforces non-empty input upon form submission.', 2),
(3, 1, 'Which attribute should you use on an <input> to bind it to a descriptive assistive helper text element?', NULL, '`aria-describedby` links an input field to the ID of an element containing instructional or helper text for screen readers.', 3);

INSERT INTO `quiz_options` (`question_id`, `option_text`, `is_correct`) VALUES
(1, '<section>', 0),
(1, '<article>', 1),
(1, '<aside>', 0),
(1, '<div>', 0),

(2, 'validate="true"', 0),
(2, 'required', 1),
(2, 'mandatory="required"', 0),
(2, 'aria-required="yes"', 0),

(3, 'aria-describedby', 1),
(3, 'aria-labelledby', 0),
(3, 'for', 0),
(3, 'data-help', 0);

-- Quiz 2: CSS
INSERT INTO `questions` (`id`, `quiz_id`, `question_text`, `code_snippet`, `explanation`, `order_num`) VALUES
(4, 2, 'In a flex container with flex-direction: row, which property aligns items along the vertical (cross) axis?', NULL, '`align-items` aligns flex children along the cross axis (vertical when flex-direction is row). `justify-content` controls the main axis.', 1),
(5, 2, 'Which CSS Grid snippet creates a responsive auto-wrapping card layout without needing media queries?', NULL, '`repeat(auto-fit, minmax(250px, 1fr))` dynamically fits as many 250px+ columns as will fit across the available width.', 2),
(6, 2, 'What does the CSS rule `place-items: center` achieve when applied to a grid container?', NULL, '`place-items: center` is shorthand for `align-items: center` and `justify-items: center`, perfectly centering all child elements.', 3);

INSERT INTO `quiz_options` (`question_id`, `option_text`, `is_correct`) VALUES
(4, 'justify-content', 0),
(4, 'align-items', 1),
(4, 'align-content', 0),
(4, 'flex-flow', 0),

(5, 'grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));', 1),
(5, 'grid-template-columns: 1fr 1fr 1fr;', 0),
(5, 'grid-columns: auto-wrap(250px);', 0),
(5, 'grid-template: auto-fit;', 0),

(6, 'Centers children both horizontally and vertically within grid cells', 1),
(6, 'Centers only the background image of the grid container', 0),
(6, 'Distributes items with equal space around each cell', 0),
(6, 'Pushes items to the center of the viewport', 0);

-- Quiz 3: JavaScript
INSERT INTO `questions` (`id`, `quiz_id`, `question_text`, `code_snippet`, `explanation`, `order_num`) VALUES
(7, 3, 'What is the primary difference between Promise.all() and Promise.allSettled()?', NULL, 'Promise.all rejects immediately if any single promise fails, whereas Promise.allSettled waits for all promises to complete regardless of resolution or rejection.', 1),
(8, 3, 'Which JavaScript pattern avoids adding duplicate event listeners to multiple child items by listening on their common parent?', NULL, 'Event Delegation utilizes event bubbling to listen on a parent container using `event.target.closest()`.', 2);

INSERT INTO `quiz_options` (`question_id`, `option_text`, `is_correct`) VALUES
(7, 'Promise.all rejects immediately on any error; Promise.allSettled waits for all to settle', 1),
(7, 'Promise.all runs sequentially while Promise.allSettled runs in parallel', 0),
(7, 'Promise.allSettled is only available in NodeJS', 0),
(7, 'There is no difference; they are aliases', 0),

(8, 'Event Delegation', 1),
(8, 'Event Throttling', 0),
(8, 'Event Debouncing', 0),
(8, 'Event Hijacking', 0);

-- Quiz 4: PHP
INSERT INTO `questions` (`id`, `quiz_id`, `question_text`, `code_snippet`, `explanation`, `order_num`) VALUES
(9, 4, 'Which PHP function is the industry standard for securely hashing user passwords with bcrypt or Argon2?', NULL, '`password_hash()` creates a cryptographically strong salted hash suitable for authentication systems.', 1),
(10, 4, 'Why is using PDO prepared statements with bound parameters the gold standard for database security?', NULL, 'Prepared statements separate SQL syntax instructions from user data parameters, making SQL injection mathematically impossible.', 2);

INSERT INTO `quiz_options` (`question_id`, `option_text`, `is_correct`) VALUES
(9, 'md5()', 0),
(9, 'sha1()', 0),
(9, 'password_hash()', 1),
(9, 'crypt_secret()', 0),

(10, 'They separate the SQL command template from incoming data parameters', 1),
(10, 'They automatically encrypt the entire MySQL database file', 0),
(10, 'They convert all SQL queries into JSON format', 0),
(10, 'They run queries faster by disabling indexes', 0);

-- Quiz 5: MySQL
INSERT INTO `questions` (`id`, `quiz_id`, `question_text`, `code_snippet`, `explanation`, `order_num`) VALUES
(11, 5, 'Which SQL clause is used to filter results *after* aggregate functions like COUNT() or SUM() have grouped rows?', NULL, 'The `HAVING` clause filters aggregated data created by `GROUP BY`. `WHERE` filters rows before aggregation occurs.', 1),
(12, 5, 'Which JOIN type returns all records from the left table and matched records from the right table, with NULLs for unmatched right records?', NULL, '`LEFT JOIN` (or `LEFT OUTER JOIN`) preserves all rows from the primary left table.', 2);

INSERT INTO `quiz_options` (`question_id`, `option_text`, `is_correct`) VALUES
(11, 'HAVING', 1),
(11, 'WHERE', 0),
(11, 'GROUP FILTER', 0),
(11, 'ORDER BY', 0),

(12, 'LEFT JOIN', 1),
(12, 'INNER JOIN', 0),
(12, 'CROSS JOIN', 0),
(12, 'RIGHT JOIN', 0);

-- 8. Seed Initial Feedback & Sample Bookmark for Demo User
INSERT INTO `bookmarks` (`user_id`, `tutorial_id`) VALUES
(2, 1),
(2, 3),
(2, 5)
ON DUPLICATE KEY UPDATE `tutorial_id`=VALUES(`tutorial_id`);

INSERT INTO `progress` (`user_id`, `tutorial_id`, `completed`) VALUES
(2, 1, 1),
(2, 3, 1)
ON DUPLICATE KEY UPDATE `completed`=VALUES(`completed`);

INSERT INTO `feedback` (`tutorial_id`, `is_helpful`, `user_id`, `ip_address`, `comment`) VALUES
(1, 1, 2, '127.0.0.1', 'Extremely clear breakdown of HTML5 semantic landmarks!'),
(3, 1, 2, '127.0.0.1', 'The flex axis diagram helped me finally understand cross-axis alignment.')
ON DUPLICATE KEY UPDATE `is_helpful`=VALUES(`is_helpful`);
