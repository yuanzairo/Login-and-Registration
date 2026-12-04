<?php
declare(strict_types=1);
require __DIR__ . '/../src/bootstrap.php';

$user = current_user();

if (!$user) {
    redirect('login.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <main class="card">
        <h1>Welcome</h1>
        <p class="lead">You're signed in as <strong><?= e($user['email']) ?></strong></p>

        <form method="post" action="logout.php">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <button type="submit">Logout</button>
        </form>
    </main>
</body>
</html>
