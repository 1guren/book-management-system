
<?php

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include required files
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/book_helpers.php';
require_once __DIR__ . '/search.php';

// Page information
$pageTitle = 'Books';
$currentPage = 'books';

// Get search keyword safely
$keyword = is_string($_GET['q'] ?? null)
    ? trim($_GET['q'])
    : '';

// Get category filter
$categoryInput = $_GET['category_id'] ?? '';

$categoryId = null;

if ($categoryInput !== '') {
    $validatedCategory = filter_var(
        $categoryInput,
        FILTER_VALIDATE_INT
    );

    if (
        $validatedCategory !== false &&
        $validatedCategory > 0
    ) {
        $categoryId = $validatedCategory;
    }
}

// Initialize page data
$categories = [];
$books = [];
$databaseError = false;

// Retrieve categories and books
try {

    $categories = bookGetCategories($pdo);

    $books = searchBooks(
        $pdo,
        $keyword,
        $categoryId
    );

} catch (PDOException $e) {

    error_log('Book listing error: ' . $e->getMessage());

    $databaseError = true;
}

// Retrieve flash message
$flash = $_SESSION['book_flash'] ?? null;
unset($_SESSION['book_flash']);

// Load header
require __DIR__ . '/../includes/header.php';

?>

<main class="main-content management-page">

    <!-- PAGE HEADING -->
    <section class="management-heading">

        <div>
            <p class="eyebrow">LIBRARY COLLECTION</p>

            <h1>Book Management</h1>

            <p class="management-description">
                Browse, search, and organize all registered books.
            </p>
        </div>

        <a href="/books/create.php" class="button button-dark">
            + Add New Book
        </a>

    </section>

    <!-- FLASH MESSAGE -->
    <?php if ($flash): ?>

        <div class="flash-message <?= bookEscape($flash['type'] ?? '') ?>">
            <?= bookEscape($flash['message'] ?? '') ?>
        </div>

    <?php endif; ?>

    <?php if ($databaseError): ?>

        <div class="flash-message error">
            Unable to load book records.
            Please check the database connection.
        </div>

    <?php else: ?>

        <!-- SEARCH AND FILTER -->
        <section class="book-search-panel">

            <form
                action="/books/index.php"
                method="GET"
                class="book-search-form"
            >

                <div class="search-field">

                    <label for="book-search">
                        Search collection
                    </label>

                    <div class="search-input-wrap">

                        <span class="search-symbol">⌕</span>

                        <input
                            type="search"
                            name="q"
                            id="book-search"
                            placeholder="Search by title, author, or ISBN..."
                            value="<?= bookEscape($keyword) ?>"
                        >

                    </div>

                </div>

                <div class="filter-field">

                    <label for="category-filter">
                        Category
                    </label>

                    <select
                        name="category_id"
                        id="category-filter"
                        class="module-input"
                    >

                        <option value="">All Categories</option>

                        <?php foreach ($categories as $category): ?>

                            <option
                                value="<?= (int) $category['id'] ?>"
                                <?= $categoryId === (int) $category['id']
                                    ? 'selected'
                                    : '' ?>
                            >
                                <?= bookEscape($category['name']) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <div class="search-actions">

                    <button type="submit" class="button button-dark">
                        Search
                    </button>

                    <a
                        href="/books/index.php"
                        class="button button-secondary"
                    >
                        Clear
                    </a>

                </div>

            </form>

        </section>

        <!-- BOOK LIST -->
        <section class="book-list-panel">

            <div class="book-list-heading">

                <div>
                    <p class="eyebrow">YOUR COLLECTION</p>
                    <h2>Registered Books</h2>
                </div>

                <span class="book-total">
                    <?= count($books) ?> records found
                </span>

            </div>

            <?php if (empty($books)): ?>

                <div class="module-empty">

                    <div class="module-empty-icon">▤</div>

                    <h3>No books found</h3>

                    <p>

                        <?php if ($keyword !== '' || $categoryId !== null): ?>

                            Try a different search term or category filter.

                        <?php else: ?>

                            Your collection is currently empty.
                            Add your first book to get started.

                        <?php endif; ?>

                    </p>

                    <a
                        href="/books/create.php"
                        class="button button-dark"
                    >
                        + Add a Book
                    </a>

                </div>

            <?php else: ?>

                <div class="table-responsive">

                    <table class="books-table listing-table">

                        <thead>

                            <tr>
                                <th>BOOK DETAILS</th>
                                <th>ISBN</th>
                                <th>CATEGORY</th>
                                <th>YEAR</th>
                                <th>QUANTITY</th>
                                <th>ACTIONS</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php foreach ($books as $book): ?>

                                <tr>

                                    <!-- BOOK DETAILS -->
                                    <td>

                                        <div class="book-details">

                                            <div class="book-mini-icon">

                                                <?= bookEscape(
                                                    strtoupper(
                                                        substr($book['title'] ?? '', 0, 1)
                                                    )
                                                ) ?>

                                            </div>

                                            <div>

                                                <strong>
                                                    <?= bookEscape($book['title'] ?? '') ?>
                                                </strong>

                                                <small>
                                                    <?= bookEscape($book['author'] ?? '') ?>
                                                </small>

                                            </div>

                                        </div>

                                    </td>

                                    <!-- ISBN -->
                                    <td>
                                        <?= bookEscape($book['isbn'] ?? '') ?>
                                    </td>

                                    <!-- CATEGORY -->
                                    <td>

                                        <span class="category-tag">

                                            <?= bookEscape(
                                                $book['category_name'] ?? 'Uncategorized'
                                            ) ?>

                                        </span>

                                    </td>

                                    <!-- YEAR -->
                                    <td>
                                        <?= bookEscape($book['year_published'] ?? '') ?>
                                    </td>

                                    <!-- QUANTITY -->
                                    <td>

                                        <span class="quantity-value">

                                            <?= number_format(
                                                (int) ($book['quantity'] ?? 0)
                                            ) ?>

                                        </span>

                                    </td>

                                    <!-- ACTIONS -->
                                    <td>

                                        <div class="book-actions">

                                            <a
                                                href="/books/edit.php?id=<?= (int) $book['id'] ?>"
                                                class="table-action edit-action"
                                            >
                                                Edit
                                            </a>

                                            <form
                                                action="/books/delete.php"
                                                method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this book? This action cannot be undone.');"
                                            >

                                                <input
                                                    type="hidden"
                                                    name="id"
                                                    value="<?= (int) $book['id'] ?>"
                                                >

                                                <input
                                                    type="hidden"
                                                    name="csrf_token"
                                                    value="<?= bookEscape(
                                                        $_SESSION['csrf_token'] ?? ''
                                                    ) ?>"
                                                >

                                                <button
                                                    type="submit"
                                                    class="table-action delete-action"
                                                >
                                                    Delete
                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php endif; ?>

        </section>

    <?php endif; ?>

</main>

<?php

// Load footer
require __DIR__ . '/../includes/footer.php';

?>