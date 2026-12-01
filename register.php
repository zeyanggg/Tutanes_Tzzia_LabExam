<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

if (is_logged_in()) redirect('dashboard.php');

$errors = [];
$full_name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (!valid_csrf()) {
        $errors[] = 'Your session expired. Please refresh the page and try again.';
    }
    if ($full_name === '') {
        $errors[] = 'Please enter your full name.';
    } elseif (mb_strlen($full_name) > 100) {
        $errors[] = 'Your name must be 100 characters or fewer.';
    }
    if ($email === '') {
        $errors[] = 'Please enter your email address.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    } elseif (strlen($email) > 190) {
        $errors[] = 'Your email address is too long.';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Your password must be at least 8 characters long.';
    }
    if ($password !== $confirm_password) {
        $errors[] = 'Your passwords do not match.';
    }

    if (!$errors) {
        $check = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $check->execute([$email]);

        if ($check->fetch()) {
            $errors[] = 'An account with this email already exists. Please log in instead.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $insert = $pdo->prepare('INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)');
            $insert->execute([$full_name, $email, $hash]);
            $_SESSION['flash_success'] = 'Your account has been created! You can now log in.';
            redirect('login.php');
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create account | Mallow</title>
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
            <h1>Create an account</h1>
            <p>Join us! It only takes a minute.</p>
        </div>

        <?php if ($errors): ?>
            <div class="alert alert-error" role="alert">
                <ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="register.php" novalidate>
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <label for="full_name">Full name</label>
            <input id="full_name" name="full_name" type="text" maxlength="100"
                   placeholder="Enter your full name" value="<?= e($full_name) ?>" autocomplete="name" required>

            <label for="email">Email address</label>
            <input id="email" name="email" type="email" maxlength="190"
                   placeholder="you@example.com" value="<?= e($email) ?>" autocomplete="email" required>

            <label for="password">Password</label>
            <div class="password-wrap">
                <input id="password" name="password" type="password" placeholder="At least 8 characters"
                       autocomplete="new-password" minlength="8" required>
                <button class="toggle-password" type="button" data-toggle="password" aria-label="Show password">Show</button>
            </div>

            <label for="confirm_password">Confirm password</label>
            <div class="password-wrap">
                <input id="confirm_password" name="confirm_password" type="password"
                       placeholder="Enter your password again" autocomplete="new-password" required>
                <button class="toggle-password" type="button" data-toggle="confirm_password" aria-label="Show confirmation password">Show</button>
            </div>

            <button class="primary-button" type="submit">Create account</button>
        </form>
        <p class="switch-page">Already have an account? <a href="login.php">Log in</a></p>
    </section>
    <footer>Made with a little sweetness ♡</footer>
</main>
</body>
</html>
