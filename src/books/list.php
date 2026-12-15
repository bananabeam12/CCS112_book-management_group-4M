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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Books | Book Management System</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <main class="page">
        <nav class="page-nav" aria-label="Main navigation">
            <a class="nav-link nav-link-active" href="/books/list.php" aria-current="page">Books</a>
            <a class="nav-link" href="/categories/list.php">Categories</a>
        </nav>

        <header class="page-header">
            <div>
                <p class="eyebrow">Library management</p>
                <h1>Books</h1>
                <p class="intro">Browse and manage the books in your collection.</p>
            </div>
            <a class="button" href="/books/add.php">+ Add book</a>
        </header>

    <?php if (isset($_GET['added'])): ?>
        <p class="notice notice-success" role="status">Book added successfully.</p>
    <?php elseif (isset($_GET['updated'])): ?>
        <p class="notice notice-success" role="status">Book updated successfully.</p>
    <?php endif; ?>

        <section class="panel">
            <div class="section-heading">
                <div>
                    <h2>Book inventory</h2>
                    <p class="muted"><?= count($books) ?> <?= count($books) === 1 ? 'book' : 'books' ?></p>
                </div>
            </div>

            <div class="table-wrap">
                <table>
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
                        <tr><td class="empty-state" colspan="8">No books found. Add a book to get started.</td></tr>
                    <?php endif; ?>

                    <?php foreach ($books as $b): ?>
                        <tr>
                            <td data-label="ID"><?= (int)$b['id'] ?></td>
                            <td data-label="Title"><?= htmlspecialchars($b['title']) ?></td>
                            <td data-label="Author"><?= htmlspecialchars($b['author']) ?></td>
                            <td data-label="ISBN"><?= htmlspecialchars($b['isbn']) ?></td>
                            <td data-label="Category"><?= htmlspecialchars($b['category'] ?? 'Uncategorized') ?></td>
                            <td data-label="Year"><?= htmlspecialchars((string)$b['year_published']) ?></td>
                            <td data-label="Qty"><?= (int)$b['quantity'] ?></td>
                            <td data-label="Actions"><span class="muted">&mdash;</span></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
