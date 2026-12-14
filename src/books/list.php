<?php

if (!defined('APP_BOOTSTRAPPED')) {
    define('APP_BOOTSTRAPPED', true);
}

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../helpers/escape.php';

$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
$search = '';
$error = '';
if (array_key_exists('search', $_GET)) {
    if (is_string($_GET['search'])) {
        $search = trim($_GET['search']);
    } else {
        $error = 'Search text must be a single value.';
    }
}

$categoryValue = '';
if (array_key_exists('category_id', $_GET)) {
    if (is_string($_GET['category_id'])) {
        $categoryValue = $_GET['category_id'];
    } else {
        $error = 'Choose a single category to filter books.';
    }
}
$categoryId = null;

if ($categoryValue !== '') {
    $categoryId = filter_var($categoryValue, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1],
    ]);

    $knownCategoryIds = array_map('intval', array_column($categories, 'id'));
    if ($categoryId === false || !in_array($categoryId, $knownCategoryIds, true)) {
        $categoryId = null;
        $error = 'Choose a category from the list to filter books.';
    }
}

$conditions = [];
$parameters = [];

if ($search !== '') {
    $conditions[] = '(b.title LIKE :title_search OR b.author LIKE :author_search)';
    $parameters['title_search'] = '%' . $search . '%';
    $parameters['author_search'] = '%' . $search . '%';
}

if ($categoryId !== null) {
    $conditions[] = 'b.category_id = :category_id';
    $parameters['category_id'] = $categoryId;
}

$sql = 'SELECT b.id, b.title, b.author, b.isbn, c.name AS category, '
    . 'b.year_published, b.quantity '
    . 'FROM books b LEFT JOIN categories c ON c.id = b.category_id';

if ($conditions !== []) {
    $sql .= ' WHERE ' . implode(' AND ', $conditions);
}

$sql .= ' ORDER BY b.title, b.id';
$statement = $pdo->prepare($sql);
$statement->execute($parameters);
$books = $statement->fetchAll();

$updated = isset($_GET['updated']) && $_GET['updated'] === '1';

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
        <header class="page-header">
            <div>
                <h1>Book Management System</h1>
            </div>
        </header>

        <?php if ($updated): ?>
            <p class="notice notice-success" role="status">Book details updated.</p>
        <?php endif; ?>

        <?php if ($error !== ''): ?>
            <p class="notice notice-error" role="alert"><?= escapeHtml($error) ?></p>
        <?php endif; ?>

        <form class="panel search-form" method="get" action="/books/list.php">
            <div class="field search-field">
                <label for="search">Search by title or author</label>
                <input
                    id="search"
                    name="search"
                    type="search"
                    value="<?= escapeHtml($search) ?>"
                    placeholder="Enter a title or author"
                >
            </div>

            <div class="field">
                <label for="category_id">Category</label>
                <select id="category_id" name="category_id">
                    <option value="">All categories</option>
                    <?php foreach ($categories as $category): ?>
                        <option
                            value="<?= (int) $category['id'] ?>"
                            <?= $categoryId === (int) $category['id'] ? 'selected' : '' ?>
                        ><?= escapeHtml($category['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-actions">
                <button class="button" type="submit">Search</button>
                <a class="button button-secondary" href="/books/list.php">Clear</a>
            </div>
        </form>

        <section class="panel" aria-labelledby="book-list-heading">
            <div class="section-heading">
                <div>
                    <h2 id="book-list-heading">Books</h2>
                    <p class="muted"><?= count($books) ?> result<?= count($books) === 1 ? '' : 's' ?></p>
                </div>
            </div>

            <?php if ($books === []): ?>
                <p class="empty-state">No books match your search.</p>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th scope="col">Title</th>
                                <th scope="col">Author</th>
                                <th scope="col">ISBN</th>
                                <th scope="col">Category</th>
                                <th scope="col">Year</th>
                                <th scope="col">Quantity</th>
                                <th scope="col"><span class="visually-hidden">Actions</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($books as $book): ?>
                                <tr>
                                    <td data-label="Title"><?= escapeHtml($book['title']) ?></td>
                                    <td data-label="Author"><?= escapeHtml($book['author']) ?></td>
                                    <td data-label="ISBN"><?= escapeHtml($book['isbn']) ?></td>
                                    <td data-label="Category"><?= escapeHtml($book['category'] ?? 'Uncategorized') ?></td>
                                    <td data-label="Year"><?= $book['year_published'] === null ? '&mdash;' : escapeHtml($book['year_published']) ?></td>
                                    <td data-label="Quantity"><?= escapeHtml($book['quantity']) ?></td>
                                    <td data-label="Actions">
                                        <a class="button button-small button-secondary"
                                           href="/books/edit.php?id=<?= (int) $book['id'] ?>">Edit</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
