<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
requireLogin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) redirect('dashboard.php');

$pdo = getPDO();
$statement = $pdo->prepare('SELECT * FROM books WHERE id = ?');
$statement->execute([$id]);
$book = $statement->fetch();
if (!$book) {
    setFlash('error', 'Book not found.');
    redirect('dashboard.php');
}

$errors = [];
$title = $book['title']; $author = $book['author']; $category = $book['category'];
$isbn = $book['isbn'] ?? ''; $quantity = (string)$book['quantity'];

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
            $update = $pdo->prepare('UPDATE books SET title=?, author=?, category=?, isbn=?, quantity=? WHERE id=?');
            $update->execute([$title, $author, $category, $isbn !== '' ? $isbn : null, (int)$quantity, $id]);
            setFlash('success', 'Book updated successfully.');
            redirect('dashboard.php');
        } catch (PDOException $exception) {
            $errors[] = $exception->getCode() === '23000' ? 'That ISBN already exists.' : 'Could not update the book.';
        }
    }
}

$pageTitle = 'Edit Book';
require __DIR__ . '/includes/header.php';
?>
<div class="form-card">
    <a class="back-link" href="dashboard.php">← Back to dashboard</a>
    <h1>Edit book</h1><p class="muted">Update the details for this book.</p>
    <?php foreach ($errors as $error): ?><div class="alert error"><?= e($error) ?></div><?php endforeach; ?>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <label>Book title *</label><input name="title" required maxlength="150" value="<?= e($title) ?>">
        <label>Author *</label><input name="author" required maxlength="120" value="<?= e($author) ?>">
        <label>Category *</label><input name="category" required maxlength="80" value="<?= e($category) ?>">
        <label>ISBN (optional)</label><input name="isbn" maxlength="30" value="<?= e($isbn) ?>">
        <label>Number of copies *</label><input type="number" name="quantity" min="0" max="100000" required value="<?= e($quantity) ?>">
        <div class="form-actions"><a class="button secondary" href="dashboard.php">Cancel</a><button class="button" type="submit">Update book</button></div>
    </form>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
