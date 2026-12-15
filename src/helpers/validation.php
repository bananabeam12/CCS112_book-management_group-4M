<?php
/**
 * Validation helpers for the Book Management System.
 * Each validate_* function returns an error message, or null if the value is valid.
 */

/** Trim and collapse repeated whitespace. */
function clean_text(string $value): string
{
    if (!mb_check_encoding($value, 'UTF-8')) {
        return '';
    }
    return trim(preg_replace('/\s+/u', ' ', $value) ?? '');
}

function validate_title(string $title): ?string
{
    if ($title === '') {
        return 'Title is required.';
    }
    if (mb_strlen($title) > 255) {
        return 'Title must not be longer than 255 characters.';
    }
    if (preg_match('/[\x00-\x1F\x7F]/', $title)) {
        return 'Title contains invalid characters.';
    }
    if (!preg_match('/[\p{L}\p{N}]/u', $title)) {
        return 'Title must contain at least one letter or number.';
    }
    return null;
}

function validate_author(string $author): ?string
{
    if ($author === '') {
        return 'Author is required.';
    }
    if (mb_strlen($author) < 2 || mb_strlen($author) > 255) {
        return 'Author must be 2 to 255 characters.';
    }
    // Must start with a letter; then letters, spaces and . , ' - &
    if (!preg_match("/^\p{L}[\p{L}\p{M}\s.,'’&-]*$/u", $author)) {
        return "Author may only contain letters, spaces and . , ' - &";
    }
    return null;
}

/** Remove hyphens/spaces and uppercase the check digit: "0-306-40615-2" -> "0306406152" */
function normalize_isbn(string $isbn): string
{
    return strtoupper(preg_replace('/[\s-]+/', '', $isbn) ?? '');
}

function isbn10_is_valid(string $isbn): bool
{
    if (!preg_match('/^\d{9}[\dX]$/', $isbn)) {
        return false;
    }
    $sum = 0;
    for ($i = 0; $i < 10; $i++) {
        $digit = ($isbn[$i] === 'X') ? 10 : (int)$isbn[$i];
        $sum += $digit * (10 - $i);       // weights 10, 9, 8 ... 1
    }
    return $sum % 11 === 0;
}

function isbn13_is_valid(string $isbn): bool
{
    if (!preg_match('/^(978|979)\d{10}$/', $isbn)) {
        return false;
    }
    $sum = 0;
    for ($i = 0; $i < 13; $i++) {
        $sum += (int)$isbn[$i] * (($i % 2 === 0) ? 1 : 3);   // weights 1, 3, 1, 3 ...
    }
    return $sum % 10 === 0;
}

/** Pass the RAW user input. */
function validate_isbn(string $raw): ?string
{
    if ($raw === '') {
        return 'ISBN is required.';
    }
    // Syntactic: only digits, X, hyphens and spaces
    if (!preg_match('/^[0-9Xx\s-]+$/', $raw)) {
        return 'ISBN may only contain digits, hyphens, spaces and a final X.';
    }
    $isbn = normalize_isbn($raw);
    $length = strlen($isbn);

    if ($length !== 10 && $length !== 13) {
        return 'ISBN must have 10 or 13 digits.';
    }
    // Semantic: checksum
    $valid = ($length === 10) ? isbn10_is_valid($isbn) : isbn13_is_valid($isbn);
    if (!$valid) {
        return 'This is not a valid ISBN (the check digit does not match).';
    }
    return null;
}

function validate_year(string $year): ?string
{
    if ($year === '') {
        return 'Year published is required.';
    }
    if (!preg_match('/^\d{4}$/', $year)) {
        return 'Year must be a 4-digit number.';
    }
    $current = (int)date('Y');
    if ((int)$year < 1000 || (int)$year > $current) {
        return "Year must be between 1000 and $current.";
    }
    return null;
}

function validate_quantity(string $quantity): ?string
{
    if ($quantity === '') {
        return 'Quantity is required.';
    }
    if (!preg_match('/^\d+$/', $quantity)) {
        return 'Quantity must be a whole number (0 or more).';
    }
    if ((int)$quantity > 9999) {
        return 'Quantity must not be more than 9999.';
    }
    return null;
}

/** Category is optional, but if given it must exist in the database. */
function validate_category(PDO $pdo, string $categoryId): ?string
{
    if ($categoryId === '') {
        return null;
    }
    if (!preg_match('/^\d+$/', $categoryId)) {
        return 'Invalid category.';
    }
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM categories WHERE id = :id');
    $stmt->execute([':id' => (int)$categoryId]);
    if ((int)$stmt->fetchColumn() === 0) {
        return 'Selected category does not exist.';
    }
    return null;
}