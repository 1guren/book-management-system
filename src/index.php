<?php

$pageTitle = 'Dashboard';
$currentPage = 'dashboard';

require __DIR__ . '/includes/header.php';

?>

<main class="main-content">

    <!-- WELCOME SECTION -->

    <section class="welcome-panel">

        <div>

            <p class="eyebrow">
                LIBRARY ADMINISTRATION
            </p>

            <h1>
                Good day, Librarian.
            </h1>

            <p class="welcome-copy">
                Manage your library collection, keep book records
                organized, and monitor inventory from one place.
            </p>

        </div>

        <a class="button button-primary" href="/books/create.php">
            <span>＋</span>
            Add a book
        </a>

    </section>


    <!-- STATISTICS -->

    <section class="section-block">

        <div class="section-heading">

            <div>

                <p class="eyebrow">
                    AT A GLANCE
                </p>

                <h2>
                    Library overview
                </h2>

            </div>

            <span class="status-note">
                <span class="status-dot"></span>
                System dashboard
            </span>

        </div>


        <div class="stats-grid">

            <article class="stat-card">

                <div class="stat-icon icon-blue">
                    ▤
                </div>

                <p class="stat-label">
                    Total book records
                </p>

                <p class="stat-value">
                    —
                </p>

                <p class="stat-footnote">
                    Book records will appear after integration.
                </p>

            </article>


            <article class="stat-card">

                <div class="stat-icon icon-violet">
                    ▦
                </div>

                <p class="stat-label">
                    Categories
                </p>

                <p class="stat-value">
                    —
                </p>

                <p class="stat-footnote">
                    Category records will appear after integration.
                </p>

            </article>


            <article class="stat-card">

                <div class="stat-icon icon-amber">
                    ▥
                </div>

                <p class="stat-label">
                    Total copies
                </p>

                <p class="stat-value">
                    —
                </p>

                <p class="stat-footnote">
                    Inventory totals will be calculated after integration.
                </p>

            </article>

        </div>

    </section>


    <!-- MAIN CONTENT -->

    <section class="content-grid">


        <!-- BOOK RECORDS -->

        <article class="panel">

            <div class="panel-heading">

                <div>

                    <p class="eyebrow">
                        COLLECTION
                    </p>

                    <h2>
                        Book records
                    </h2>

                </div>

                <a class="text-link" href="/books/index.php">
                    View all →
                </a>

            </div>


            <div class="empty-state">

                <div class="empty-state-icon">
                    ▤
                </div>

                <h3>
                    Your book list will appear here
                </h3>

                <p>
                    Book records will be displayed here
                    once the listing module is integrated.
                </p>

                <a class="button button-secondary"
                   href="/books/create.php">

                    Add your first book

                </a>

            </div>

        </article>


        <!-- QUICK ACTIONS -->

        <article class="panel">

            <div class="panel-heading">

                <div>

                    <p class="eyebrow">
                        SHORTCUTS
                    </p>

                    <h2>
                        Quick actions
                    </h2>

                </div>

            </div>


            <nav class="quick-actions" aria-label="Quick actions">

                <a class="quick-action"
                   href="/books/create.php">

                    <span class="quick-action-icon icon-blue">
                        ＋
                    </span>

                    <span>
                        <strong>Add a book</strong>
                        <small>Create a new book record</small>
                    </span>

                    <span class="quick-arrow">→</span>

                </a>


                <a class="quick-action"
                   href="/books/index.php">

                    <span class="quick-action-icon icon-violet">
                        ⌕
                    </span>

                    <span>
                        <strong>Browse books</strong>
                        <small>View, search, and filter records</small>
                    </span>

                    <span class="quick-arrow">→</span>

                </a>


                <a class="quick-action"
                   href="/categories/index.php">

                    <span class="quick-action-icon icon-amber">
                        ▦
                    </span>

                    <span>
                        <strong>Manage categories</strong>
                        <small>Organize the library collection</small>
                    </span>

                    <span class="quick-arrow">→</span>

                </a>

            </nav>

        </article>

    </section>


    <p class="integration-note">

        <strong>Development note:</strong>

        This is the initial dashboard.
        Book and category modules will be connected
        as the team branches are merged.

    </p>

</main>


<?php require __DIR__ . '/includes/footer.php'; ?>