<?php
$isLost = $item['report_type'] === 'Lost';
$pageTitle = claimLabel($item['report_type']);
?>
<div class="row justify-content-center">
    <div class="col-lg-7">
        <h1 class="h3"><?= $isLost ? 'Did you find this item?' : 'Is this item yours?' ?></h1>
        <p class="text-secondary">Campus staff will review your request and contact you.</p>

        <div class="alert alert-light border">
            <strong><?= e($item['item_name']) ?></strong><br>
            <span class="small"><?= e($item['report_type']) ?> &middot; <?= e($item['category']) ?> &middot; <?= e($item['location_text']) ?></span>
        </div>

        <?php if ($errors): ?>
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form class="card card-body" method="post" enctype="multipart/form-data" action="index.php?action=claim&amp;id=<?= e($item['id']) ?>">
            <?= csrfField() ?>
            <div class="mb-3">
                <label class="form-label" for="claimant_name">Your name</label>
                <input class="form-control" id="claimant_name" name="claimant_name" maxlength="120" required
                       value="<?= e($old['claimant_name'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label" for="contact_info">Email or phone number</label>
                <input class="form-control" id="contact_info" name="contact_info" maxlength="100" required
                       value="<?= e($old['contact_info'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label" for="verification_notes"><?= $isLost ? 'Where and how did you find it?' : 'What proves that it is yours?' ?></label>
                <textarea class="form-control" id="verification_notes" name="verification_notes" rows="4" maxlength="1500"><?= e($old['verification_notes'] ?? '') ?></textarea>
                <div class="form-text">Only campus staff can see your contact details.</div>
            </div>
            <div class="mb-3">
                <label class="form-label" for="proof_image"><?= $isLost ? 'Photo of the item you found' : 'Proof photo that this item is yours' ?></label>
                <input class="form-control" type="file" id="proof_image" name="proof_image" required
                       accept="image/jpeg,image/png,image/webp">
                <div class="form-text">
                    <?= $isLost ? 'Show the item you are holding.' : 'For example, a photo of you with the item, your receipt, or an older photo of it.' ?>
                    JPG, PNG or WebP, up to 5 MB. Only campus staff can see it.
                    If the form shows an error, choose the photo again.
                </div>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-success" type="submit">Send request</button>
                <a class="btn btn-outline-secondary" href="index.php">Cancel</a>
            </div>
        </form>
    </div>
</div>
