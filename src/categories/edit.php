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
$categoryId = filter_var($idValue, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);

if ($categoryId === false) {
    http_response_code(400);
    $pageError = 'A valid category ID is required.';
    $category = null;
} else {
    $categoryStatement = $pdo->prepare('SELECT id, name FROM categories WHERE id = :id');
    $categoryStatement->execute(['id' => $categoryId]);
    $category = $categoryStatement->fetch();

    if ($category === false) {
        http_response_code(404);
        $pageError = 'The requested category could not be found.';
        $category = null;
    }
}

$errors = [];
$formValues = $category ?? ['name' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $category !== null) {
    $formValues['name'] = isset($_POST['name']) && is_string($_POST['name'])
        ? trim($_POST['name'])
        : '';

    if ($formValues['name'] === '') {
        $errors[] = 'Category name is required.';
    } else {
        $duplicateStatement = $pdo->prepare(
            'SELECT id FROM categories WHERE LOWER(name) = LOWER(:name) AND id <> :id'
        );
        $duplicateStatement->execute([
            'name' => $formValues['name'],
            'id' => $categoryId,
        ]);

        if ($duplicateStatement->fetch()) {
            $errors[] = 'A category with this name already exists.';
        }
    }

    if ($errors === []) {
        try {
            $updateStatement = $pdo->prepare('UPDATE categories SET name = :name WHERE id = :id');
            $updateStatement->execute([
                'name' => $formValues['name'],
                'id' => $categoryId,
            ]);

            header('Location: /categories/list.php?updated=success', true, 303);
            exit;
        } catch (PDOException $exception) {
            error_log($exception->getMessage());
            $errors[] = 'Could not save the category. Please try again.';
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Category | Book Management System</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <main class="page page-narrow">
        <nav class="page-nav" aria-label="Main navigation">
            <a class="nav-link" href="/books/list.php">Books</a>
            <a class="nav-link" href="/categories/list.php">Categories</a>
        </nav>

        <a class="back-link" href="/categories/list.php">&larr; Back to categories</a>
        <header class="page-header">
            <div>
                <p class="eyebrow">Library organization</p>
                <h1>Edit Category</h1>
                <p class="intro">Update the category name and save your changes.</p>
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
            <form class="panel edit-form" method="post" action="/categories/edit.php?id=<?= (int) $category['id'] ?>">
                <div class="field">
                    <label for="name">Category name <span aria-hidden="true">*</span></label>
                    <input id="name" name="name" type="text" maxlength="100" required
                           value="<?= escapeHtml($formValues['name']) ?>">
                </div>

                <div class="form-actions">
                    <button class="button" type="submit">Save changes</button>
                    <a class="button button-secondary" href="/categories/list.php">Cancel</a>
                </div>
            </form>
        <?php endif; ?>
    </main>
</body>
</html>
