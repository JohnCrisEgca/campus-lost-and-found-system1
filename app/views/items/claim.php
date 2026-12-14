<?php $pageTitle = 'Claim an item'; ?>
<section class="form-page">
    <a class="back-link" href="index.php">← Back to the board</a>
    <div class="form-heading"><p class="eyebrow">A LITTLE MORE INFORMATION</p><h1>Is this yours?</h1><p>Tell campus staff how to reach you and what makes you sure it’s yours.</p></div>
    <div class="claim-summary"><span class="summary-icon">✳</span><div><span class="item-meta"><?= e($item['report_type']) ?> · <?= e($item['category']) ?></span><strong><?= e($item['item_name']) ?></strong><span class="item-location">⌖ <?= e($item['location_text']) ?></span></div></div>
    <?php if ($errors): ?><div class="form-errors" role="alert"><strong>Please check the details below.</strong><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <form class="form-card" method="post" action="index.php?action=claim&amp;id=<?= e($item['id']) ?>">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <label>Your name<input class="form-control" name="claimant_name" maxlength="120" required autocomplete="name" value="<?= e($old['claimant_name'] ?? '') ?>"></label>
        <label>Email or phone number<input class="form-control" name="contact_info" maxlength="100" required autocomplete="email" placeholder="So staff can get in touch" value="<?= e($old['contact_info'] ?? '') ?>"></label>
        <label>What helps identify it as yours?<textarea class="form-control" name="verification_notes" rows="4" maxlength="1500" placeholder="A unique mark, what was inside, or another detail only the owner would know..."><?= e($old['verification_notes'] ?? '') ?></textarea></label>
        <p class="privacy-note"><span aria-hidden="true">🔒</span> Your contact information is only visible to authorized campus staff.</p>
        <div class="form-actions"><button class="button button-dark btn" type="submit">Send claim request <span aria-hidden="true">→</span></button><a class="cancel-link" href="index.php">Cancel</a></div>
    </form>
</section>
