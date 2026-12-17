<?php $pageTitle = $item['item_name']; ?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <a class="d-inline-block mb-3" href="index.php#items">&larr; Back to items</a>

        <div class="card">
            <?php if (!empty($item['item_photo'])): ?>
                <img class="item-photo-detail card-img-top" src="index.php?action=item-photo&amp;id=<?= e($item['id']) ?>"
                     alt="Photo of <?= e($item['item_name']) ?>">
            <?php endif; ?>
            <div class="card-body p-4">
                <span class="badge <?= $item['report_type'] === 'Found' ? 'text-bg-success' : 'text-bg-warning' ?>"><?= e($item['report_type']) ?></span>
                <h1 class="h3 mt-2 mb-3"><?= e($item['item_name']) ?></h1>

                <dl class="row">
                    <dt class="col-sm-4">Category</dt>
                    <dd class="col-sm-8"><?= e($item['category']) ?></dd>
                    <dt class="col-sm-4">Location</dt>
                    <dd class="col-sm-8"><?= e($item['location_text']) ?></dd>
                    <dt class="col-sm-4">Date reported</dt>
                    <dd class="col-sm-8"><?= e(formatDate($item['date_reported'])) ?></dd>
                    <dt class="col-sm-4">Status</dt>
                    <dd class="col-sm-8"><?= e($item['status']) ?></dd>
                    <dt class="col-sm-4">Description</dt>
                    <dd class="col-sm-8"><?= nl2br(e($item['description'] ?: 'No description.')) ?></dd>
                </dl>

                <?php if ($item['status'] === 'Open'): ?>
                    <a class="btn btn-success" href="index.php?action=claim&amp;id=<?= e($item['id']) ?>"><?= e(claimLabel($item['report_type'])) ?></a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
