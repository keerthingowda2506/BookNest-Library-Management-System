<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('dashboard.php');
}
verifyCsrf();

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if ($id) {
    $statement = getPDO()->prepare('DELETE FROM books WHERE id = ?');
    $statement->execute([$id]);
    setFlash('success', 'Book deleted.');
} else {
    setFlash('error', 'Invalid book selected.');
}
redirect('dashboard.php');
