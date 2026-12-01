<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_login();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your space | Mallow</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<main class="page-shell">
    <section class="auth-card dashboard-card">
        <a class="brand" href="dashboard.php">mallow<span>♡</span></a>
        <p class="tagline">A little place for you.</p>
        <div class="welcome-mark">♡</div>
        <div class="form-heading">
            <h1>Hello, <?= e($_SESSION['user_name'] ?? 'there') ?>!</h1>
            <p>You are successfully logged in. Welcome to your little space.</p>
        </div>
        <a class="primary-button button-link" href="logout.php">Log out</a>
    </section>
    <footer>Made with a little sweetness ♡</footer>
</main>
</body>
</html>
