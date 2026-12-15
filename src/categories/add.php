
<?php

require_once __DIR__ . '/../config/db.php';

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');

    if ($name === '') {

        $message = 'Category name is required.';
        $messageType = 'error';

    } else {

        try {

            // Check if category already exists
            $check = $pdo->prepare(
                "SELECT id FROM categories WHERE LOWER(name) = LOWER(:name)"
            );

            $check->execute([
                ':name' => $name
            ]);

            if ($check->fetch()) {

                $message = 'Category already exists.';
                $messageType = 'error';

            } else {

                // Insert new category
                $sql = "INSERT INTO categories (name) VALUES (:name)";
                $stmt = $pdo->prepare($sql);

                $stmt->execute([
                    ':name' => $name
                ]);

                header('Location: list.php?added=success');
                exit;
            }

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $message = 'Failed to add category.';
            $messageType = 'error';
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Category | Book Management System</title>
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
                <h1>Add Category</h1>
                <p class="intro">Create a category for grouping your books.</p>
            </div>
        </header>

    <?php if ($message !== ''): ?>
        <p class="notice <?= $messageType === 'error' ? 'notice-error' : 'notice-success' ?>" role="<?= $messageType === 'error' ? 'alert' : 'status' ?>">
            <?= htmlspecialchars($message) ?>
        </p>
    <?php endif; ?>

        <form class="panel edit-form" method="POST" action="/categories/add.php">
            <div class="field">
                <label for="name">Category name <span aria-hidden="true">*</span></label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    maxlength="100"
                    placeholder="e.g. Science fiction"
                    required
                >
            </div>
            <div class="form-actions">
                <button class="button" type="submit">Add category</button>
                <a class="button button-secondary" href="/categories/list.php">Cancel</a>
            </div>
        </form>
    </main>

</body>
</html>
