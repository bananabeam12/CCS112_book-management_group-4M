<?php

require_once __DIR__ . '/../config/db.php';

$search = isset($_GET['search']) && is_string($_GET['search'])
    ? trim($_GET['search'])
    : '';

// Get categories, optionally filtered by name.
if ($search !== '') {
    $sql = "SELECT * FROM categories WHERE name LIKE :search ORDER BY name ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['search' => '%' . $search . '%']);
} else {
    $sql = "SELECT * FROM categories ORDER BY name ASC";
    $stmt = $pdo->query($sql);
}

$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories | Book Management System</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <script src="/assets/js/books.js" defer></script>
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
    <?php elseif (isset($_GET['updated'])): ?>
        <p class="notice notice-success" role="status">Category updated successfully.</p>
    <?php elseif (isset($_GET['deleted']) && $_GET['deleted'] === 'success'): ?>
        <p class="notice notice-success" role="status">Category deleted successfully.</p>
    <?php elseif (isset($_GET['error'])): ?>
        <?php
        $categoryDeleteErrors = [
            'invalid_id' => 'The category could not be deleted because its ID was invalid.',
            'not_found' => 'The category was not found or was already deleted.',
            'delete_failed' => 'The category could not be deleted. Please try again.',
        ];
        $errorCode = is_string($_GET['error']) ? $_GET['error'] : '';
        $deleteError = $categoryDeleteErrors[$errorCode] ?? null;
        ?>
        <?php if ($deleteError !== null): ?>
            <p class="notice notice-error" role="alert"><?= htmlspecialchars($deleteError) ?></p>
        <?php endif; ?>
    <?php endif; ?>

        <section class="panel">
            <div class="section-heading">
                <div>
                    <h2>Book categories</h2>
                    <p class="muted"><?= count($categories) ?> <?= count($categories) === 1 ? 'category' : 'categories' ?></p>
                </div>
            </div>

            <form class="search-form category-search-form" method="get" action="/categories/list.php">
                <div class="field">
                    <label for="category-search">Search categories</label>
                    <input
                        id="category-search"
                        type="search"
                        name="search"
                        value="<?= htmlspecialchars($search, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
                        placeholder="Search by category name"
                    >
                </div>
                <div class="form-actions">
                    <button class="button" type="submit">Search</button>
                    <?php if ($search !== ''): ?>
                        <a class="button button-secondary" href="/categories/list.php">Clear</a>
                    <?php endif; ?>
                </div>
            </form>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Category name</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (count($categories) > 0): ?>
                        <?php foreach ($categories as $category): ?>
                            <tr>
                                <td data-label="ID"><?= htmlspecialchars((string) $category['id']) ?></td>
                                <td data-label="Category name"><?= htmlspecialchars($category['name']) ?></td>
                                <td data-label="Actions">
                                    <div class="table-actions">
                                        <a class="button button-secondary button-small"
                                           href="/categories/edit.php?id=<?= (int) $category['id'] ?>">Edit</a>
                                        <form class="inline-form" action="/categories/delete.php" method="post"
                                              data-confirm="Delete this category? Books in it will become uncategorized.">
                                            <input type="hidden" name="id" value="<?= (int) $category['id'] ?>">
                                            <button class="button button-danger button-small" type="submit"
                                                    aria-label="Delete category: <?= htmlspecialchars($category['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <?php if ($search !== ''): ?>
                            <tr><td class="empty-state" colspan="3">No categories match your search.</td></tr>
                        <?php else: ?>
                            <tr><td class="empty-state" colspan="3">No categories found. Add a category to get started.</td></tr>
                        <?php endif; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

</body>
</html>
