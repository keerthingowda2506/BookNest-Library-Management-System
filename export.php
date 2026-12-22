<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
requireLogin();

$statement = getPDO()->query('SELECT id, title, author, category, isbn, quantity, created_at FROM books ORDER BY id ASC');
$filename = 'booknest-books-' . date('Y-m-d') . '.csv';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

$output = fopen('php://output', 'w');
fwrite($output, "\xEF\xBB\xBF");
fputcsv($output, ['Book ID', 'Title', 'Author', 'Category', 'ISBN', 'Quantity', 'Created At']);
while ($row = $statement->fetch(PDO::FETCH_ASSOC)) {
    // Prefix formula-like values to reduce spreadsheet formula injection risk.
    foreach (['title', 'author', 'category', 'isbn'] as $field) {
        if (isset($row[$field]) && preg_match('/^[=+\-@]/', (string)$row[$field])) {
            $row[$field] = "'" . $row[$field];
        }
    }
    fputcsv($output, [$row['id'], $row['title'], $row['author'], $row['category'], $row['isbn'], $row['quantity'], $row['created_at']]);
}
fclose($output);
exit;
