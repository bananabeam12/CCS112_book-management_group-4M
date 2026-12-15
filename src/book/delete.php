<?php

require_once __DIR__ . '/../config/db.php';

$pdo = $GLOBALS['pdo'] ?? null;
if (!$pdo instanceof PDO) {
    header('Location: ../index.php?error=delete_failed');
    exit;
}

// Check if the request is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

// Get the book ID
$id = $_POST['id'] ?? '';

// Validate book ID
if (!filter_var($id, FILTER_VALIDATE_INT) || $id <= 0) {
    header('Location: ../index.php?error=invalid_id');
    exit;
}

try {

    // Delete book using prepared statement
    $sql = "DELETE FROM books WHERE id = :id";
    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':id' => $id
    ]);

    // Check if a book was deleted
    if ($stmt->rowCount() > 0) {
        header('Location: ../index.php?deleted=success');
    } else {
        header('Location: ../index.php?error=not_found');
    }

    exit;

} catch (PDOException $e) {

    error_log($e->getMessage());

    header('Location: ../index.php?error=delete_failed');
    exit;
}
