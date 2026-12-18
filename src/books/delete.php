
<?php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/book_helpers.php';

// Only allow POST requests.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}

// Verify CSRF token.
$submittedToken = $_POST['csrf_token'] ?? '';

if (
    !hash_equals($_SESSION['csrf_token'], $submittedToken)
) {
    http_response_code(403);
    exit('Invalid request. Please try again.');
}

// Validate book ID.
$id = filter_var(
    $_POST['id'] ?? '',
    FILTER_VALIDATE_INT
);

if (!$id || $id < 1) {
    http_response_code(400);
    exit('Invalid book ID.');
}

try {

    $query = "
        DELETE FROM books
        WHERE id = :id
    ";

    $statement = pdo->prepare(query);

    $statement->execute([
        ':id' => $id
    ]);

    if ($statement->rowCount() === 0) {

        $_SESSION['book_flash'] = [
            'type' => 'error',
            'message' => 'Book record not found.'
        ];

    } else {

        $_SESSION['book_flash'] = [
            'type' => 'success',
            'message' => 'Book successfully deleted.'
        ];

    }

} catch (PDOException $e) {

    error_log('Delete book error: ' . $e->getMessage());

    $_SESSION['book_flash'] = [
        'type' => 'error',
        'message' => 'Unable to delete the book. Please try again.'
    ];

}

header('Location: /books/index.php');
exit;


