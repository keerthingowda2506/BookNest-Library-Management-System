<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
requireLogin();

$errors = [];
$title = $author = $category = $isbn = '';
$quantity = '1';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $isbn = trim($_POST['isbn'] ?? '');
    $quantity = trim($_POST['quantity'] ?? '1');

    if ($title === '' || mb_strlen($title) > 150) $errors[] = 'Enter a title (maximum 150 characters).';
    if ($author === '' || mb_strlen($author) > 120) $errors[] = 'Enter an author (maximum 120 characters).';
    if ($category === '' || mb_strlen($category) > 80) $errors[] = 'Enter a category (maximum 80 characters).';
    if (!ctype_digit($quantity) || (int)$quantity < 0 || (int)$quantity > 100000) $errors[] = 'Quantity must be a whole number from 0 to 100000.';
    if (mb_strlen($isbn) > 30) $errors[] = 'ISBN must be 30 characters or fewer.';

    if (!$errors) {
        try {
            $statement = getPDO()->prepare('INSERT INTO books (title, author, category, isbn, quantity) VALUES (?, ?, ?, ?, ?)');
            $statement->execute([$title, $author, $category, $isbn !== '' ? $isbn : null, (int)$quantity]);
            setFlash('success', 'Book added successfully.');
            redirect('dashboard.php');
        } catch (PDOException $exception) {
            $errors[] = $exception->getCode() === '23000' ? 'That ISBN already exists. Use a different ISBN.' : 'Could not save the book. Check your database connection.';
        }
    }
}

$pageTitle = 'Add Book';
require __DIR__ . '/includes/header.php';
?>
<div class="form-card">
    <a class="back-link" href="dashboard.php">← Back to dashboard</a>
    <h1>Add a book</h1><p class="muted">Enter the book details below.</p>
    <?php foreach ($errors as $error): ?><div class="alert error"><?= e($error) ?></div><?php endforeach; ?>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <label>Book title *</label><input name="title" required maxlength="150" value="<?= e($title) ?>">
        <label>Author *</label><input name="author" required maxlength="120" value="<?= e($author) ?>">
        <label>Category *</label><input name="category" required maxlength="80" placeholder="e.g. Fiction, Science" value="<?= e($category) ?>">
        <label>ISBN (optional)</label><input name="isbn" maxlength="30" value="<?= e($isbn) ?>">
        <label>Number of copies *</label><input type="number" name="quantity" min="0" max="100000" required value="<?= e($quantity) ?>">
        <div class="form-actions"><a class="button secondary" href="dashboard.php">Cancel</a><button class="button" type="submit">Save book</button></div>
    </form>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
