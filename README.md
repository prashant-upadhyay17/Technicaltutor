# TechnicalTutor — Technology Tutorials & Developer Resources

> **"Learn Technology. Build Skills. Create the Future."**

TechnicalTutor is a complete, production-quality educational technology platform built with a **Pure HTML5 / Vanilla CSS / JavaScript Frontend** decoupled from a **Secure PHP 8+ REST API** backed by a **MySQL Database**. It delivers high-quality coding guides, interactive browser-based developer tools, step-by-step career roadmaps, real-time quizzes, and authenticated progress tracking.

---

## 🌟 Platform Highlights & Key Features

1. **Light & Modern Visual Design System**:
   - Clean, crisp light theme with refined contrast (`#F8FAFC` base, `#FFFFFF` cards, `#0F172A` headings, indigo/cyan brand gradients).
   - Interactive developer learning console in the hero section with multi-language tabs (HTML, CSS, JS, PHP, MySQL) and live code execution simulation.
   - Fully accessible: WCAG 2.2 AA visible focus states, skip-to-content links, responsive 320px–1920px viewports, and `prefers-reduced-motion` compliance.

2. **Decoupled Client-Server Architecture**:
   - **Frontend**: Pure static `.html` pages, modern light CSS stylesheets, and Vanilla JavaScript making asynchronous `fetch()` calls.
   - **Backend**: Secure PHP 8+ REST API endpoints in `/api/` returning structured JSON with session authentication and PDO database persistence.
   - **Database**: Fully normalized MySQL database with relational integrity, foreign keys, and indexes.

3. **Rich Tutorial Reading Experience**:
   - Dynamic Table of Contents ScrollSpy navigation with direct section anchor links.
   - Syntax-highlighted code blocks with 1-click **Copy Code** button.
   - Reading progress indicator track fixed under the sticky navigation header.
   - Interactive bookmarking and completion tracking stored in MySQL.
   - Helpful feedback voting widget (Yes / No) recording user satisfaction.

4. **10 Interactive Developer Tools (100% Pure Client-Side)**:
   - **JSON Formatter & Validator**: Beautify (2/4 spaces), minify, and detect syntax errors.
   - **Base64 Encoder / Decoder**: Standard and UTF-8 Base64 conversions.
   - **Color Converter (HEX/RGB/HSL)**: Live color pickers and space conversions.
   - **Password Strength & Generator**: Real-time entropy scoring and cryptographic password generator.
   - **HTML Entity Encoder / Decoder**: Convert characters to entities and back.
   - **URL Component Encoder / Decoder**: Percent-encoding for URI query parameters.
   - **UNIX Timestamp Converter**: Unix epoch seconds to UTC, Local, and ISO dates.
   - **Character & Word Counter**: Character, word, line, paragraph, and reading duration counter.
   - **CSS Gradient Generator**: Linear gradients with interactive angle dials and CSS export.
   - **CSS Box Shadow Generator**: X/Y offsets, blur, spread, color with live interactive box preview.

5. **Skill Assessments & Quiz Engine**:
   - Multiple-choice questions for HTML5, CSS Flexbox/Grid, JavaScript Async/DOM, PHP 8, and MySQL.
   - Countdown timer, question navigation, score calculation, and answer explanations.

6. **Student & Admin Portals**:
   - **Student Dashboard**: Saved bookmarks, completed guides list, and quiz history.
   - **Profile Settings**: Edit bio, GitHub username, and change password securely.
   - **Admin Control Center** (`/admin/`):
     - Metric analytics overview.
     - Tutorial CRUD with live markdown preview, difficulty badges, and publish toggles.
     - Curriculum category management.
     - User role & activation controls.
     - Quiz management.
     - Contact inquiries & tutorial feedback inspection.

7. **Security & Performance**:
   - PDO prepared statements across 100% of queries (zero SQL injection vectors).
   - Bcrypt password hashing (`password_hash()` and `password_verify()`).
   - Anti-CSRF token protection on authentication and state-modifying actions.
   - Context-aware HTML sanitization.
   - Session hardening: `cookie_httponly`, `cookie_samesite => 'Lax'`, session ID regeneration.
   - Full XML sitemap (`sitemap.xml`), `robots.txt`, and OpenGraph/JSON-LD structured data.

