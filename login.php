<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

if (isLoggedIn()) {
    redirect('dashboard.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Enter both username and password.';
    } else {
        try {
            $statement = getPDO()->prepare('SELECT id, username, password_hash FROM admins WHERE username = ?');
            $statement->execute([$username]);
            $admin = $statement->fetch();

            if ($admin && password_verify($password, $admin['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['admin_id'] = (int)$admin['id'];
                $_SESSION['admin_username'] = $admin['username'];
                setFlash('success', 'Welcome back!');
                redirect('dashboard.php');
            }
            $error = 'Invalid username or password.';
        } catch (PDOException $exception) {
            $error = 'Database connection failed. Complete the setup steps in README.md.';
        }
    }
}

$pageTitle = 'Admin Login';
require __DIR__ . '/includes/header.php';
?>
<section class="auth-card">
    <p class="eyebrow">LIBRARY INVENTORY</p>
    <h1>Welcome to BookNest</h1>
    <p class="muted">Sign in to manage your library collection.</p>
    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <label>Username</label>
        <input type="text" name="username" required maxlength="60" autocomplete="username">
        <label>Password</label>
        <input type="password" name="password" required autocomplete="current-password">
        <button class="button full" type="submit">Sign in</button>
    </form>
    <p class="hint">Default account is listed in the README setup instructions.</p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
