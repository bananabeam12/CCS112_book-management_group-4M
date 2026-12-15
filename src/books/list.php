<?php
require_once __DIR__ . '/../config/db.php';

$stmt = $pdo->query(
    "SELECT b.id, b.title, b.author, b.isbn, b.year_published, b.quantity,
            c.name AS category
     FROM books b
     LEFT JOIN categories c ON c.id = b.category_id
     ORDER BY b.created_at DESC, b.id DESC"
);
$books = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Books</title>
</head>
<body>
    <h1>Books</h1>
    <?php if (isset($_GET['added'])): ?>
        <p style="color:green">Book added successfully.</p>
    <?php endif; ?>
    <a href="add.php">+ Add Book</a>
    <br><br>

    <table border="1" cellpadding="6">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Author</th>
                <th>ISBN</th>
                <th>Category</th>
                <th>Year</th>
                <th>Qty</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if (!$books): ?>
            <tr><td colspan="8">No books found.</td></tr>
        <?php endif; ?>

        <?php foreach ($books as $b): ?>
            <tr>
                <td><?= (int)$b['id'] ?></td>
                <td><?= htmlspecialchars($b['title']) ?></td>
                <td><?= htmlspecialchars($b['author']) ?></td>
                <td><?= htmlspecialchars($b['isbn']) ?></td>
                <td><?= htmlspecialchars($b['category'] ?? 'Uncategorized') ?></td>
                <td><?= htmlspecialchars((string)$b['year_published']) ?></td>
                <td><?= (int)$b['quantity'] ?></td>
                <td>
                    <!-- Edit and Delete links will be added by teammates -->
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