---

## 🛠️ System Requirements

- **PHP**: 8.0 or higher (8.1, 8.2, 8.3 recommended) with `pdo_mysql` extension enabled.
- **Database**: MySQL 5.7+ / MariaDB 10.4+.
- **Web Server**: Apache (via XAMPP/WAMP) or built-in PHP development server (`php -S`).
- **Browser**: Any modern browser (Chrome, Edge, Firefox, Safari).

---

## 🚀 Quick Setup & Installation Instructions

### Method A: Using XAMPP / Apache

1. **Move Project Files**:
   Copy the `technicaltutor` project folder into your XAMPP `htdocs` directory:
   ```
   C:\xampp\htdocs\technicaltutor
   ```

2. **Start Apache & MySQL**:
   - Open the **XAMPP Control Panel**.
   - Start the **Apache** and **MySQL** modules.

3. **Import Database Schema & Sample Data**:
   - Open your browser and navigate to `http://localhost/phpmyadmin`.
   - Click **New** on the left sidebar, enter database name `techforge` with collation `utf8mb4_unicode_ci`, and click **Create**.
   - Click on the `techforge` database, navigate to the **Import** tab.
   - First, select and import `database/schema.sql`.
   - Next, select and import `database/seed.sql`.
   - *Alternatively, run the following commands via terminal:*
     ```powershell
     C:\xampp\mysql\bin\mysql.exe -u root < database/schema.sql
     C:\xampp\mysql\bin\mysql.exe -u root < database/seed.sql
     ```

4. **Configure Database Credentials**:
   - Verify `config/config.php` matches your local MySQL setup (Default XAMPP settings: Host `127.0.0.1`, User `root`, Password ``).

5. **Access TechnicalTutor in Browser**:
   - Public Website: `http://localhost/technicaltutor/index.html` (or `http://localhost/technicaltutor/`)
   - Admin Portal: `http://localhost/technicaltutor/admin/login.html`

---

### Method B: Using PHP Built-In Web Server & Live Server / Five Server

1. Open PowerShell or Command Prompt in the project root directory:
   ```powershell
   cd "C:\Users\prash\OneDrive\Desktop\New folder"
   ```

2. Import the database into MySQL:
   ```powershell
   & "C:\xampp\mysql\bin\mysql.exe" -u root < database/schema.sql
   & "C:\xampp\mysql\bin\mysql.exe" -u root < database/seed.sql
   ```

3. Launch the PHP development server on port 8000:
   ```powershell
   & "C:\xampp\php\php.exe" -S 127.0.0.1:8000
   ```

4. Visit `http://localhost:8000/index.html` in your web browser.

---

## 🔐 Default Pre-Seeded User Accounts

| Role | Email Address / Username | Password | Privileges |
| :--- | :--- | :--- | :--- |
| **Administrator** | `admin@technicaltutor.com` (or `admin`) | `Admin@12345` | Full Admin Portal Access (`/admin/login.html`), Tutorial CRUD, User Roles, Messages |
| **Demo Student** | `demo@technicaltutor.com` (or `demo`) | `Demo@12345` | Standard Student Portal (`/login.html`), Saved Bookmarks, Completed Guides, Quiz Results |

---

## 📁 Clean Decoupled Directory Structure

