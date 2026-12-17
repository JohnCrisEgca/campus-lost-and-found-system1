<?php
$pageTitle = $id ? 'Edit report' : 'Report an item';
$backUrl = $id ? 'index.php?action=staff' : 'index.php';
?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <h1 class="h3 mb-3"><?= e($pageTitle) ?></h1>

        <?php if ($errors): ?>
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form class="card card-body" method="post" enctype="multipart/form-data" action="index.php?action=<?= $id ? 'update-item' : 'report' ?>">
            <?= csrfField() ?>
            <?php if ($id): ?>
                <input type="hidden" name="id" value="<?= e($id) ?>">
            <?php endif; ?>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="report_type">What are you reporting?</label>
                    <select class="form-select" id="report_type" name="report_type" required>
                        <option value="">Choose one</option>
                        <option value="Lost" <?= ($old['report_type'] ?? '') === 'Lost' ? 'selected' : '' ?>>I lost something</option>
                        <option value="Found" <?= ($old['report_type'] ?? '') === 'Found' ? 'selected' : '' ?>>I found something</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="category">Category</label>
                    <select class="form-select" id="category" name="category" required>
                        <option value="">Choose a category</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= e($category) ?>" <?= ($old['category'] ?? '') === $category ? 'selected' : '' ?>><?= e($category) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label" for="item_name">Item name</label>
                    <input class="form-control" id="item_name" name="item_name" maxlength="120" required
                           placeholder="Example: Blue water bottle" value="<?= e($old['item_name'] ?? '') ?>">
                </div>
                <div class="col-md-8">
                    <label class="form-label" for="location_text">Where on campus?</label>
                    <input class="form-control" id="location_text" name="location_text" maxlength="150" required
                           placeholder="Example: Library, 2nd floor" value="<?= e($old['location_text'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="date_reported">Date</label>
                    <input class="form-control" id="date_reported" name="date_reported" type="date" required
                           max="<?= e(date('Y-m-d')) ?>" value="<?= e($old['date_reported'] ?? '') ?>">
                </div>
                <div class="col-12">
                    <label class="form-label" for="description">Description (optional)</label>
                    <textarea class="form-control" id="description" name="description" rows="4" maxlength="3000"
                              placeholder="Color, brand or other details"><?= e($old['description'] ?? '') ?></textarea>
                </div>
                <div class="col-12">
                    <label class="form-label" for="reporter_contact">Your email or phone number</label>
                    <input class="form-control" id="reporter_contact" name="reporter_contact" maxlength="100" required
                           autocomplete="email" placeholder="How campus staff can contact you"
                           value="<?= e($old['reporter_contact'] ?? '') ?>">
                    <div class="form-text">Your contact information is private and visible to campus staff only.</div>
                </div>
                <div class="col-12">
                    <label class="form-label" for="item_photo">Photo of the item (optional)</label>
                    <input class="form-control" id="item_photo" name="item_photo" type="file"
                           accept="image/jpeg,image/png,image/webp">
                    <div class="form-text">JPG, PNG or WebP, up to 5 MB.</div>
                    <?php if ($id && !empty($old['item_photo'])): ?>
                        <div class="mt-2">
                            <img class="item-photo-preview rounded border" src="index.php?action=item-photo&amp;id=<?= e($id) ?>"
                                 alt="Current photo of <?= e($old['item_name'] ?? 'reported item') ?>">
                            <div class="form-check mt-2">
                                <input class="form-check-input" id="remove_item_photo" name="remove_item_photo" type="checkbox" value="1">
                                <label class="form-check-label" for="remove_item_photo">Remove current photo</label>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="col-12 d-flex gap-2">
                    <button class="btn btn-success" type="submit"><?= $id ? 'Save changes' : 'Post report' ?></button>
                    <a class="btn btn-outline-secondary" href="<?= e($backUrl) ?>">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
