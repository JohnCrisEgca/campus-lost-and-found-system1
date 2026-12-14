<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f5f6f1">
    <title><?= isset($pageTitle) ? e($pageTitle) . ' — ' : '' ?>Find it. Bring it home. · Campus Found</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header navbar">
    <a class="brand" href="index.php" aria-label="Campus Found home">
        <span class="brand-mark" aria-hidden="true">✳</span>
        <span>campus<span class="brand-light">found</span></span>
    </a>
    <nav class="main-nav" aria-label="Main navigation">
        <a href="index.php#browse">Browse items</a>
        <a href="index.php?action=create" class="nav-report"><span aria-hidden="true">＋</span> Report an item</a>
        <?php if (!empty($_SESSION['staff_authenticated'])): ?>
            <a href="index.php?action=staff">Staff desk</a>
            <form method="post" action="index.php?action=staff-logout" class="nav-inline">
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                <button class="nav-link" type="submit">Sign out</button>
            </form>
        <?php else: ?>
            <a class="staff-link" href="index.php?action=staff-login">Staff</a>
        <?php endif; ?>
    </nav>
</header>
<main>
<?php if ($flash): ?>
    <div class="flash flash-<?= e($flash['kind']) ?>" role="status"><?= e($flash['message']) ?></div>
<?php endif; ?>
