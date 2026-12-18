
<?php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/book_helpers.php';

$pageTitle = 'Add Book';
$currentPage = 'books';

categories=bookGetCategories(pdo);

$values = [
    'title' => '',
    'author' => '',
    'isbn' => '',
    'category_id' => '',
    'year_published' => '',
    'quantity' => ''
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
                    INSERT INTO books (
                        title,
                        author,
                        isbn,
                        category_id,
                        year_published,
                        quantity
                    ) VALUES (
                        :title,
                        :author,
                        :isbn,
                        :category_id,
                        :year_published,
                        :quantity
                    )
                ";

                $statement = pdo->prepare(query);

                $statement->execute([
                    ':title' => $values['title'],
                    ':author' => $values['author'],
                    ':isbn' => $values['isbn'],
                    ':category_id' => $values['category_id'],
                    ':year_published' => $values['year_published'],
                    ':quantity' => $values['quantity']
                ]);

                $_SESSION['book_flash'] = [
                    'type' => 'success',
                    'message' => 'Book successfully added!'
                ];

                header('Location: /books/create.php');
                exit;

            } catch (PDOException $e) {

                error_log('Add book error: ' . $e->getMessage());

                $errors[] = 'Unable to save the book. Please try again.';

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
            <h1>Add a new book</h1>

            <p class="management-description">
                Add a new title to your library collection.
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

    <?php if (empty($categories)): ?>

        <div class="flash-message error">
            No categories are available. Please create a category first.
        </div>

    <?php else: ?>

        <section class="category-form-card book-form-card">

            <p class="eyebrow">BOOK INFORMATION</p>
            <h2>Book details</h2>

            <p class="form-description">
                Fields marked as required must be completed.
            </p>

            <form method="POST" action="/books/create.php">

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
                            placeholder="Enter book title"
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
                            placeholder="Enter author's name"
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
                            placeholder="Enter ISBN"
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
                            <option value="">Select category</option>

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
                            placeholder="e.g. 2024"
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
                            placeholder="Number of copies"
                            required
                        >
                    </div>

                </div>

                <div class="book-form-actions">

                    <a href="/books/index.php" class="button button-secondary">
                        Cancel
                    </a>

                    <button type="submit" class="button button-dark">
                        + Save Book
                    </button>

                </div>

            </form>

        </section>

    <?php endif; ?>

</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>


