
<?php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/book_helpers.php';

$pageTitle = 'Edit Book';
$currentPage = 'books';

$id = filter_var(
    $_GET['id'] ?? '',
    FILTER_VALIDATE_INT
);

if (!$id || $id < 1) {
    http_response_code(400);
    exit('Invalid book ID.');
}

// Retrieve existing book
$findBook = $pdo->prepare("
    SELECT *
    FROM books
    WHERE id = :id
");

$findBook->execute([':id' => $id]);

$book = $findBook->fetch();

if (!$book) {
    http_response_code(404);
    exit('Book record not found.');
}

categories=bookGetCategories(pdo);

$values = [
    'title' => $book['title'],
    'author' => $book['author'],
    'isbn' => $book['isbn'],
    'category_id' => $book['category_id'],
    'year_published' => $book['year_published'],
    'quantity' => $book['quantity']
];

$errors = [];

$flash = $_SESSION['book_flash'] ?? null;
unset($_SESSION['book_flash']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $submittedToken = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $submittedToken)) {

        $errors[] = 'Invalid request. Please refresh and try again.';

    } else {

        validation=validateBookInput(pdo, $_POST);

        $values = $validation['data'];
        $errors = $validation['errors'];

        if (empty($errors)) {

            try {

                $query = "
                    UPDATE books
                    SET
                        title = :title,
                        author = :author,
                        isbn = :isbn,
                        category_id = :category_id,
                        year_published = :year_published,
                        quantity = :quantity
                    WHERE id = :id
                ";

                $statement = pdo->prepare(query);

                $statement->execute([
                    ':title' => $values['title'],
                    ':author' => $values['author'],
                    ':isbn' => $values['isbn'],
                    ':category_id' => $values['category_id'],
                    ':year_published' => $values['year_published'],
                    ':quantity' => $values['quantity'],
                    ':id' => $id
                ]);

                $_SESSION['book_flash'] = [
                    'type' => 'success',
                    'message' => 'Book successfully updated!'
                ];

                header('Location: /books/edit.php?id=' . $id);
                exit;

            } catch (PDOException $e) {

                error_log('Edit book error: ' . $e->getMessage());

                $errors[] = 'Unable to update the book. Please try again.';

            }
        }
    }
}

require __DIR__ . '/../includes/header.php';

?>

<main class="main-content management-page">

    <section class="management-heading">

        <div>
            <p class="eyebrow">COLLECTION MANAGEMENT</p>
            <h1>Edit book details</h1>

            <p class="management-description">
                Update the information of an existing book.
            </p>
        </div>

        <a href="/books/index.php" class="module-back-link">
            ← Back to books
        </a>

    </section>


    <?php if ($flash): ?>

        <div class="flash-message <?= bookEscape($flash['type']) ?>">
            <?= bookEscape($flash['message']) ?>
        </div>

    <?php endif; ?>


    <?php if (!empty($errors)): ?>

        <div class="flash-message error">

            <strong>Please check the following:</strong>

            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= bookEscape($error) ?></li>
                <?php endforeach; ?>
            </ul>

        </div>

    <?php endif; ?>


    <section class="category-form-card book-form-card">

        <p class="eyebrow">BOOK INFORMATION</p>
        <h2>Update book details</h2>

        <p class="form-description">
            Review the details and save your changes.
        </p>


        <form
            method="POST"
            action="/books/edit.php?id=<?= (int) $id ?>"
        >

            <input
                type="hidden"
                name="csrf_token"
                value="<?= bookEscape($_SESSION['csrf_token']) ?>"
            >


            <div class="book-form-grid">

                <div class="field-group field-full">

                    <label for="title">Book Title *</label>

                    <input
                        type="text"
                        name="title"
                        id="title"
                        class="module-input"
                        maxlength="255"
                        value="<?= bookEscape($values['title']) ?>"
                        required
                    >

                </div>


                <div class="field-group">

                    <label for="author">Author *</label>

                    <input
                        type="text"
                        name="author"
                        id="author"
                        class="module-input"
                        maxlength="150"
                        value="<?= bookEscape($values['author']) ?>"
                        required
                    >

                </div>


                <div class="field-group">

                    <label for="isbn">ISBN *</label>

                    <input
                        type="text"
                        name="isbn"
                        id="isbn"
                        class="module-input"
                        maxlength="20"
                        value="<?= bookEscape($values['isbn']) ?>"
                        required
                    >

                </div>


                <div class="field-group">

                    <label for="category_id">Category *</label>

                    <select
                        name="category_id"
                        id="category_id"
                        class="module-input"
                        required
                    >

                        <?php foreach ($categories as $category): ?>

                            <option
                                value="<?= (int) $category['id'] ?>"
                                <?= (string) $values['category_id'] ===
                                    (string) $category['id'] ? 'selected' : '' ?>
                            >
                                <?= bookEscape($category['name']) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <div class="field-group">

                    <label for="year_published">Year Published *</label>

                    <input
                        type="number"
                        name="year_published"
                        id="year_published"
                        class="module-input"
                        min="1901"
                        max="<?= date('Y') ?>"
                        value="<?= bookEscape($values['year_published']) ?>"
                        required
                    >

                </div>


                <div class="field-group">

                    <label for="quantity">Quantity *</label>

                    <input
                        type="number"
                        name="quantity"
                        id="quantity"
                        class="module-input"
                        min="0"
                        step="1"
                        value="<?= bookEscape($values['quantity']) ?>"
                        required
                    >

                </div>

            </div>


            <div class="book-form-actions">

                <a href="/books/index.php" class="button button-secondary">
                    Cancel
                </a>

                <button type="submit" class="button button-dark">
                    Save Changes
                </button>

            </div>

        </form>

    </section>

</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>