```
technicaltutor/
├── index.html                  # Homepage (Pure HTML5)
├── tutorials.html              # Tutorials catalog with filters & pagination
├── tutorial.html               # Single tutorial reader with TOC ScrollSpy
├── categories.html             # Tracks directory
├── category.html               # Single track curriculum
├── practice.html               # Skill quizzes catalog
├── quiz.html                   # Interactive quiz player with timer & scoring
├── tools.html                  # Developer tools catalog
├── tool.html                   # Interactive developer tool workspace (10 tools)
├── roadmap.html                # Frontend / Backend / Full Stack roadmaps
├── search.html                 # Global search results page
├── about.html                  # About & transparency disclosures
├── contact.html                # Contact form with async API submission
├── login.html                  # Student / user login
├── register.html               # Student registration
├── dashboard.html              # Student learning dashboard
├── profile.html                # User profile & password settings
├── privacy-policy.html         # Privacy policy
├── terms.html                  # Terms of service
├── cookie-policy.html          # Cookie policy
├── 404.html                    # 404 Not Found page
├── 403.html                    # 403 Forbidden page
├── fiveserver.config.js        # Five Server config with PHP path
├── sitemap.xml                 # XML Sitemap for SEO
├── robots.txt                  # Search engine crawlers directive
├── .htaccess                   # Apache DirectoryIndex and security headers
├── admin/                      # Admin Management Portal (Pure HTML5)
│   ├── index.html              # Admin analytics dashboard
│   ├── tutorials.html          # Tutorial management & publish toggle
│   ├── add-tutorial.html       # Create new tutorial
│   ├── edit-tutorial.html      # Edit existing tutorial
│   ├── categories.html         # Curriculum track management
│   ├── quizzes.html            # Skill assessment quiz management
│   ├── users.html              # User roles & account status management
│   ├── messages.html           # Inquiries & tutorial feedback summary
│   └── login.html              # Dedicated admin login
├── api/                        # Backend REST API Endpoints (PHP 8+)
│   ├── auth.php                # Authentication API (login, register, logout, me)
│   ├── home.php                # Homepage dynamic stats, tracks & featured tutorials
│   ├── tutorials.php           # Catalog search, filter, pagination API
│   ├── tutorial.php            # Single tutorial markdown HTML & TOC API
│   ├── categories.php          # Categories track listing API
│   ├── category.php            # Single category track curriculum API
│   ├── quizzes.php             # Quizzes catalog API
│   ├── quiz.php                # Single quiz questions & options API
│   ├── quiz-submit.php         # Quiz score submission API
│   ├── search.php              # Full-text search API
│   ├── search-suggest.php      # Live search autocomplete suggestions API
│   ├── contact.php             # Contact form submission API
│   ├── dashboard.php           # Student dashboard API
│   ├── profile.php             # User profile & password change API
│   ├── bookmark.php            # Bookmark toggle API
│   ├── progress.php            # Completion progress toggle API
│   ├── feedback.php            # Tutorial satisfaction voting API
│   └── admin.php               # Unified admin CRUD API
├── config/
│   ├── config.php              # Database & application constants
│   └── config.example.php      # Configuration template
├── includes/
│   ├── db.php                  # PDO singleton database connection
│   ├── auth.php                # Password verification, sessions & CSRF tokens
│   └── functions.php           # Markdown parser, SEO helpers & query functions
├── database/
│   ├── schema.sql              # MySQL schema with foreign keys & indexes
│   └── seed.sql                # Pre-seeded curriculum data & admin accounts
└── assets/
    ├── css/
    │   ├── style.css           # Global modern light design tokens & UI components
    │   ├── hero.css            # Light Aurora hero & code terminal styles
    │   ├── tutorial.css        # Tutorial reading surface, TOC & code block styling
    │   ├── tools.css           # Developer tools interactive UI layouts
    │   └── admin.css           # Admin data tables, metrics cards & sidebar styles
    └── js/
        ├── app.js              # Global state manager, navbar auth & toast notifications
        ├── main.js             # Sticky header, search modal & FAQ accordion
        ├── hero-terminal.js    # Interactive multi-language terminal simulator
        ├── tutorial.js         # ScrollSpy TOC, reading progress & code copying
        ├── tools.js            # 10 100% client-side developer tools algorithms
        ├── quiz.js             # Quiz engine with timer, scoring & feedback
        └── admin.js            # Admin authentication helper & session manager
```

---

## 📜 Educational Project Transparency

TechnicalTutor is an open educational demonstration platform. No fake testimonials, artificial user counts, or misleading business claims are present. All platform statistics and progress indicators are computed dynamically from actual MySQL database queries.
