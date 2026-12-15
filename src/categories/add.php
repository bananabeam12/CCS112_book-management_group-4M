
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
    <title>Add Category</title>
</head>

<body>

    <h1>Add New Category</h1>

    <a href="list.php">Back to Categories</a>

    <hr>

    <?php if ($message !== ''): ?>

        <p style="color: <?= $messageType === 'error' ? 'red' : 'green' ?>;">
            <?= htmlspecialchars($message) ?>
        </p>

    <?php endif; ?>

    <form method="POST" action="add.php">

        <label for="name">Category Name:</label>

        <input
            type="text"
            id="name"
            name="name"
            maxlength="100"
            placeholder="Enter category name"
            required
        >

        <button type="submit">Add Category</button>

    </form>

</body>
</html>
