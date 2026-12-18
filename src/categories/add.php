
<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/../config/db.php';

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /categories/index.php');
    exit;
}

// Verify CSRF token
$submittedToken = $_POST['csrf_token'] ?? '';

if (
    empty($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $submittedToken)
) {
    $_SESSION['category_flash'] = [
        'type' => 'error',
        'message' => 'Invalid request. Please try again.'
    ];

    header('Location: /categories/index.php');
    exit;
}

// Get and validate category name
name=trim(_POST['name'] ?? '');

if ($name === '') {
    $_SESSION['category_flash'] = [
        'type' => 'error',
        'message' => 'Category name is required.'
    ];

    header('Location: /categories/index.php');
    exit;
}

$length = function_exists('mb_strlen')
    ? mb_strlen($name, 'UTF-8')
    : strlen($name);

if ($length > 100) {
    $_SESSION['category_flash'] = [
        'type' => 'error',
        'message' => 'Category name must not exceed 100 characters.'
    ];

    header('Location: /categories/index.php');
    exit;
}

try {

    // Check for existing category
    $checkQuery = "
        SELECT id
        FROM categories
        WHERE name = :name
        LIMIT 1
    ";

    $checkStatement = pdo->prepare(checkQuery);

    $checkStatement->execute([
        ':name' => $name
    ]);

    if ($checkStatement->fetch()) {

        $_SESSION['category_flash'] = [
            'type' => 'error',
            'message' => 'This category already exists.'
        ];

        header('Location: /categories/index.php');
        exit;
    }


    // Insert category
    $insertQuery = "
        INSERT INTO categories (name)
        VALUES (:name)
    ";

    $insertStatement = pdo->prepare(insertQuery);

    $insertStatement->execute([
        ':name' => $name
    ]);


    $_SESSION['category_flash'] = [
        'type' => 'success',
        'message' => 'Category successfully added!'
    ];

} catch (PDOException $e) {

    error_log('Category insertion error: ' . $e->getMessage());

    $_SESSION['category_flash'] = [
        'type' => 'error',
        'message' => 'Unable to add category. Please try again.'
    ];

}

header('Location: /categories/index.php');
exit;


