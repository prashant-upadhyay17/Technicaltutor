<?php
/**
 * TechnicalTutor API: Unified Admin Control Center API
 * Secure administration endpoints for content, users, categories, quizzes, and messages.
 */

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

if (!isAdmin()) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Administrative authorization required.']);
    exit;
}

$pdo = getDB();
$adminUser = getCurrentUser();

$action = $_GET['action'] ?? ($_POST['action'] ?? '');
$input = json_decode(file_get_contents('php://input'), true);
if (is_array($input)) {
    if (empty($action) && isset($input['action'])) {
        $action = $input['action'];
    }
}

switch ($action) {
    case 'stats':
        $tutCount = (int) $pdo->query('SELECT COUNT(*) FROM tutorials')->fetchColumn();
        $catCount = (int) $pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn();
        $userCount = (int) $pdo->query('SELECT COUNT(*) FROM users WHERE role = "student"')->fetchColumn();
        $quizCount = (int) $pdo->query('SELECT COUNT(*) FROM quizzes')->fetchColumn();
        $msgCount = (int) $pdo->query('SELECT COUNT(*) FROM contact_messages WHERE status = "new"')->fetchColumn();
        $helpfulVotes = (int) $pdo->query('SELECT COUNT(*) FROM feedback WHERE is_helpful = 1')->fetchColumn();

        $recentTutorials = $pdo->query(
            'SELECT t.id, t.title, t.slug, t.difficulty, t.views, t.is_published, t.created_at, c.name AS category_name 
             FROM tutorials t 
             JOIN categories c ON t.category_id = c.id 
             ORDER BY t.created_at DESC LIMIT 5'
        )->fetchAll();

        $recentMessages = $pdo->query(
            'SELECT id, name, email, subject, status, created_at FROM contact_messages ORDER BY created_at DESC LIMIT 5'
        )->fetchAll();

        $recentQuizAttempts = $pdo->query(
            'SELECT qr.id, qr.score, qr.total_questions, qr.percentage, qr.completed_at,
                    q.title AS quiz_title, COALESCE(u.name, "Guest Learner") AS user_name
             FROM quiz_results qr
             JOIN quizzes q ON qr.quiz_id = q.id
             LEFT JOIN users u ON qr.user_id = u.id
             ORDER BY qr.completed_at DESC LIMIT 5'
        )->fetchAll();

        echo json_encode([
            'success' => true,
            'metrics' => [
                'tutorials'     => $tutCount,
                'categories'    => $catCount,
                'students'      => $userCount,
                'quizzes'       => $quizCount,
                'new_messages'  => $msgCount,
                'helpful_votes' => $helpfulVotes
            ],
            'recent_tutorials' => $recentTutorials,
            'recent_messages'  => $recentMessages,
            'recent_quizzes'   => $recentQuizAttempts
        ]);
        break;

    case 'tutorials':
        $tutorials = $pdo->query(
            'SELECT t.id, t.title, t.slug, t.difficulty, t.reading_time, t.is_featured, t.is_published, t.views, t.created_at,
                    c.name AS category_name 
             FROM tutorials t 
             JOIN categories c ON t.category_id = c.id 
             ORDER BY t.created_at DESC'
        )->fetchAll();

        $categories = $pdo->query('SELECT id, name FROM categories ORDER BY display_order ASC')->fetchAll();

        echo json_encode([
            'success'    => true,
            'tutorials'  => $tutorials,
            'categories' => $categories
        ]);
        break;

    case 'toggle_publish':
        $tutId = (int) ($input['id'] ?? ($_GET['id'] ?? 0));
        if ($tutId > 0) {
            $curr = (int) $pdo->query("SELECT is_published FROM tutorials WHERE id = {$tutId}")->fetchColumn();
            $new = $curr === 1 ? 0 : 1;
            $pdo->prepare('UPDATE tutorials SET is_published = :p WHERE id = :id')->execute([':p' => $new, ':id' => $tutId]);
            echo json_encode(['success' => true, 'is_published' => $new]);
        } else {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid tutorial ID.']);
        }
        break;

    case 'delete_tutorial':
        $tutId = (int) ($input['id'] ?? ($_GET['id'] ?? 0));
        if ($tutId > 0) {
            $pdo->prepare('DELETE FROM tutorials WHERE id = :id')->execute([':id' => $tutId]);
            echo json_encode(['success' => true, 'message' => 'Tutorial deleted successfully.']);
        } else {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid tutorial ID.']);
        }
        break;

    case 'get_tutorial':
        $tutId = (int) ($_GET['id'] ?? 0);
        $stmt = $pdo->prepare('SELECT * FROM tutorials WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $tutId]);
        $tutorial = $stmt->fetch();
        $categories = $pdo->query('SELECT id, name FROM categories ORDER BY display_order ASC')->fetchAll();

        if ($tutorial) {
            echo json_encode(['success' => true, 'tutorial' => $tutorial, 'categories' => $categories]);
        } else {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Tutorial not found.']);
        }
        break;

    case 'save_tutorial':
        $tutId = (int) ($input['id'] ?? 0);
        $title = trim((string) ($input['title'] ?? ''));
        $slug = trim((string) ($input['slug'] ?? ''));
        $categoryId = (int) ($input['category_id'] ?? 1);
        $difficulty = (string) ($input['difficulty'] ?? 'Beginner');
        $readingTime = max(1, (int) ($input['reading_time'] ?? 5));
        $author = trim((string) ($input['author'] ?? 'TechnicalTutor Editorial'));
        $isFeatured = !empty($input['is_featured']) ? 1 : 0;
        $isPublished = !empty($input['is_published']) ? 1 : 0;
        $description = trim((string) ($input['description'] ?? ''));
        $content = trim((string) ($input['content'] ?? ''));

        if (empty($slug)) {
            $slug = slugify($title);
        } else {
            $slug = slugify($slug);
        }

        if (empty($title) || empty($description) || empty($content)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Please fill in title, description, and content.']);
            exit;
        }

        if ($tutId > 0) {
            // Update
            $stmt = $pdo->prepare(
                'UPDATE tutorials 
                 SET category_id = :cid, title = :title, slug = :slug, description = :desc, content = :content,
                     difficulty = :diff, reading_time = :time, author = :author, is_featured = :feat, is_published = :pub 
                 WHERE id = :id'
            );
            $stmt->execute([
                ':cid'     => $categoryId,
                ':title'   => $title,
                ':slug'    => $slug,
                ':desc'    => $description,
                ':content' => $content,
                ':diff'    => $difficulty,
                ':time'    => $readingTime,
                ':author'  => $author,
                ':feat'    => $isFeatured,
                ':pub'     => $isPublished,
                ':id'      => $tutId
            ]);
            echo json_encode(['success' => true, 'message' => 'Tutorial updated successfully!']);
        } else {
            // Create
            $stmt = $pdo->prepare(
                'INSERT INTO tutorials (category_id, title, slug, description, content, difficulty, reading_time, author, is_featured, is_published) 
                 VALUES (:cid, :title, :slug, :desc, :content, :diff, :time, :author, :feat, :pub)'
            );
            $stmt->execute([
                ':cid'     => $categoryId,
                ':title'   => $title,
                ':slug'    => $slug,
                ':desc'    => $description,
                ':content' => $content,
                ':diff'    => $difficulty,
                ':time'    => $readingTime,
                ':author'  => $author,
                ':feat'    => $isFeatured,
                ':pub'     => $isPublished
            ]);
            echo json_encode(['success' => true, 'message' => 'Tutorial created successfully!']);
        }
        break;

    case 'users':
        $users = $pdo->query('SELECT id, name, email, role, is_active, created_at FROM users ORDER BY created_at DESC')->fetchAll();
        echo json_encode(['success' => true, 'users' => $users, 'current_user_id' => $adminUser['id']]);
        break;

    case 'toggle_role':
        $targetUserId = (int) ($input['id'] ?? ($_GET['id'] ?? 0));
        if ($targetUserId === (int) $adminUser['id']) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Cannot modify own account role.']);
            exit;
        }
        $currRole = (string) $pdo->query("SELECT role FROM users WHERE id = {$targetUserId}")->fetchColumn();
        $newRole = ($currRole === 'admin') ? 'student' : 'admin';
        $pdo->prepare('UPDATE users SET role = :r WHERE id = :id')->execute([':r' => $newRole, ':id' => $targetUserId]);
        echo json_encode(['success' => true, 'role' => $newRole]);
        break;

    case 'toggle_active':
        $targetUserId = (int) ($input['id'] ?? ($_GET['id'] ?? 0));
        if ($targetUserId === (int) $adminUser['id']) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Cannot deactivate own account.']);
            exit;
        }
        $curr = (int) $pdo->query("SELECT is_active FROM users WHERE id = {$targetUserId}")->fetchColumn();
        $new = $curr === 1 ? 0 : 1;
        $pdo->prepare('UPDATE users SET is_active = :a WHERE id = :id')->execute([':a' => $new, ':id' => $targetUserId]);
        echo json_encode(['success' => true, 'is_active' => $new]);
        break;

    case 'delete_user':
        $targetUserId = (int) ($input['id'] ?? ($_GET['id'] ?? 0));
        if ($targetUserId === (int) $adminUser['id']) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Cannot delete own account.']);
            exit;
        }
        $pdo->prepare('DELETE FROM users WHERE id = :id')->execute([':id' => $targetUserId]);
        echo json_encode(['success' => true, 'message' => 'User deleted successfully.']);
        break;

    case 'categories':
        $categories = $pdo->query(
            'SELECT c.*, COUNT(t.id) AS tutorial_count 
             FROM categories c 
             LEFT JOIN tutorials t ON c.id = t.category_id 
             GROUP BY c.id 
             ORDER BY c.display_order ASC'
        )->fetchAll();
        echo json_encode(['success' => true, 'categories' => $categories]);
        break;

    case 'save_category':
        $name = trim((string) ($input['name'] ?? ''));
        $slug = trim((string) ($input['slug'] ?? ''));
        $description = trim((string) ($input['description'] ?? ''));
        $colorAccent = trim((string) ($input['color_accent'] ?? '#4F46E5'));
        $order = (int) ($input['display_order'] ?? 0);

        if (empty($slug)) $slug = slugify($name);
        else $slug = slugify($slug);

        if (empty($name) || empty($description)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Name and description required.']);
            exit;
        }

        $stmt = $pdo->prepare(
            'INSERT INTO categories (name, slug, description, color_accent, display_order) 
             VALUES (:name, :slug, :desc, :color, :order)'
        );
        $stmt->execute([
            ':name'  => $name,
            ':slug'  => $slug,
            ':desc'  => $description,
            ':color' => $colorAccent,
            ':order' => $order
        ]);
        echo json_encode(['success' => true, 'message' => 'Category created successfully!']);
        break;

    case 'delete_category':
        $catId = (int) ($input['id'] ?? ($_GET['id'] ?? 0));
        try {
            $pdo->prepare('DELETE FROM categories WHERE id = :id')->execute([':id' => $catId]);
            echo json_encode(['success' => true, 'message' => 'Category deleted.']);
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Cannot delete category containing tutorials.']);
        }
        break;

    case 'quizzes':
        $quizzes = $pdo->query(
            'SELECT q.*, c.name AS category_name, COUNT(qst.id) AS question_count 
             FROM quizzes q 
             JOIN categories c ON q.category_id = c.id 
             LEFT JOIN questions qst ON q.id = qst.quiz_id 
             GROUP BY q.id 
             ORDER BY q.id ASC'
        )->fetchAll();
        $categories = $pdo->query('SELECT id, name FROM categories ORDER BY display_order ASC')->fetchAll();
        echo json_encode(['success' => true, 'quizzes' => $quizzes, 'categories' => $categories]);
        break;

    case 'save_quiz':
        $title = trim((string) ($input['title'] ?? ''));
        $slug = trim((string) ($input['slug'] ?? ''));
        $categoryId = (int) ($input['category_id'] ?? 1);
        $difficulty = (string) ($input['difficulty'] ?? 'Beginner');
        $timeLimit = max(1, (int) ($input['time_limit_mins'] ?? 10));
        $description = trim((string) ($input['description'] ?? ''));

        if (empty($slug)) $slug = slugify($title);
        else $slug = slugify($slug);

        $stmt = $pdo->prepare(
            'INSERT INTO quizzes (category_id, title, slug, description, difficulty, time_limit_mins) 
             VALUES (:cid, :title, :slug, :desc, :diff, :time)'
        );
        $stmt->execute([
            ':cid'   => $categoryId,
            ':title' => $title,
            ':slug'  => $slug,
            ':desc'  => $description,
            ':diff'  => $difficulty,
            ':time'  => $timeLimit
        ]);
        echo json_encode(['success' => true, 'message' => 'Quiz created successfully!']);
        break;

    case 'delete_quiz':
        $quizId = (int) ($input['id'] ?? ($_GET['id'] ?? 0));
        $pdo->prepare('DELETE FROM quizzes WHERE id = :id')->execute([':id' => $quizId]);
        echo json_encode(['success' => true, 'message' => 'Quiz deleted successfully.']);
        break;

    case 'messages':
        $messages = $pdo->query('SELECT * FROM contact_messages ORDER BY created_at DESC')->fetchAll();
        $feedbackStats = $pdo->query(
            'SELECT t.title, t.slug,
                    SUM(CASE WHEN f.is_helpful = 1 THEN 1 ELSE 0 END) AS helpful_yes,
                    SUM(CASE WHEN f.is_helpful = 0 THEN 1 ELSE 0 END) AS helpful_no,
                    COUNT(f.id) AS total_votes
             FROM feedback f
             JOIN tutorials t ON f.tutorial_id = t.id
             GROUP BY t.id, t.title, t.slug
             ORDER BY total_votes DESC'
        )->fetchAll();
        echo json_encode(['success' => true, 'messages' => $messages, 'feedback_stats' => $feedbackStats]);
        break;

    case 'update_message_status':
        $msgId = (int) ($input['id'] ?? 0);
        $status = (string) ($input['status'] ?? 'read');
        if (in_array($status, ['new', 'read', 'replied', 'archived'])) {
            $pdo->prepare('UPDATE contact_messages SET status = :s WHERE id = :id')->execute([':s' => $status, ':id' => $msgId]);
            echo json_encode(['success' => true, 'status' => $status]);
        } else {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid status.']);
        }
        break;

    default:
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Unknown admin action.']);
        break;
}
