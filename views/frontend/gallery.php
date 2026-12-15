<?php require __DIR__ . '/../partials/header.php'; ?>

<h1>Explore setups</h1>
<p>Find pictures by category, title or description.</p>
<form method="get" class="browse-form">
    <label>Search
        <input type="search" name="q" value="<?php echo escape($search); ?>" maxlength="100" placeholder="Desk, keyboard, monitors...">
    </label>
    <label>Category
        <select name="category">
            <option value="0">All categories</option>
            <?php foreach ($categories as $cat) { ?>
                <option value="<?php echo (int) $cat['category_id']; ?>" <?php if ($category == $cat['category_id']) { echo 'selected'; } ?>><?php echo escape($cat['name']); ?></option>
            <?php } ?>
        </select>
    </label>
    <label>Sort by
        <select name="sort">
            <option value="newest" <?php if ($sort === 'newest') { echo 'selected'; } ?>>Newest</option>
            <option value="oldest" <?php if ($sort === 'oldest') { echo 'selected'; } ?>>Oldest</option>
            <option value="popular" <?php if ($sort === 'popular') { echo 'selected'; } ?>>Most liked</option>
        </select>
    </label>
    <button>Find setups</button>
    <a href="gallery.php">Clear</a>
</form>
<?php require __DIR__ . '/../partials/cards.php'; ?>
<?php require __DIR__ . '/../partials/footer.php'; ?>
