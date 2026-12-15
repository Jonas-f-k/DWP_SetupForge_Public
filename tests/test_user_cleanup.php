<?php
// Run only against a disposable test database, never the live site.
require __DIR__ . '/../models/User.php';
require __DIR__ . '/../models/Post.php';

$host = getenv('DB_HOST') ?: '127.0.0.1';
$name = getenv('DB_NAME') ?: 'setupforge_test';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') ?: 'root';
if ($name !== 'setupforge_test') {
    exit("Refusing to run destructive test outside setupforge_test.\n");
}
$db = new PDO("mysql:host=$host;dbname=$name;charset=utf8mb4", $user, $pass);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
$users = new User($db);
$posts = new Post($db);

function expect($result, $message)
{
    if (!$result) {
        throw new RuntimeException($message);
    }
}

$suffix = bin2hex(random_bytes(4));
$target = (int) $users->create('cleanup_' . $suffix, 'cleanup_' . $suffix . '@example.com', 'testpass1234');
$other = (int) $users->create('other_' . $suffix, 'other_' . $suffix . '@example.com', 'testpass1234');

$targetPost = (int) $posts->create($target, 1, 'Delete my post', 'Some text', 'assets/sample-1.svg');
$otherPost = (int) $posts->create($other, 1, 'Keep this other post', 'Keep', 'assets/sample-2.svg');
$posts->addComment($target, $otherPost, 'Target commenting on another person');
$posts->addComment($other, $targetPost, 'Other person commenting on target post');
$posts->like($target, $otherPost);
$posts->like($other, $targetPost);

expect((int) $db->query("SELECT COUNT(*) FROM post_history WHERE post_id = $targetPost")->fetchColumn() === 1, 'Trigger did not create history');
$users->clearContent($target);
expect((bool) $users->find($target), 'Clearing content unexpectedly deleted the account');
expect((bool) $posts->find($otherPost), 'Clearing content deleted someone else\'s post');
foreach (['posts', 'comments', 'likes'] as $table) {
    $query = $db->prepare("SELECT COUNT(*) FROM $table WHERE user_id = ?");
    $query->execute([$target]);
    expect((int) $query->fetchColumn() === 0, 'Content remained in ' . $table);
}
foreach (['comments', 'likes', 'post_history'] as $table) {
    $query = $db->prepare("SELECT COUNT(*) FROM $table WHERE post_id = ?");
    $query->execute([$targetPost]);
    expect((int) $query->fetchColumn() === 0, 'Dependent records remained in ' . $table);
}
$users->delete($target);
expect(!$users->find($target), 'Full delete left the account');
expect((bool) $users->find($other), 'Full delete changed another account');
echo "User cleanup integration tests passed.\n";
