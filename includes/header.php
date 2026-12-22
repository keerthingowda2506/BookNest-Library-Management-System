<?php
$pageTitle = $pageTitle ?? 'BookNest';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | BookNest</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="<?= isLoggedIn() ? 'dashboard.php' : 'login.php' ?>">BookNest</a>
    <?php if (isLoggedIn()): ?>
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="book_add.php">Add book</a>
            <a href="export.php">Export CSV</a>
            <a href="logout.php">Logout</a>
        </nav>
    <?php endif; ?>
</header>
<main class="container">
<?php if ($flash = getFlash()): ?>
    <div class="alert <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
<?php endif; ?>
