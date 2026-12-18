
<?php

require_once __DIR__ . '/config/db.php';

$pageTitle = 'Dashboard';
$currentPage = 'dashboard';

$totalBooks = 0;
$totalCategories = 0;
$totalCopies = 0;
$recentBooks = [];

try {
    // Get book and inventory statistics
    $stats = $pdo->query("
        SELECT
            COUNT(*) AS total_books,
            COALESCE(SUM(quantity), 0) AS total_copies
        FROM books
    ")->fetch();

    $totalBooks = (int) $stats['total_books'];
    $totalCopies = (int) $stats['total_copies'];

    // Get category count
    $totalCategories = (int) $pdo->query("
        SELECT COUNT(*) FROM categories
    ")->fetchColumn();

    // Get the five most recently added books
    $recentBooks = $pdo->query("
        SELECT
            b.id,
            b.title,
            b.author,
            b.isbn,
            b.quantity,
            b.created_at,
            c.name AS category_name
        FROM books b
        LEFT JOIN categories c
            ON b.category_id = c.id
        ORDER BY b.created_at DESC, b.id DESC
        LIMIT 5
    ")->fetchAll();

} catch (PDOException $e) {
    error_log('Dashboard query error: ' . $e->getMessage());
}

function escapeHtml($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

require __DIR__ . '/includes/header.php';

?>

<main class="main-content">

    <!-- WELCOME / HERO SECTION -->

    <section class="welcome-panel">

        <div class="hero-copy">

            <div class="hero-eyebrow">
                <span class="hero-eyebrow-dot"></span>
                YOUR LIBRARY, IN GOOD HANDS
            </div>

            <h1>
                Every book has
                <em>a place.</em>
            </h1>

            <p class="welcome-copy">
                A simpler way to organize your collection,
                manage your inventory, and keep every
                story within reach.
            </p>

            <div class="hero-actions">

                <a href="/books/create.php" class="button button-light">
                    <span>＋</span>
                    Add a new book
                </a>

                <a href="/books/index.php" class="hero-text-link">
                    Explore collection <span>↗</span>
                </a>

            </div>

            <div class="hero-bottom-note">
                <span class="hero-line"></span>
                A SPACE FOR EVERY STORY.
            </div>

        </div>


        <!-- DECORATIVE BOOK ILLUSTRATION -->

        <div class="hero-art" aria-hidden="true">

            <div class="art-circle"></div>

            <div class="art-ring"></div>

            <div class="book book-one">
                <span>THE ART OF</span>
                <strong>STORIES</strong>
                <i></i>
                <small>VOL. 01</small>
            </div>

            <div class="book book-two">
                <span>COLLECTIVE</span>
                <strong>IDEAS</strong>
                <i></i>
                <small>EDITION 24</small>
            </div>

            <div class="book book-three">
                <span>THE LITTLE</span>
                <strong>THINGS</strong>
                <i></i>
                <small>PAGE 001</small>
            </div>

            <div class="art-caption">
                <span>01 / COLLECTION</span>
                <span>BUILT ON STORIES</span>
            </div>

        </div>

    </section>


    <!-- OVERVIEW SECTION -->

    <section class="section-block">

        <div class="section-heading">

            <div>
                <p class="eyebrow">YOUR COLLECTION AT A GLANCE</p>
                <h2>Library overview</h2>
            </div>

            <span class="live-indicator">
                <span></span>
                LIVE DATABASE
            </span>

        </div>


        <div class="stats-grid">

            <article class="stat-card stat-card-featured">

                <div class="stat-top">
                    <span class="stat-icon">▤</span>
                    <span class="stat-number-label">01</span>
                </div>

                <p class="stat-label">Book titles</p>

                <h3 class="stat-value">
                    <?= number_format($totalBooks) ?>
                </h3>

                <p class="stat-footnote">
                    Total registered book records
                </p>

                <div class="stat-decoration">B</div>

            </article>


            <article class="stat-card">

                <div class="stat-top">
                    <span class="stat-icon icon-lime">▦</span>
                    <span class="stat-number-label">02</span>
                </div>

                <p class="stat-label">Categories</p>

                <h3 class="stat-value">
                    <?= number_format($totalCategories) ?>
                </h3>

                <p class="stat-footnote">
                    Different book classifications
                </p>

            </article>


            <article class="stat-card">

                <div class="stat-top">
                    <span class="stat-icon icon-coral">▥</span>
                    <span class="stat-number-label">03</span>
                </div>

                <p class="stat-label">Total copies</p>

                <h3 class="stat-value">
                    <?= number_format($totalCopies) ?>
                </h3>

                <p class="stat-footnote">
                    Combined inventory quantity
                </p>

            </article>

        </div>

    </section>


    <!-- CONTENT SECTION -->

    <section class="content-grid">


        <!-- RECENT BOOKS -->

        <article class="panel recent-panel">

            <div class="panel-heading">

                <div>
                    <p class="eyebrow">RECENTLY ADDED</p>
                    <h2>Latest in the collection</h2>
                </div>

                <a href="/books/index.php" class="text-link">
                    View collection <span>↗</span>
                </a>

            </div>


            <?php if (!empty($recentBooks)): ?>

                <div class="table-responsive">

                    <table class="books-table">

                        <thead>
                            <tr>
                                <th>BOOK DETAILS</th>
                                <th>CATEGORY</th>
                                <th>QUANTITY</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($recentBooks as $book): ?>

                                <tr>

                                    <td>
                                        <div class="book-details">

                                            <div class="book-mini-icon">
                                                <?= escapeHtml(
                                                    strtoupper(substr($book['title'], 0, 1))
                                                ) ?>
                                            </div>

                                            <div>
                                                <strong>
                                                    <?= escapeHtml($book['title']) ?>
                                                </strong>

                                                <small>
                                                    <?= escapeHtml($book['author']) ?>
                                                </small>
                                            </div>

                                        </div>
                                    </td>

                                    <td>
                                        <span class="category-tag">
                                            <?= escapeHtml(
                                                $book['category_name'] ?? 'Uncategorized'
                                            ) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="quantity-value">
                                            <?= number_format((int) $book['quantity']) ?>
                                        </span>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php else: ?>

                <div class="empty-state">

                    <div class="empty-book-icon">▤</div>

                    <h3>Your collection starts here.</h3>

                    <p>
                        No books have been registered yet.
                        Add your first title to get things started.
                    </p>

                    <a href="/books/create.php" class="button button-dark">
                        ＋ Add your first book
                    </a>

                </div>

            <?php endif; ?>

        </article>


        <!-- QUICK ACTIONS -->

        <article class="panel actions-panel">

            <div class="panel-heading">
                <div>
                    <p class="eyebrow">MAKE SOMETHING HAPPEN</p>
                    <h2>Quick actions</h2>
                </div>
            </div>


            <nav class="quick-actions" aria-label="Quick actions">

                <a href="/books/create.php" class="quick-action">

                    <span class="action-icon action-green">＋</span>

                    <span class="action-text">
                        <strong>Add a book</strong>
                        <small>Register a new title</small>
                    </span>

                    <span class="action-arrow">↗</span>

                </a>


                <a href="/books/index.php" class="quick-action">

                    <span class="action-icon action-yellow">⌕</span>

                    <span class="action-text">
                        <strong>Browse books</strong>
                        <small>Explore your collection</small>
                    </span>

                    <span class="action-arrow">↗</span>

                </a>


                <a href="/categories/index.php" class="quick-action">

                    <span class="action-icon action-orange">▦</span>

                    <span class="action-text">
                        <strong>Manage categories</strong>
                        <small>Organize your book types</small>
                    </span>

                    <span class="action-arrow">↗</span>

                </a>

            </nav>


            <div class="actions-note">

                <span class="note-icon">✳</span>

                <div>
                    <strong>Keep things in order.</strong>
                    <p>
                        A well-organized library
                        is a well-loved library.
                    </p>
                </div>

            </div>

        </article>

    </section>


    <!-- BOTTOM FOOTNOTE -->

    <div class="dashboard-footnote">
        <span>DESIGNED FOR READERS. ORGANIZED FOR EVERYONE.</span>
        <span>SHELFWISE / BOOK MANAGEMENT SYSTEM</span>
    </div>

</main>


<?php require __DIR__ . '/includes/footer.php'; ?>
