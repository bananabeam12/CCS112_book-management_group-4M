<?php

require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /categories/list.php');
    exit;
}

$idValue = $_POST['id'] ?? '';
$categoryId = filter_var($idValue, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);

if ($categoryId === false) {
    header('Location: /categories/list.php?error=invalid_id');
    exit;
}

try {
    $deleteStatement = $pdo->prepare('DELETE FROM categories WHERE id = :id');
    $deleteStatement->execute(['id' => $categoryId]);

    if ($deleteStatement->rowCount() > 0) {
        header('Location: /categories/list.php?deleted=success');
    } else {
        header('Location: /categories/list.php?error=not_found');
    }

    exit;
} catch (PDOException $exception) {
    error_log($exception->getMessage());
    header('Location: /categories/list.php?error=delete_failed');
    exit;
}
