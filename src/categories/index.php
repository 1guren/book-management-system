
<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/../config/db.php';

$pageTitle = 'Categories';
$currentPage = 'categories';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION['csrf_token'];

$categories = [];
$databaseError = false;

$flash = $_SESSION['category_flash'] ?? null;
unset($_SESSION['category_flash']);

try {
    $query = "
        SELECT
            c.id,
            c.name,
            COUNT(b.id) AS book_count
        FROM categories c
        LEFT JOIN books b
            ON b.category_id = c.id
        GROUP BY c.id, c.name
        ORDER BY c.name ASC
    ";

    $statement = $pdo->query($query);
    $categories = $statement->fetchAll();

} catch (PDOException $e) {
    error_log('Category listing error: ' . $e->getMessage());
    $databaseError = true;
}

require __DIR__ . '/../includes/header.php';

?>

<main class="main-content management-page">

    <section class="management-heading">

        <div>
            <p class="eyebrow">LIBRARY ORGANIZATION</p>

            <h1>Book Categories</h1>

            <p class="management-description">
                Organize your collection by grouping books
                into meaningful categories.
            </p>
        </div>

        <a href="/index.php" class="module-back-link">
            ← Back to dashboard
        </a>

    </section>


    <?php if ($flash): ?>

        <div class="flash-message <?= htmlspecialchars($flash['type']) ?>">
            <?= htmlspecialchars($flash['message']) ?>
        </div>

    <?php endif; ?>


    <?php if ($databaseError): ?>

        <div class="flash-message error">
            Unable to load categories. Please check the database connection.
        </div>

    <?php else: ?>

        <section class="management-grid">

            <!-- ADD CATEGORY FORM -->

            <article class="category-form-card">

                <p class="eyebrow">NEW CLASSIFICATION</p>

                <h2>Add a category</h2>

                <p class="form-description">
                    Create a category to organize your library collection.
                </p>

                <form action="/categories/add.php" method="POST">

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= htmlspecialchars($csrfToken) ?>"
                    >

                    <label for="category-name">
                        Category name
                    </label>

                    <input
                        type="text"
                        id="category-name"
                        name="name"
                        class="module-input"
                        placeholder="e.g. Literature"
                        maxlength="100"
                        required
                    >

                    <p class="input-hint">
                        Maximum of 100 characters.
                    </p>

                    <button type="submit" class="module-button">
                        + Add category
                    </button>

                </form>

            </article>


            <!-- CATEGORY LIST -->

            <article class="category-list-card">

                <div class="panel-heading">

                    <div>
                        <p class="eyebrow">YOUR CLASSIFICATIONS</p>
                        <h2>All categories</h2>
                    </div>

                    <span class="category-count">
                        <?= count($categories) ?> categories
                    </span>

                </div>


                <?php if (empty($categories)): ?>

                    <div class="module-empty">

                        <div class="module-empty-icon">▦</div>

                        <h3>No categories yet</h3>

                        <p>
                            Add your first category to organize
                            your library collection.
                        </p>

                    </div>

                <?php else: ?>

                    <div class="category-table-wrap">

                        <table class="category-table">

                            <thead>
                                <tr>
                                    <th>CATEGORY NAME</th>
                                    <th>BOOKS</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php foreach ($categories as $category): ?>

                                    <tr>

                                        <td>
                                            <div class="category-name-cell">

                                                <span class="category-symbol">▤</span>

                                                <strong>
                                                    <?= htmlspecialchars(
                                                        $category['name'],
                                                        ENT_QUOTES,
                                                        'UTF-8'
                                                    ) ?>
                                                </strong>

                                            </div>
                                        </td>

                                        <td>
                                            <span class="category-book-count">
                                                <?= number_format((int) $category['book_count']) ?>
                                            </span>
                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>

                <?php endif; ?>

            </article>

        </section>

    <?php endif; ?>

</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>


