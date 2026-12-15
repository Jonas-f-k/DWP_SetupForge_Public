<?php require __DIR__ . '/../partials/header.php'; ?>
<h1>Owner / admin dashboard</h1>
<p>Choose a section to manage. Regular visitors and members cannot access this panel.</p>

<nav class="admin-tabs" aria-label="Admin sections">
    <a class="<?php echo $tab === 'users' ? 'active' : ''; ?>" href="admin.php?tab=users">Users</a>
    <a class="<?php echo $tab === 'posts' ? 'active' : ''; ?>" href="admin.php?tab=posts">Posts</a>
    <a class="<?php echo $tab === 'pages' ? 'active' : ''; ?>" href="admin.php?tab=pages">Pages</a>
    <a class="<?php echo $tab === 'settings' ? 'active' : ''; ?>" href="admin.php?tab=settings">Settings</a>
</nav>

<?php if ($error !== '') { ?><p class="form-error"><?php echo escape($error); ?></p><?php } ?>
<?php if ($notice !== '') { ?><p class="form-success"><?php echo escape($notice); ?></p><?php } ?>

<div class="admin-counts">
    <div><strong><?php echo (int) $totalUsers; ?></strong><span>Users</span></div>
    <div><strong><?php echo (int) $totalPosts; ?></strong><span>Posts</span></div>
    <div><strong><?php echo (int) $totalPages; ?></strong><span>Information pages</span></div>
</div>

