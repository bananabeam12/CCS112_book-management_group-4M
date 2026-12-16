<?php

if (!defined('APP_BOOTSTRAPPED')) {
    define('APP_BOOTSTRAPPED', true);
}

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../helpers/escape.php';

if (!in_array($_SERVER['REQUEST_METHOD'], ['GET', 'POST'], true)) {
    http_response_code(405);
    header('Allow: GET, POST');
    exit('Method not allowed.');
}

$idValue = isset($_GET['id']) && is_string($_GET['id']) ? $_GET['id'] : '';
$bookId = filter_var($idValue, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);

if ($bookId === false) {
    http_response_code(400);
    $pageError = 'A valid book ID is required.';
    $book = null;
} else {
    $bookStatement = $pdo->prepare(
        'SELECT id, title, author, isbn, category_id, year_published, quantity '
        . 'FROM books WHERE id = :id'
    );
    $bookStatement->execute(['id' => $bookId]);
    $book = $bookStatement->fetch();

    if ($book === false) {
        http_response_code(404);
        $pageError = 'The requested book could not be found.';
    }
}

$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
$errors = [];
$formValues = $book ?? [
    'title' => '',
    'author' => '',
    'isbn' => '',
    'category_id' => '',
    'year_published' => '',
    'quantity' => 0,
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $book !== null) {
    foreach (['title', 'author', 'isbn', 'category_id', 'year_published', 'quantity'] as $field) {
        $formValues[$field] = isset($_POST[$field]) && is_string($_POST[$field])
            ? trim($_POST[$field])
            : '';
    }

    foreach (['title' => 'Title', 'author' => 'Author', 'isbn' => 'ISBN'] as $field => $label) {
        if ($formValues[$field] === '') {
            $errors[] = $label . ' is required.';
        }
    }

    $categoryId = null;
    if ($formValues['category_id'] !== '') {
        $categoryId = filter_var($formValues['category_id'], FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);

        $knownCategoryIds = array_map('intval', array_column($categories, 'id'));
        if ($categoryId === false || !in_array($categoryId, $knownCategoryIds, true)) {
            $errors[] = 'Choose a category from the list.';
        }
    }

    $yearPublished = null;
    if ($formValues['year_published'] !== '') {
        $yearPublished = filter_var($formValues['year_published'], FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);

        if ($yearPublished === false) {
            $errors[] = 'Year published must be a positive whole number or left blank.';
        }
    }

    $quantity = filter_var($formValues['quantity'], FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 0],
    ]);

    if ($quantity === false) {
        $errors[] = 'Quantity must be zero or a positive whole number.';
    }

    if ($errors === []) {
        $updateStatement = $pdo->prepare(
            'UPDATE books SET title = :title, author = :author, isbn = :isbn, '
            . 'category_id = :category_id, year_published = :year_published, '
            . 'quantity = :quantity WHERE id = :id'
        );
        $updateStatement->execute([
            'title' => $formValues['title'],
            'author' => $formValues['author'],
            'isbn' => $formValues['isbn'],
            'category_id' => $categoryId,
            'year_published' => $yearPublished,
            'quantity' => $quantity,
            'id' => $bookId,
        ]);

        header('Location: /books/list.php?updated=1', true, 303);
        exit;
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Book | Book Management System</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <script src="/assets/js/books.js" defer></script>
</head>
<body>
    <main class="page page-narrow">
        <nav class="page-nav" aria-label="Main navigation">
            <a class="nav-link" href="/books/list.php">Books</a>
            <a class="nav-link" href="/categories/list.php">Categories</a>
        </nav>
        <a class="back-link" href="/books/list.php">&larr; Back to books</a>
        <header class="page-header">
            <div>
                <p class="eyebrow">Book details</p>
                <h1>Edit Book</h1>
                <p class="intro">Update the information and save your changes.</p>
            </div>
        </header>

        <?php if (isset($pageError)): ?>
            <p class="notice notice-error" role="alert"><?= escapeHtml($pageError) ?></p>
        <?php elseif ($errors !== []): ?>
            <div class="notice notice-error" role="alert">
                <p>Please correct the following:</p>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= escapeHtml($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php else: ?>
            <form class="panel edit-form" method="post" action="/books/edit.php?id=<?= (int) $book['id'] ?>"
                  data-book-edit-form>
                <div class="field">
                    <label for="title">Title <span aria-hidden="true">*</span></label>
                    <input id="title" name="title" type="text" maxlength="255" required
                           value="<?= escapeHtml($formValues['title']) ?>">
                </div>

                <div class="field">
                    <label for="author">Author <span aria-hidden="true">*</span></label>
                    <input id="author" name="author" type="text" maxlength="255" required
                           value="<?= escapeHtml($formValues['author']) ?>">
                </div>

                <div class="field">
                    <label for="isbn">ISBN <span aria-hidden="true">*</span></label>
                    <input id="isbn" name="isbn" type="text" maxlength="50" required
                           value="<?= escapeHtml($formValues['isbn']) ?>">
                </div>

                <div class="field">
                    <label for="category_id">Category</label>
                    <select id="category_id" name="category_id">
                        <option value="">Uncategorized</option>
                        <?php foreach ($categories as $category): ?>
                            <option
                                value="<?= (int) $category['id'] ?>"
                                <?= (string) $formValues['category_id'] === (string) $category['id'] ? 'selected' : '' ?>
                            ><?= escapeHtml($category['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-row">
                    <div class="field">
                        <label for="year_published">Year published</label>
                        <input id="year_published" name="year_published" type="number" min="1"
                               value="<?= escapeHtml($formValues['year_published'] ?? '') ?>">
                    </div>

                    <div class="field">
                        <label for="quantity">Quantity <span aria-hidden="true">*</span></label>
                        <input id="quantity" name="quantity" type="number" min="0" required
                               value="<?= escapeHtml($formValues['quantity']) ?>">
                    </div>
                </div>

                <div class="form-actions">
                    <button class="button" type="submit">Save changes</button>
                    <a class="button button-secondary" href="/books/list.php">Cancel</a>
                </div>
            </form>
        <?php endif; ?>
    </main>
</body>
</html>
