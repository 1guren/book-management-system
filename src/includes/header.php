<?php

$pageTitle = $pageTitle ?? 'Book Management System';
$currentPage = $currentPage ?? '';

$navItems = [
    [
        'key' => 'dashboard',
        'label' => 'Dashboard',
        'href' => '/index.php',
        'icon' => '⌂'
    ],
    [
        'key' => 'books',
        'label' => 'Books',
        'href' => '/books/index.php',
        'icon' => '▤'
    ],
    [
        'key' => 'categories',
        'label' => 'Categories',
        'href' => '/categories/index.php',
        'icon' => '▦'
    ]
];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="theme-color" content="#f5f7fb">

    <title>
        <?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?>
        | Shelfwise
    </title>

    <link rel="stylesheet" href="/assets/css/style.css">

    <script src="/assets/js/app.js" defer></script>
</head>

<body>

<div class="app-shell">

    <!-- SIDEBAR -->

    <aside class="sidebar" id="sidebar">

        <a class="brand" href="/index.php">

            <span class="brand-mark">S</span>

            <span class="brand-text">
                shelfwise
                <small>BOOK MANAGEMENT</small>
            </span>

        </a>

        <div class="sidebar-label">
            WORKSPACE
        </div>

        <nav class="side-nav" aria-label="Main navigation">

            <?php foreach ($navItems as $item): ?>

                <a
                    class="nav-link <?= $currentPage === $item['key'] ? 'active' : '' ?>"
                    href="<?= htmlspecialchars($item['href'], ENT_QUOTES, 'UTF-8') ?>"
                    <?= $currentPage === $item['key'] ? 'aria-current="page"' : '' ?>
                >

                    <span class="nav-icon">
                        <?= $item['icon'] ?>
                    </span>

                    <span>
                        <?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?>
                    </span>

                </a>

            <?php endforeach; ?>

        </nav>

        <div class="sidebar-bottom">

            <div class="sidebar-help-icon">?</div>

            <strong>Need a hand?</strong>

            <p>
                Check the project README for setup
                and development notes.
            </p>

            <span class="help-link">
                Project Documentation
            </span>

        </div>

        <div class="sidebar-version">
            LABORATORY PROJECT · PHP 8.x
        </div>

    </aside>


    <!-- MAIN PAGE -->

    <div class="page-area">

        <header class="topbar">

            <button
                class="menu-toggle"
                type="button"
                aria-label="Toggle navigation"
                aria-controls="sidebar"
                aria-expanded="false"
            >
                ☰
            </button>

            <div class="breadcrumb">

                <span>Workspace</span>

                <span class="breadcrumb-separator">/</span>

                <strong>
                    <?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?>
                </strong>

            </div>

            <div class="topbar-right">

                <span class="environment-pill">
                    <span class="status-dot"></span>
                    Development
                </span>

                <div class="avatar" aria-label="Administrator">
                    A
                </div>

            </div>

        </header>