<?php require __DIR__ . '/../partials/header.php'; ?>
<h1>Owner / admin dashboard</h1>
<p>Manage the content that appears on SetupForge. Only accounts with the admin role can use this page.</p>
<?php if ($error !== '') { ?><p class="form-error"><?php echo escape($error); ?></p><?php } ?>
<div class="admin-counts">
    <div><strong><?php echo count($allUsers); ?></strong><span>Users</span></div>
    <div><strong><?php echo count($allPosts); ?></strong><span>Posts</span></div>
    <div><strong><?php echo count($editablePages) - 1; ?></strong><span>Content pages</span></div>
</div>

<h2>1. Posts and featured pictures</h2>
<p>Edit, hide, feature or make a picture sticky. Hidden pictures are removed from the public feed.</p>
<p><a href="create-post.php">Create a new post</a></p>
<div class="admin-list">
<?php foreach ($allPosts as $item) { ?>
    <form method="post" class="admin-entry">
        <input type="hidden" name="token" value="<?php echo escape($_SESSION['token']); ?>">
        <input type="hidden" name="id" value="<?php echo (int) $item['post_id']; ?>">
        <h3><?php echo escape($item['title']); ?></h3>
        <p>By <?php echo escape($item['username']); ?> ·
            <a href="post.php?id=<?php echo (int) $item['post_id']; ?>">Open post</a> ·
            <a href="create-post.php?id=<?php echo (int) $item['post_id']; ?>">Edit or replace image</a>
        </p>
        <label>Visibility
            <select name="visibility">
                <option value="visible" <?php if ($item['visibility'] === 'visible') { echo 'selected'; } ?>>Visible</option>
                <option value="hidden" <?php if ($item['visibility'] === 'hidden') { echo 'selected'; } ?>>Hidden</option>
            </select>
        </label>
        <label class="inline-check"><input type="checkbox" name="is_hot" <?php if ($item['is_hot']) { echo 'checked'; } ?>>Hot picture</label>
        <label class="inline-check"><input type="checkbox" name="is_sticky" <?php if ($item['is_sticky']) { echo 'checked'; } ?>>Sticky picture</label>
        <button name="action" value="moderate">Save post</button>
    </form>
<?php } ?>
</div>

<h2>2. User management</h2>
<p>Open a user profile to edit its public information, or change account permissions here.</p>
<div class="admin-list">
<?php foreach ($allUsers as $person) { ?>
    <form method="post" class="admin-entry">
        <input type="hidden" name="token" value="<?php echo escape($_SESSION['token']); ?>">
        <input type="hidden" name="id" value="<?php echo (int) $person['user_id']; ?>">
        <h3><a href="profile.php?id=<?php echo (int) $person['user_id']; ?>"><?php echo escape($person['username']); ?></a></h3>
        <p><?php echo escape($person['email']); ?></p>
        <label>Access level
            <select name="role">
                <option value="member" <?php if ($person['role'] === 'member') { echo 'selected'; } ?>>Member</option>
                <option value="admin" <?php if ($person['role'] === 'admin') { echo 'selected'; } ?>>Owner / admin</option>
            </select>
        </label>
        <label class="inline-check"><input type="checkbox" name="banned" <?php if ($person['is_banned']) { echo 'checked'; } ?>>Blocked from signing in</label>
        <button name="action" value="access">Save account</button>
        <?php if ((int) $person['user_id'] !== (int) $currentUser['user_id']) { ?>
            <button name="action" value="delete_user" formnovalidate onclick="return confirm('Delete this account and its posts?')">Delete account</button>
        <?php } ?>
    </form>
<?php } ?>
</div>

<h2>3. Description, rules and contact details</h2>
<p>These content pages are stored in the database and appear automatically in the public navigation when published.</p>
<div class="admin-list">
<?php foreach ($editablePages as $item) { ?>
    <form method="post" class="admin-entry">
        <input type="hidden" name="token" value="<?php echo escape($_SESSION['token']); ?>">
        <input type="hidden" name="id" value="<?php echo (int) $item['page_id']; ?>">
        <h3><?php echo $item['page_id'] ? escape($item['title']) : 'Add a page'; ?></h3>
        <label>Page URL / slug <input name="slug" value="<?php echo escape($item['slug']); ?>" maxlength="80" required></label>
        <label>Title <input name="title" value="<?php echo escape($item['title']); ?>" maxlength="150" required></label>
        <label>Text <textarea name="body" maxlength="10000" required><?php echo escape($item['body']); ?></textarea></label>
        <label class="inline-check"><input type="checkbox" name="published" <?php if ($item['is_published']) { echo 'checked'; } ?>>Show this page to visitors</label>
        <button name="action" value="page">Save content</button>
        <?php if ($item['page_id']) { ?>
            <button name="action" value="delete_page" formnovalidate onclick="return confirm('Delete this page?')">Delete page</button>
        <?php } ?>
    </form>
<?php } ?>
</div>

<h2>4. Website settings and styling</h2>
<form method="post" class="admin-entry">
    <input type="hidden" name="token" value="<?php echo escape($_SESSION['token']); ?>">
    <label>Site name
        <input name="site_name" value="<?php echo escape($settings['site_name'] ?? 'SetupForge'); ?>" maxlength="60" required>
    </label>
    <label>Accent colour
        <input type="color" name="accent_color" value="<?php echo escape($settings['accent_color'] ?? '#28715b'); ?>">
    </label>
    <button name="action" value="settings">Save website settings</button>
</form>

<h2>5. Recent post changes</h2>
<p>The database keeps a small history when posts are created or updated.</p>
<?php if (!$recentHistory) { ?><p>No activity recorded yet.</p><?php } ?>
<div class="history-list">
<?php foreach (array_slice($recentHistory, 0, 15) as $record) { ?>
    <p>
        <?php echo escape($record['changed_at']); ?> ·
        <?php echo escape($record['event_type']); ?> ·
        <a href="post.php?id=<?php echo (int) $record['post_id']; ?>"><?php echo escape($record['title']); ?></a>
    </p>
<?php } ?>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>
