<?php $pageTitle = 'Staff login'; ?>
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-4">
        <h1 class="h3 mb-3 text-center">Staff login</h1>

        <?php if ($error): ?>
            <div class="alert alert-danger" role="alert"><?= e($error) ?></div>
        <?php endif; ?>

        <form class="card card-body" method="post" action="index.php?action=staff-login">
            <?= csrfField() ?>
            <label class="form-label" for="password">Staff password</label>
            <input class="form-control mb-3" id="password" type="password" name="password" required autocomplete="current-password">
            <button class="btn btn-success" type="submit">Sign in</button>
        </form>
    </div>
</div>
