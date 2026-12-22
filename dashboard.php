<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
requireLogin();

$pdo = getPDO();
$search = trim($_GET['search'] ?? '');
$sql = 'SELECT id, title, author, category, isbn, quantity, created_at FROM books';
$params = [];
if ($search !== '') {
    $sql .= ' WHERE title LIKE ? OR author LIKE ? OR category LIKE ? OR isbn LIKE ?';
    $term = '%' . $search . '%';
    $params = [$term, $term, $term, $term];
}
$sql .= ' ORDER BY created_at DESC, id DESC';
$statement = $pdo->prepare($sql);
$statement->execute($params);
$books = $statement->fetchAll();

$totalBooks = (int)$pdo->query('SELECT COUNT(*) FROM books')->fetchColumn();
$totalCopies = (int)$pdo->query('SELECT COALESCE(SUM(quantity), 0) FROM books')->fetchColumn();

$pageTitle = 'Dashboard';
require __DIR__ . '/includes/header.php';
?>
<div class="page-heading">
    <div><p class="eyebrow">LIBRARY OVERVIEW</p><h1>Book dashboard</h1>
    <p class="muted">Hello, <?= e($_SESSION['admin_username'] ?? 'Admin') ?>. Manage your collection here.</p></div>
    <a class="button" href="book_add.php">+ Add a book</a>
</div>
<div class="stats">
    <div class="stat-card"><span>Total titles</span><strong><?= $totalBooks ?></strong></div>
    <div class="stat-card"><span>Total copies</span><strong><?= $totalCopies ?></strong></div>
</div>
<section class="panel">
    <div class="panel-heading"><h2>Book collection</h2>
        <form class="search-form" method="get">
            <input type="search" name="search" placeholder="Search title, author, category..." value="<?= e($search) ?>">
            <button class="button secondary" type="submit">Search</button>
            <?php if ($search !== ''): ?><a class="text-link" href="dashboard.php">Clear</a><?php endif; ?>
        </form>
    </div>
    <?php if (!$books): ?>
        <div class="empty-state"><h3>No books found</h3><p>Add a book or change your search.</p></div>
    <?php else: ?>
    <div class="table-wrap"><table>
        <thead><tr><th>Book</th><th>Author</th><th>Category</th><th>ISBN</th><th>Copies</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($books as $book): ?>
            <tr>
                <td data-label="Book"><strong><?= e($book['title']) ?></strong></td>
                <td data-label="Author"><?= e($book['author']) ?></td>
                <td data-label="Category"><span class="tag"><?= e($book['category']) ?></span></td>
                <td data-label="ISBN"><?= e($book['isbn'] ?: '—') ?></td>
                <td data-label="Copies"><?= (int)$book['quantity'] ?></td>
                <td data-label="Actions" class="actions">
                    <a href="book_edit.php?id=<?= (int)$book['id'] ?>">Edit</a>
                    <form method="post" action="book_delete.php" onsubmit="return confirm('Delete this book?');">
                        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                        <input type="hidden" name="id" value="<?= (int)$book['id'] ?>">
                        <button class="link-danger" type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
