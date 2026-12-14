<?php $isEdit = isset($item); $pageTitle = $isEdit ? 'Edit an item report' : 'Report an item'; ?>
<section class="form-page">
    <a class="back-link" href="<?= $isEdit ? 'index.php?action=staff' : 'index.php' ?>">← <?= $isEdit ? 'Back to staff desk' : 'Back to the board' ?></a>
    <div class="form-heading"><p class="eyebrow"><?= $isEdit ? 'STAFF · ITEM MANAGEMENT' : 'LET’S GET IT BACK' ?></p><h1><?= $isEdit ? 'Update this report.' : 'Make a report.' ?></h1><p><?= $isEdit ? 'Keep the campus report accurate and helpful.' : 'A few details can help the right person find their way back to their things.' ?></p></div>
    <?php if ($errors): ?><div class="form-errors" role="alert"><strong>Almost there.</strong><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <form class="form-card" method="post" action="index.php?action=<?= $isEdit ? 'update-item' : 'report' ?>">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= e($item['id']) ?>"><?php endif; ?>
        <div class="form-row">
            <label>What are you reporting?<select class="form-select" name="report_type" required><option value="">Choose one</option><option value="Lost" <?= ($old['report_type'] ?? '') === 'Lost' ? 'selected' : '' ?>>I lost something</option><option value="Found" <?= ($old['report_type'] ?? '') === 'Found' ? 'selected' : '' ?>>I found something</option></select></label>
            <label>Category<select class="form-select" name="category" required><option value="">Choose a category</option><?php foreach (ItemModel::categories() as $category): ?><option value="<?= e($category) ?>" <?= ($old['category'] ?? '') === $category ? 'selected' : '' ?>><?= e($category) ?></option><?php endforeach; ?></select></label>
        </div>
        <label>Item name<input class="form-control" name="item_name" maxlength="120" required placeholder="e.g. Blue Hydro Flask" value="<?= e($old['item_name'] ?? '') ?>"></label>
        <div class="form-row">
            <label>Where on campus?<input class="form-control" name="location_text" maxlength="150" required placeholder="e.g. Library, second floor" value="<?= e($old['location_text'] ?? '') ?>"></label>
            <label>Date <input class="form-control" name="date_reported" type="date" max="<?= e(date('Y-m-d')) ?>" required value="<?= e($old['date_reported'] ?? date('Y-m-d')) ?>"></label>
        </div>
        <label>A few more details <span class="optional">(optional)</span><textarea class="form-control" name="description" rows="4" maxlength="3000" placeholder="Color, brand, or any detail that might help identify it..."><?= e($old['description'] ?? '') ?></textarea></label>
        <p class="privacy-note"><span aria-hidden="true">♡</span> Please don’t include personal contact details here. Claim requests go privately to campus staff.</p>
        <div class="form-actions"><button class="button button-dark btn" type="submit"><?= $isEdit ? 'Save changes' : 'Post your report' ?> <span aria-hidden="true">→</span></button><a class="cancel-link" href="<?= $isEdit ? 'index.php?action=staff' : 'index.php' ?>">Cancel</a></div>
    </form>
</section>
