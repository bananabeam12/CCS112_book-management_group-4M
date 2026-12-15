<?php

require_once __DIR__ . '/../config/db.php';

// Get all categories
$sql = "SELECT * FROM categories ORDER BY name ASC";
$stmt = $pdo->query($sql);

$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories | Book Management System</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>

<body>
    <main class="page">
        <nav class="page-nav" aria-label="Main navigation">
            <a class="nav-link" href="/books/list.php">Books</a>
            <a class="nav-link nav-link-active" href="/categories/list.php" aria-current="page">Categories</a>
        </nav>

        <header class="page-header">
            <div>
                <p class="eyebrow">Library management</p>
                <h1>Categories</h1>
                <p class="intro">Organize books into easy-to-browse groups.</p>
            </div>
            <a class="button" href="/categories/add.php">+ Add category</a>
        </header>

    <?php if (isset($_GET['added'])): ?>
        <p class="notice notice-success" role="status">Category added successfully.</p>
    <?php endif; ?>

        <section class="panel">
            <div class="section-heading">
                <div>
                    <h2>Book categories</h2>
                    <p class="muted"><?= count($categories) ?> <?= count($categories) === 1 ? 'category' : 'categories' ?></p>
                </div>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Category name</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (count($categories) > 0): ?>
                        <?php foreach ($categories as $category): ?>
                            <tr>
                                <td data-label="ID"><?= htmlspecialchars((string) $category['id']) ?></td>
                                <td data-label="Category name"><?= htmlspecialchars($category['name']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td class="empty-state" colspan="2">No categories found. Add a category to get started.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

</body>
</html>
