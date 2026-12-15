<?php
if (!$currentUser) {
    header('Location: login.php');
    exit;
}
if (!$isAdmin) {
    http_response_code(403);
    exit('Admin access required.');
}

// Users is the default view. This keeps spam-test posts out of the account overview.
$allowedTabs = ['users', 'posts', 'pages', 'settings'];
$tab = $_POST['tab'] ?? $_GET['tab'] ?? 'users';
if (!is_string($tab) || !in_array($tab, $allowedTabs, true)) {
    $tab = 'users';
}
$search = $_GET['q'] ?? '';
$search = is_string($search) ? substr(trim($search), 0, 80) : '';
$adminPage = max(1, (int) ($_GET['p'] ?? 1));
$error = '';
$notice = $_SESSION['admin_notice'] ?? '';
unset($_SESSION['admin_notice']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkToken();
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);

    try {
        if ($action === 'moderate') {
            if (!$posts->find($id)) {
                $error = 'Post not found.';
            } else {
                $visibility = ($_POST['visibility'] ?? '') === 'hidden' ? 'hidden' : 'visible';
                $isHot = isset($_POST['is_hot']) ? 1 : 0;
                $isSticky = isset($_POST['is_sticky']) ? 1 : 0;
                $posts->moderate($id, $visibility, $isHot, $isSticky);
                $_SESSION['admin_notice'] = 'Post updated.';
            }
        } elseif (in_array($action, ['access', 'clear_user', 'delete_user'], true)) {
            $person = $users->find($id);
            if (!$person) {
                $error = 'User not found.';
            } elseif ($id === (int) $currentUser['user_id']) {
                $error = 'You cannot change or erase your own owner/admin account here.';
            } elseif ($action === 'access') {
                $role = ($_POST['role'] ?? '') === 'admin' ? 'admin' : 'member';
                $banned = isset($_POST['banned']) ? 1 : 0;
                $users->access($id, $role, $banned);
                $_SESSION['admin_notice'] = 'User access updated.';
            } elseif (($_POST['confirm_action'] ?? '') !== 'yes') {
                $error = 'Confirm the account cleanup first.';
            } else {
                // Capture filenames before deleting DB rows; delete files only after commit.
                $pictures = $posts->imagesByUser($id);
                if ($action === 'clear_user') {
                    $users->clearContent($id);
                    $_SESSION['admin_notice'] = 'All posts, comments and likes from ' . $person['username'] . ' were cleared. The account remains.';
                } else {
                    $users->delete($id);
                    $_SESSION['admin_notice'] = 'Account ' . $person['username'] . ' and its data were deleted.';
                }
                foreach ($pictures as $picture) {
                    deleteImage($picture['image_path']);
                }
            }
        } elseif ($action === 'page') {
            $slug = trim((string) ($_POST['slug'] ?? ''));
            $title = trim((string) ($_POST['title'] ?? ''));
            $body = trim((string) ($_POST['body'] ?? ''));
            $published = isset($_POST['published']) ? 1 : 0;
            if (!preg_match('/^[a-z0-9-]{1,80}$/', $slug)) {
                $error = 'Slug: use lowercase letters, numbers and hyphens.';
            } elseif ($title === '' || strlen($title) > 150 || strlen($body) > 10000) {
                $error = 'Enter a title up to 150 bytes and text up to 10000 bytes.';
            } else {
                $cms->savePage($id, $slug, $title, $body, $published, $currentUser['user_id']);
                $_SESSION['admin_notice'] = 'Page saved.';
            }
        } elseif ($action === 'delete_page') {
            $cms->deletePage($id);
            $_SESSION['admin_notice'] = 'Page deleted.';
        } elseif ($action === 'settings') {
            $siteName = trim((string) ($_POST['site_name'] ?? ''));
            $accentColor = trim((string) ($_POST['accent_color'] ?? ''));
            if ($siteName === '' || strlen($siteName) > 60) {
                $error = 'Choose a site name (maximum 60 characters).';
            } elseif (!preg_match('/^#[a-fA-F0-9]{6}$/', $accentColor)) {
                $error = 'Choose a valid colour.';
            } else {
                $cms->setting('site_name', $siteName, $currentUser['user_id']);
                $cms->setting('accent_color', $accentColor, $currentUser['user_id']);
                $_SESSION['admin_notice'] = 'Website settings updated.';
            }
        }
    } catch (Throwable $e) {
        if ($db->inTransaction()) {
            $db->rollBack();
        }
        error_log($e->getMessage());
        $error = 'The action failed. Check the data or server log.';
    }

    if ($error === '') {
        header('Location: admin.php?tab=' . rawurlencode($tab), true, 303);
        exit;
    }
}

$totalUsers = $users->countUsers();
$totalPosts = $posts->adminCount();
$totalPages = count($cms->pages());
$allUsers = [];
$allPosts = [];
$editablePages = [];
$recentHistory = [];
$perPage = $tab === 'posts' ? 20 : 25;
$filteredCount = 0;
$pagesCount = 1;

if ($tab === 'users') {
    $filteredCount = $users->countUsers($search);
    $pagesCount = max(1, (int) ceil($filteredCount / $perPage));
    $adminPage = min($adminPage, $pagesCount);
    $allUsers = $users->adminPage($search, $perPage, ($adminPage - 1) * $perPage);
} elseif ($tab === 'posts') {
    $filteredCount = $totalPosts;
    $pagesCount = max(1, (int) ceil($filteredCount / $perPage));
    $adminPage = min($adminPage, $pagesCount);
    $allPosts = $posts->adminPage($perPage, ($adminPage - 1) * $perPage);
    $recentHistory = $posts->history();
} elseif ($tab === 'pages') {
    $editablePages = $cms->pages();
    $editablePages[] = ['page_id' => 0, 'slug' => '', 'title' => '', 'body' => '', 'is_published' => 0];
}
