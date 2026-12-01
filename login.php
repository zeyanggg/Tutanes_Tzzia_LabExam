<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

if (is_logged_in()) redirect('dashboard.php');

$errors = [];
$email = '';
$success = $_SESSION['flash_success'] ?? '';
unset($_SESSION['flash_success']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!valid_csrf()) {
        $errors[] = 'Your session expired. Please refresh the page and try again.';
    }
    if ($email === '' || $password === '') {
        $errors[] = 'Please enter both your email address and password.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare('SELECT id, full_name, email, password FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password'])) {
            $errors[] = 'The email or password you entered is incorrect.';
        } else {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            redirect('dashboard.php');
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log in | Mallow</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <script src="js/script.js" defer></script>
</head>
<body>
<main class="page-shell">
    <section class="auth-card">
        <a class="brand" href="login.php">mallow<span>♡</span></a>
        <p class="tagline">A little place for you.</p>
        <div class="form-heading">
            <h1>Welcome back!</h1>
            <p>Please enter your details to sign in.</p>
        </div>

        <?php if ($success): ?><div class="alert alert-success" role="status"><?= e($success) ?></div><?php endif; ?>
        <?php if ($errors): ?>
            <div class="alert alert-error" role="alert">
                <ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php" novalidate>
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <label for="email">Email address</label>
            <input id="email" name="email" type="email" maxlength="190"
                   placeholder="you@gmail.com" value="<?= e($email) ?>" autocomplete="email" required>

            <label for="password">Password</label>
            <div class="password-wrap">
                <input id="password" name="password" type="password" placeholder="Enter your password"
                       autocomplete="current-password" required>
                <button class="toggle-password" type="button" data-toggle="password" aria-label="Show password">Show</button>
            </div>

            <button class="primary-button" type="submit">Log in</button>
        </form>
        <p class="switch-page">Don't have an account? <a href="register.php">Create one</a></p>
    </section>
    <footer>Made with a little sweetness ♡</footer>
</main>
</body>
</html>
