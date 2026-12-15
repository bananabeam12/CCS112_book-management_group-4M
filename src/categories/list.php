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
    <title>Category List</title>
</head>

<body>

    <h1>Book Categories</h1>

    <a href="../index.php">Back to Home</a>

    <a href="add.php">Add New Category</a>

    <hr>

    <?php if (isset($_GET['added'])): ?>

        <p style="color: green;">
            Category added successfully!
        </p>

    <?php endif; ?>

    <h2>Category List</h2>

    <table border="1" cellpadding="10">

        <thead>
            <tr>
                <th>ID</th>
                <th>Category Name</th>
            </tr>
        </thead>

        <tbody>

            <?php if (count($categories) > 0): ?>

                <?php foreach ($categories as $category): ?>

                    <tr>
                        <td>
                            <?= htmlspecialchars((string) $category['id']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($category['name']) ?>
                        </td>
                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="2">No categories found.</td>
                </tr>

            <?php endif; ?>

        </tbody>

    </table>

</body>
</html>
