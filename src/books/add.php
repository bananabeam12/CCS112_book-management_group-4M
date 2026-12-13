<?php
require_once __DIR__ . '/../config/db.php';

$categories = $pdo->query("SELECT id, name FROM categories ORDER BY name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare(
        "INSERT INTO books (title, author, isbn, category_id, year_published, quantity)
        VALUES (:title, :author, :isbn, :category_id, :year, :qty)"
    );
    $stmt->execute([
        ':title'       => trim($_POST['title']),
        ':author'      => trim($_POST['author']),
        ':isbn'        => trim($_POST['isbn']),
        ':category_id' => $_POST['category_id'] !== '' ? (int)$_POST['category_id'] : null,
        ':year'        => (int)$_POST['year_published'],
        ':qty'         => (int)$_POST['quantity'],
    ]);
    header('Location: list.php?added=1');
    exit;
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

    <form method="post">
        <label>Title <input name="title" required></label><br><br>
        <label>Author <input name="author" required></label><br><br>
        <label>ISBN <input name="isbn" required></label><br><br>
        <label>Category
            <select name="category_id">
                <option value="">-- None --</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </label><br><br>
        <label>Year published <input type="number" name="year_published" required></label><br><br>
        <label>Quantity <input type="number" name="quantity" min="0" required></label><br><br>
        <button type="submit">Save</button>
        <a href="list.php">Cancel</a>
    </form>
</body>
</html>