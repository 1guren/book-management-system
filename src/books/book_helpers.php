
<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function bookEscape($value): string
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

function bookGetCategories(PDO $pdo): array
{
    $statement = $pdo->query("
        SELECT id, name
        FROM categories
        ORDER BY name ASC
    ");

    return $statement->fetchAll();
}

function validateBookInput(PDO $pdo, array $input): array
{
    $data = [
        'title' => trim($input['title'] ?? ''),
        'author' => trim($input['author'] ?? ''),
        'isbn' => trim($input['isbn'] ?? ''),
        'category_id' => filter_var(
            $input['category_id'] ?? '',
            FILTER_VALIDATE_INT
        ),
        'year_published' => filter_var(
            $input['year_published'] ?? '',
            FILTER_VALIDATE_INT
        ),
        'quantity' => filter_var(
            $input['quantity'] ?? '',
            FILTER_VALIDATE_INT
        )
    ];

    $errors = [];

    if ($data['title'] === '') {
        $errors[] = 'Book title is required.';
    } elseif (strlen($data['title']) > 255) {
        $errors[] = 'Book title must not exceed 255 characters.';
    }

    if ($data['author'] === '') {
        $errors[] = 'Author name is required.';
    } elseif (strlen($data['author']) > 150) {
        $errors[] = 'Author name must not exceed 150 characters.';
    }

    if ($data['isbn'] === '') {
        $errors[] = 'ISBN is required.';
    } elseif (strlen($data['isbn']) > 20) {
        $errors[] = 'ISBN must not exceed 20 characters.';
    }

    if (
        $data['category_id'] === false ||
        $data['category_id'] === null ||
        $data['category_id'] < 1
    ) {
        $errors[] = 'Please select a valid category.';
    } else {
        $categoryCheck = $pdo->prepare("
            SELECT id
            FROM categories
            WHERE id = :id
        ");

        $categoryCheck->execute([
            ':id' => $data['category_id']
        ]);

        if (!$categoryCheck->fetch()) {
            $errors[] = 'The selected category does not exist.';
        }
    }

    $currentYear = (int) date('Y');

    if (
        $data['year_published'] === false ||
        $data['year_published'] === null ||
        $data['year_published'] < 1901 ||
        $data['year_published'] > $currentYear
    ) {
        $errors[] = 'Please enter a valid publication year.';
    }

    if (
        $data['quantity'] === false ||
        $data['quantity'] === null ||
        $data['quantity'] < 0
    ) {
        $errors[] = 'Quantity must be a non-negative whole number.';
    }

    return [
        'data' => $data,
        'errors' => $errors
    ];
}


