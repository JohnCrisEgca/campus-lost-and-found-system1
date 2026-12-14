<?php $pageTitle = 'Staff sign in'; ?>
<section class="form-page staff-page">
    <a class="back-link" href="index.php">← Back to the board</a>
    <div class="form-heading"><p class="eyebrow">CAMPUS TEAM</p><h1>Staff sign in.</h1><p>Review claim requests and help reunite people with their things.</p></div>
    <?php if ($errors): ?><div class="form-errors" role="alert"><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <form class="form-card" method="post" action="index.php?action=staff-login">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <label>Staff password<input class="form-control" type="password" name="password" required autocomplete="current-password"></label>
        <div class="form-actions"><button class="button button-dark btn" type="submit">Sign in <span aria-hidden="true">→</span></button></div>
    </form>
</section>