<?php if ($tab === 'users') { ?>
    <h2>User management</h2>
    <p>Showing only accounts. Open Posts when you want to moderate images.</p>

    <form method="get" class="admin-search">
        <input type="hidden" name="tab" value="users">
        <label>Search accounts by username or email
            <input name="q" type="search" value="<?php echo escape($search); ?>" maxlength="80" placeholder="Search users...">
        </label>
        <button>Search</button>
        <a href="admin.php?tab=users">Reset</a>
    </form>
    <p class="admin-subtle"><?php echo (int) $filteredCount; ?> user(s) found · Page <?php echo (int) $adminPage; ?> of <?php echo (int) $pagesCount; ?></p>

    <div class="admin-user-list">
    <?php foreach ($allUsers as $person) { ?>
        <article class="admin-user-card">
            <div class="admin-user-top">
                <div>
                    <h3><a href="profile.php?id=<?php echo (int) $person['user_id']; ?>"><?php echo escape($person['username']); ?></a></h3>
                    <p><?php echo escape($person['email']); ?></p>
                </div>
                <span class="user-status"><?php echo escape($person['role']); ?><?php if ($person['is_banned']) { ?> · banned<?php } ?></span>
            </div>
            <p class="admin-user-stats">
                <span><?php echo (int) $person['post_count']; ?> posts</span>
                <span><?php echo (int) $person['comment_count']; ?> comments</span>
                <span><?php echo (int) $person['like_count']; ?> likes</span>
            </p>

            <?php if ((int) $person['user_id'] === (int) $currentUser['user_id']) { ?>
                <p class="admin-subtle">Your own admin account is protected from cleanup or access changes here.</p>
            <?php } else { ?>
                <form method="post" class="admin-user-access">
                    <input type="hidden" name="token" value="<?php echo escape($_SESSION['token']); ?>">
                    <input type="hidden" name="tab" value="users">
                    <input type="hidden" name="id" value="<?php echo (int) $person['user_id']; ?>">
                    <label>Role
                        <select name="role">
                            <option value="member" <?php if ($person['role'] === 'member') { echo 'selected'; } ?>>Member</option>
                            <option value="admin" <?php if ($person['role'] === 'admin') { echo 'selected'; } ?>>Admin</option>
                        </select>
                    </label>
                    <label class="inline-check">
                        <input type="checkbox" name="banned" <?php if ($person['is_banned']) { echo 'checked'; } ?>>Ban / block account
                    </label>
                    <button name="action" value="access">Save access</button>
                </form>

                <details class="admin-danger">
                    <summary>Clear this user's data or delete account</summary>
                    <p><strong>Clear content:</strong> removes this user's posts, comments and likes (including images), but keeps the account and profile.</p>
                    <p><strong>Delete account:</strong> removes the account and all its data permanently.</p>
                    <form method="post" class="admin-cleanup-form">
                        <input type="hidden" name="token" value="<?php echo escape($_SESSION['token']); ?>">
                        <input type="hidden" name="tab" value="users">
                        <input type="hidden" name="id" value="<?php echo (int) $person['user_id']; ?>">
                        <input type="hidden" name="confirm_action" value="yes">
                        <button class="warning-button" name="action" value="clear_user"
                            onclick="return confirm('Remove ALL posts, comments, likes and uploaded images for <?php echo escape($person['username']); ?>? The account will stay. This cannot be undone.');">Clear user's content</button>
                        <button class="danger-button" name="action" value="delete_user"
                            onclick="return confirm('PERMANENTLY delete <?php echo escape($person['username']); ?> and every post, comment, like and uploaded image from this account?');">Delete user and all data</button>
                    </form>
                </details>
            <?php } ?>
        </article>
    <?php } ?>
    </div>

<?php } elseif ($tab === 'posts') { ?>
    <h2>Posts and pictures</h2>
    <p>This section displays 20 posts per page so spam-test uploads cannot overcrowd the dashboard. For a full per-user cleanup use the Users tab.</p>
    <p><a href="create-post.php">Create a new post</a> · Page <?php echo (int) $adminPage; ?> of <?php echo (int) $pagesCount; ?></p>
    <div class="admin-list">
    <?php foreach ($allPosts as $item) { ?>
        <form method="post" class="admin-entry">
            <input type="hidden" name="token" value="<?php echo escape($_SESSION['token']); ?>">
            <input type="hidden" name="tab" value="posts">
            <input type="hidden" name="id" value="<?php echo (int) $item['post_id']; ?>">
            <h3><?php echo escape($item['title']); ?></h3>
            <p>By <a href="profile.php?id=<?php echo (int) $item['user_id']; ?>"><?php echo escape($item['username']); ?></a>
                · <a href="post.php?id=<?php echo (int) $item['post_id']; ?>">Open post</a>
                · <a href="create-post.php?id=<?php echo (int) $item['post_id']; ?>">Edit</a></p>
            <label>Visibility <select name="visibility">
                <option value="visible" <?php if ($item['visibility'] === 'visible') { echo 'selected'; } ?>>Visible</option>
                <option value="hidden" <?php if ($item['visibility'] === 'hidden') { echo 'selected'; } ?>>Hidden</option>
            </select></label>
            <label class="inline-check"><input type="checkbox" name="is_hot" <?php if ($item['is_hot']) { echo 'checked'; } ?>>Hot picture</label>
            <label class="inline-check"><input type="checkbox" name="is_sticky" <?php if ($item['is_sticky']) { echo 'checked'; } ?>>Sticky picture</label>
            <button name="action" value="moderate">Save post</button>
        </form>
    <?php } ?>
    </div>
    <h2>Recent post changes</h2>
    <?php if (!$recentHistory) { ?><p>No post changes recorded yet.</p><?php } ?>
    <div class="history-list">
    <?php foreach (array_slice($recentHistory, 0, 15) as $record) { ?>
        <p><?php echo escape($record['changed_at']); ?> ·
            <?php echo escape($record['event_type']); ?> ·
            <a href="post.php?id=<?php echo (int) $record['post_id']; ?>"><?php echo escape($record['title']); ?></a></p>
    <?php } ?>
    </div>

<?php } elseif ($tab === 'pages') { ?>
    <h2>Site information, rules and contact</h2>
    <p>The published pages appear in the public navigation. Update existing pages or create new ones.</p>
    <div class="admin-list">
    <?php foreach ($editablePages as $item) { ?>
        <form method="post" class="admin-entry">
            <input type="hidden" name="token" value="<?php echo escape($_SESSION['token']); ?>">
            <input type="hidden" name="tab" value="pages">
            <input type="hidden" name="id" value="<?php echo (int) $item['page_id']; ?>">
            <h3><?php echo $item['page_id'] ? escape($item['title']) : 'Add a page'; ?></h3>
            <label>Slug <input name="slug" value="<?php echo escape($item['slug']); ?>" maxlength="80" required></label>
            <label>Title <input name="title" value="<?php echo escape($item['title']); ?>" maxlength="150" required></label>
            <label>Text <textarea name="body" maxlength="10000" required><?php echo escape($item['body']); ?></textarea></label>
            <label class="inline-check"><input type="checkbox" name="published" <?php if ($item['is_published']) { echo 'checked'; } ?>>Published</label>
            <button name="action" value="page">Save content</button>
            <?php if ($item['page_id']) { ?>
                <button name="action" value="delete_page" formnovalidate onclick="return confirm('Delete this information page?')">Delete page</button>
            <?php } ?>
        </form>
    <?php } ?>
    </div>
<?php } else { ?>
    <h2>Website settings and style</h2>
    <form method="post" class="admin-entry">
        <input type="hidden" name="token" value="<?php echo escape($_SESSION['token']); ?>">
        <input type="hidden" name="tab" value="settings">
        <label>Site name
            <input name="site_name" value="<?php echo escape($settings['site_name'] ?? 'SetupForge'); ?>" maxlength="60" required>
        </label>
        <label>Accent colour
            <input type="color" name="accent_color" value="<?php echo escape($settings['accent_color'] ?? '#28715b'); ?>">
        </label>
        <button name="action" value="settings">Save settings</button>
    </form>
<?php } ?>

<?php if (($tab === 'users' || $tab === 'posts') && $pagesCount > 1) { ?>
    <nav class="admin-pagination" aria-label="List pages">
        <?php if ($adminPage > 1) { ?>
            <a href="admin.php?tab=<?php echo escape($tab); ?>&amp;q=<?php echo urlencode($search); ?>&amp;p=<?php echo $adminPage - 1; ?>">Previous</a>
        <?php } ?>
        <span><?php echo $adminPage; ?> / <?php echo $pagesCount; ?></span>
        <?php if ($adminPage < $pagesCount) { ?>
            <a href="admin.php?tab=<?php echo escape($tab); ?>&amp;q=<?php echo urlencode($search); ?>&amp;p=<?php echo $adminPage + 1; ?>">Next</a>
        <?php } ?>
    </nav>
<?php } ?>
<?php require __DIR__ . '/../partials/footer.php'; ?>
