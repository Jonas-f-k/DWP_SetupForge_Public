<?php
$error = '';
// Basic per-session login cooldown. A more public-facing system would also limit by IP.
if (($_SESSION['login_pause_until'] ?? 0) <= time()) {
    unset($_SESSION['login_pause_until']);
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkToken();
    if (!empty($_SESSION['login_pause_until'])) {
        $error = 'Too many login attempts. Please try again in a few minutes.';
    } else {
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $user = $users->login($email, $password);

        if ($user) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['token'] = bin2hex(random_bytes(32));
            $_SESSION['login_attempts'] = 0;
            unset($_SESSION['login_pause_until']);
            header('Location: index.php');
            exit;
        }
        $_SESSION['login_attempts'] = ($_SESSION['login_attempts'] ?? 0) + 1;
        if ($_SESSION['login_attempts'] >= 5) {
            $_SESSION['login_pause_until'] = time() + 300;
            $_SESSION['login_attempts'] = 0;
        }
        $error = 'Email or password incorrect, or account unavailable.';
    }
}
