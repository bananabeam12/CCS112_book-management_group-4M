<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../helpers/validation.php';

$errors = [];
$old = [
    'title' => '', 'author' => '', 'isbn' => '',
    'category_id' => '', 'year_published' => '', 'quantity' => ''
];

$categories = $pdo->query("SELECT id, name FROM categories ORDER BY name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Clean input
    foreach ($old as $key => $_) {
        $old[$key] = clean_text((string)($_POST[$key] ?? ''));
    }

    // 2. Validate every field
    $checks = [
        'title'          => validate_title($old['title']),
        'author'         => validate_author($old['author']),
        'isbn'           => validate_isbn($old['isbn']),
        'category_id'    => validate_category($pdo, $old['category_id']),
        'year_published' => validate_year($old['year_published']),
        'quantity'       => validate_quantity($old['quantity']),
    ];
    $errors = array_filter($checks);   // keeps only the fields that have an error

    // 3. Save if everything is valid
    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                "INSERT INTO books (title, author, isbn, category_id, year_published, quantity)
                 VALUES (:title, :author, :isbn, :category_id, :year, :qty)"
            );
            $stmt->execute([
                ':title'       => $old['title'],
                ':author'      => $old['author'],
                ':isbn'        => normalize_isbn($old['isbn']),   // stored without hyphens
                ':category_id' => $old['category_id'] !== '' ? (int)$old['category_id'] : null,
                ':year'        => (int)$old['year_published'],
                ':qty'         => (int)$old['quantity'],
            ]);
            header('Location: list.php?added=1');
            exit;
        } catch (PDOException $e) {
            // 1062 = duplicate entry (isbn is UNIQUE)
            if (($e->errorInfo[1] ?? 0) == 1062) {
                $errors['isbn'] = 'A book with this ISBN already exists.';
            } else {
                $errors['form'] = 'Could not save the book. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Book</title>
    <style>
        .error { color: #c00; font-size: 0.9em; margin: 2px 0 0; }
        .field { margin-bottom: 14px; }
        label { display: block; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Add Book</h1>

    <?php if (isset($errors['form'])): ?>
        <p class="error"><?= htmlspecialchars($errors['form']) ?></p>
    <?php endif; ?>

    <form method="post">
        <div class="field">
            <label for="title">Title</label>
            <input id="title" name="title" maxlength="255" required
                   value="<?= htmlspecialchars($old['title']) ?>">
            <?php if (isset($errors['title'])): ?>
                <p class="error"><?= htmlspecialchars($errors['title']) ?></p>
            <?php endif; ?>
        </div>

        <div class="field">
            <label for="author">Author</label>
            <input id="author" name="author" maxlength="255" required
                   value="<?= htmlspecialchars($old['author']) ?>">
            <?php if (isset($errors['author'])): ?>
                <p class="error"><?= htmlspecialchars($errors['author']) ?></p>
            <?php endif; ?>
        </div>

        <div class="field">
            <label for="isbn">ISBN (10 or 13 digits)</label>
            <input id="isbn" name="isbn" maxlength="17" required
                   placeholder="978-0-13-235088-4"
                   value="<?= htmlspecialchars($old['isbn']) ?>">
            <?php if (isset($errors['isbn'])): ?>
                <p class="error"><?= htmlspecialchars($errors['isbn']) ?></p>
            <?php endif; ?>
        </div>

        <div class="field">
            <label for="category_id">Category</label>
            <select id="category_id" name="category_id">
                <option value="">-- None --</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= (int)$c['id'] ?>"
                        <?= $old['category_id'] === (string)$c['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($c['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['category_id'])): ?>
                <p class="error"><?= htmlspecialchars($errors['category_id']) ?></p>
            <?php endif; ?>
        </div>

        <div class="field">
            <label for="year_published">Year published</label>
            <input id="year_published" name="year_published" type="number"
                   min="1000" max="<?= date('Y') ?>" required
                   value="<?= htmlspecialchars($old['year_published']) ?>">
            <?php if (isset($errors['year_published'])): ?>
                <p class="error"><?= htmlspecialchars($errors['year_published']) ?></p>
            <?php endif; ?>
        </div>

        <div class="field">
            <label for="quantity">Quantity</label>
            <input id="quantity" name="quantity" type="number"
                   min="0" max="9999" required
                   value="<?= htmlspecialchars($old['quantity']) ?>">
            <?php if (isset($errors['quantity'])): ?>
                <p class="error"><?= htmlspecialchars($errors['quantity']) ?></p>
            <?php endif; ?>
        </div>

        <button type="submit">Save</button>
        <a href="list.php">Cancel</a>
    </form>
</body>
</html>