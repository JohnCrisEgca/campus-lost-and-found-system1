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

        <form class="card card-body" method="post" action="index.php?action=<?= $id ? 'update-item' : 'report' ?>">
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
                <div class="col-12 d-flex gap-2">
                    <button class="btn btn-success" type="submit"><?= $id ? 'Save changes' : 'Post report' ?></button>
                    <a class="btn btn-outline-secondary" href="<?= e($backUrl) ?>">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
