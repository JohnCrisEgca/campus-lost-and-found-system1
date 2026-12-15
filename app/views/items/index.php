<!-- Welcome banner -->
<section class="surface border rounded-3 p-4 p-md-5 mb-4 text-center">
    <h1 class="display-6 fw-bold">Campus Lost and Found</h1>
    <p class="lead text-secondary">Lost or found something on campus? Report it here so it can get back to its owner.</p>
    <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
        <a class="btn btn-success" href="index.php?action=create">Report an item</a>
        <a class="btn btn-outline-success" href="index.php?type=Found&amp;status=Open#items">See found items</a>
    </div>
</section>

<!-- Summary numbers -->
<div class="row g-3 mb-4 text-center">
    <?php foreach (['total' => 'Total reports', 'open' => 'Still open', 'claimed' => 'Claimed'] as $key => $label): ?>
        <div class="col-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="h3 mb-0 text-brand"><?= e($stats[$key]) ?></div>
                    <div class="small text-secondary"><?= e($label) ?></div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- Search and filters -->
<form class="row g-2 mb-4" id="items" method="get" action="index.php#items">
    <div class="col-12 col-lg-4">
        <input class="form-control" type="search" name="q" value="<?= e($filters['q']) ?>"
               placeholder="Search item or place" aria-label="Search item or place">
    </div>
    <div class="col-12 col-sm-4 col-lg-2">
        <select class="form-select" name="type" aria-label="Report type">
            <option value="">Lost and found</option>
            <?php foreach (['Lost', 'Found'] as $option): ?>
                <option value="<?= e($option) ?>" <?= $filters['type'] === $option ? 'selected' : '' ?>><?= e($option) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-12 col-sm-4 col-lg-2">
        <select class="form-select" name="category" aria-label="Category">
            <option value="">All categories</option>
            <?php foreach ($categories as $option): ?>
                <option value="<?= e($option) ?>" <?= $filters['category'] === $option ? 'selected' : '' ?>><?= e($option) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-12 col-sm-4 col-lg-2">
        <select class="form-select" name="status" aria-label="Status">
            <option value="">Any status</option>
            <?php foreach (['Open', 'Claimed'] as $option): ?>
                <option value="<?= e($option) ?>" <?= $filters['status'] === $option ? 'selected' : '' ?>><?= e($option) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-12 col-lg-2 d-flex gap-2">
        <button class="btn btn-success flex-grow-1" type="submit">Search</button>
        <a class="btn btn-outline-secondary" href="index.php#items">Clear</a>
    </div>
</form>

<!-- Item cards -->
<?php if (!$items): ?>
    <div class="alert alert-light border text-center">No reports found. Try a different search.</div>
<?php endif; ?>

<div class="row g-3">
    <?php foreach ($items as $item): ?>
        <div class="col-12 col-sm-6 col-lg-4">
            <div class="card h-100">
                <div class="card-body">
                    <span class="badge <?= $item['report_type'] === 'Found' ? 'text-bg-success' : 'text-bg-warning' ?>"><?= e($item['report_type']) ?></span>
                    <?php if ($item['status'] === 'Claimed'): ?>
                        <span class="badge text-bg-secondary">Claimed</span>
                    <?php endif; ?>
                    <h2 class="h5 card-title mt-2"><?= e($item['item_name']) ?></h2>
                    <p class="small text-secondary mb-2"><?= e($item['category']) ?> &middot; <?= e(formatDate($item['date_reported'])) ?></p>
                    <p class="card-text text-truncate"><?= e($item['description'] ?: 'No description.') ?></p>
                    <p class="small mb-0"><strong>Location:</strong> <?= e($item['location_text']) ?></p>
                </div>
                <div class="card-footer bg-transparent d-flex gap-2">
                    <a class="btn btn-sm btn-outline-success" href="index.php?action=view&amp;id=<?= e($item['id']) ?>">View details</a>
                    <?php if ($item['status'] === 'Open'): ?>
                        <a class="btn btn-sm btn-success" href="index.php?action=claim&amp;id=<?= e($item['id']) ?>"><?= e(claimLabel($item['report_type'])) ?></a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- Page numbers (they keep the current filters) -->
<?php if ($pages > 1): ?>
    <nav class="mt-4" aria-label="Item pages">
        <ul class="pagination justify-content-center flex-wrap">
            <?php for ($number = 1; $number <= $pages; $number++): ?>
                <li class="page-item <?= $number === $page ? 'active' : '' ?>">
                    <a class="page-link" href="index.php?<?= e(http_build_query(array_filter($filters, 'strlen') + ['page' => $number])) ?>#items"><?= $number ?></a>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>
<?php endif; ?>
