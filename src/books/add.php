<?php
require_once __DIR__ . '/../config/db.php';

$errors = [];
$old = [
    'title' => '', 'author' => '', 'isbn' => '',
    'category_id' => '', 'year_published' => '', 'quantity' => ''
];

$categories = $pdo->query("SELECT id, name FROM categories ORDER BY name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $key => $_) {
        $old[$key] = trim($_POST[$key] ?? '');
    }

    if ($old['title'] === '')  $errors[] = 'Title is required.';
    if ($old['author'] === '') $errors[] = 'Author is required.';
    if ($old['isbn'] === '')   $errors[] = 'ISBN is required.';

    if (!ctype_digit($old['year_published'])
        || (int)$old['year_published'] < 1000
        || (int)$old['year_published'] > (int)date('Y')) {
        $errors[] = 'Enter a valid year published.';
    }
    if (!ctype_digit($old['quantity'])) {
        $errors[] = 'Quantity must be 0 or more.';
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                "INSERT INTO books (title, author, isbn, category_id, year_published, quantity)
                 VALUES (:title, :author, :isbn, :category_id, :year, :qty)"
            );
            $stmt->execute([
                ':title'       => $old['title'],
                ':author'      => $old['author'],
                ':isbn'        => $old['isbn'],
                ':category_id' => $old['category_id'] !== '' ? (int)$old['category_id'] : null,
                ':year'        => (int)$old['year_published'],
                ':qty'         => (int)$old['quantity'],
            ]);
            header('Location: list.php?added=1');
            exit;
        } catch (PDOException $e) {
            // MySQL error 1062 = duplicate entry (ISBN is UNIQUE)
            $errors[] = (($e->errorInfo[1] ?? 0) == 1062)
                ? 'A book with that ISBN already exists.'
                : 'Could not save the book.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Book</title>
</head>
<body>
    <h1>Add Book</h1>

    <?php foreach ($errors as $e): ?>
        <p style="color:red"><?= htmlspecialchars($e) ?></p>
    <?php endforeach; ?>

    <form method="post">
        <label>Title
            <input name="title" value="<?= htmlspecialchars($old['title']) ?>" required>
        </label><br><br>

        <label>Author
            <input name="author" value="<?= htmlspecialchars($old['author']) ?>" required>
        </label><br><br>

        <label>ISBN
            <input name="isbn" value="<?= htmlspecialchars($old['isbn']) ?>" required>
        </label><br><br>

        <label>Category
            <select name="category_id">
                <option value="">-- None --</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= $c['id'] ?>"
                        <?= $old['category_id'] == $c['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($c['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label><br><br>

        <label>Year published
            <input type="number" name="year_published"
                   value="<?= htmlspecialchars($old['year_published']) ?>" required>
        </label><br><br>

        <label>Quantity
            <input type="number" name="quantity" min="0"
                   value="<?= htmlspecialchars($old['quantity']) ?>" required>
        </label><br><br>

        <button type="submit">Save</button>
        <a href="list.php">Cancel</a>
    </form>
</body>
</html>