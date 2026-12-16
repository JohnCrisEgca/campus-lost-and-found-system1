<!doctype html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="only light">
    <title><?= isset($pageTitle) ? e($pageTitle) . ' | ' : '' ?>Campus Lost &amp; Found</title>
    <link rel="stylesheet" href="assets/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-md navbar-dark bg-brand">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">Campus Lost &amp; Found</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Open menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-md-center gap-md-2">
                <li class="nav-item"><a class="nav-link" href="index.php#items">Browse items</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?action=create">Report an item</a></li>
                <?php if (isStaff()): ?>
                    <li class="nav-item"><a class="nav-link" href="index.php?action=staff">Staff desk</a></li>
                    <li class="nav-item">
                        <form method="post" action="index.php?action=staff-logout">
                            <?= csrfField() ?>
                            <button class="btn btn-outline-light btn-sm" type="submit">Sign out</button>
                        </form>
                    </li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="index.php?action=staff-login">Staff login</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<main class="container py-4 flex-grow-1">
<?php if ($flash): ?>
    <div class="alert alert-<?= $flash['kind'] === 'error' ? 'danger' : 'success' ?> alert-dismissible fade show" role="alert">
        <?= e($flash['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>
