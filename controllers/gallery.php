<?php
$search = trim((string) ($_GET['q'] ?? ''));
$category = max(0, (int) ($_GET['category'] ?? 0));
$sort = (string) ($_GET['sort'] ?? 'newest');
$categories = $posts->categories();
$list = $posts->browse($category, $search, $sort);
