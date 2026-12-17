<?php $pageTitle = 'Staff desk'; ?>
<h1 class="h3 mb-4">Staff desk</h1>

<!-- Staff-only summary -->
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-4">
        <div class="card h-100"><div class="card-body">
            <div class="h3 mb-0 text-brand"><?= e($stats['pending_claims']) ?></div>
            <div class="small text-secondary">Pending claims</div>
        </div></div>
    </div>
    <div class="col-12 col-sm-6 col-xl-4">
        <div class="card h-100"><div class="card-body">
            <div class="h3 mb-0 text-brand"><?= e($stats['found_this_month']) ?></div>
            <div class="small text-secondary">Items found this month</div>
        </div></div>
    </div>
    <div class="col-12 col-sm-6 col-xl-4">
        <div class="card h-100"><div class="card-body">
            <div class="h5 mb-1 text-brand"><?= e($stats['top_category'] ?? 'No reports yet') ?></div>
            <div class="small text-secondary">Top category<?= $stats['top_category'] !== null ? ' · ' . e($stats['top_category_count']) . ' reports' : '' ?></div>
        </div></div>
    </div>
</div>

<!-- 1. Claims waiting for a decision -->
<h2 class="h5">Pending claim requests <span class="badge text-bg-warning"><?= e(count($claims)) ?></span></h2>

<?php if (!$claims): ?>
    <div class="alert alert-light border">No claim requests are waiting.</div>
<?php endif; ?>

<div class="row g-3 mb-4">
    <?php foreach ($claims as $claim): ?>
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-body">
                    <h3 class="h6 fw-bold"><?= e($claim['item_name']) ?></h3>
                    <p class="small text-secondary"><?= e($claim['report_type']) ?> &middot; <?= e($claim['location_text']) ?></p>
                    <dl class="row small mb-0">
                        <dt class="col-4">Name</dt>
                        <dd class="col-8"><?= e($claim['claimant_name']) ?></dd>
                        <dt class="col-4">Contact</dt>
                        <dd class="col-8"><?= e($claim['contact_info']) ?></dd>
                        <dt class="col-4">Details</dt>
                        <dd class="col-8"><?= e($claim['verification_notes'] ?: 'No details.') ?></dd>
                        <dt class="col-4">Sent</dt>
                        <dd class="col-8"><?= e(formatDate($claim['created_at'])) ?></dd>
                    </dl>
                    <?php if (!empty($claim['proof_image'])): ?>
                        <a class="d-inline-block mt-3" href="index.php?action=proof&amp;id=<?= e($claim['id']) ?>" target="_blank" rel="noopener">
                            <img class="proof-thumb img-thumbnail" src="index.php?action=proof&amp;id=<?= e($claim['id']) ?>"
                                 alt="Proof photo from <?= e($claim['claimant_name']) ?>">
                        </a>
                        <div class="form-text">Click the photo to open it full size.</div>
                    <?php else: ?>
                        <p class="small text-secondary mt-3 mb-0">No proof photo (this request was sent before photos were required).</p>
                    <?php endif; ?>
                </div>
                <div class="card-footer bg-transparent d-flex gap-2">
                    <form method="post" action="index.php?action=staff-review"
                          data-confirm="Approve this claim and mark the item as claimed?">
                        <?= csrfField() ?>
                        <input type="hidden" name="claim_id" value="<?= e($claim['id']) ?>">
                        <input type="hidden" name="decision" value="Approved">
                        <button class="btn btn-sm btn-success" type="submit">Approve</button>
                    </form>
                    <form method="post" action="index.php?action=staff-review" data-confirm="Decline this claim?">
                        <?= csrfField() ?>
                        <input type="hidden" name="claim_id" value="<?= e($claim['id']) ?>">
                        <input type="hidden" name="decision" value="Rejected">
                        <button class="btn btn-sm btn-outline-danger" type="submit">Decline</button>
                    </form>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- 2. Claims already approved or declined -->
<?php if ($history): ?>
    <h2 class="h5">Recent decisions</h2>
    <div class="card mb-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr><th>Item</th><th>Name</th><th class="d-none d-md-table-cell">Contact</th><th>Decision</th><th class="d-none d-md-table-cell">Date claimed</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($history as $record): ?>
                        <tr>
                            <td><?= e($record['item_name']) ?></td>
                            <td>
                                <?= e($record['claimant_name']) ?>
                                <?php if (!empty($record['proof_image'])): ?>
                                    <a class="small d-block" href="index.php?action=proof&amp;id=<?= e($record['id']) ?>" target="_blank" rel="noopener">View photo</a>
                                <?php endif; ?>
                            </td>
                            <td class="d-none d-md-table-cell"><?= e($record['contact_info']) ?></td>
                            <td><span class="badge <?= $record['claim_status'] === 'Approved' ? 'text-bg-success' : 'text-bg-danger' ?>"><?= e($record['claim_status']) ?></span></td>
                            <td class="d-none d-md-table-cell"><?= $record['date_claimed'] ? e(formatDate($record['date_claimed'])) : '-' ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<!-- 3. Reports that are not claimed yet: edit or delete. Claimed items leave this list. -->
<div class="d-flex justify-content-between align-items-center mb-2">
    <h2 class="h5 mb-0">All item reports <span class="badge text-bg-secondary"><?= e(count($items)) ?></span></h2>
    <a class="btn btn-sm btn-success" href="index.php?action=create">Add report</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr><th>Item</th><th class="d-none d-md-table-cell">Type</th><th class="d-none d-md-table-cell">Location</th><th>Status</th><th class="text-end">Actions</th></tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td>
                            <?php if (!empty($item['item_photo'])): ?>
                                <img class="staff-item-photo rounded border mb-2" src="index.php?action=item-photo&amp;id=<?= e($item['id']) ?>"
                                     alt="Photo of <?= e($item['item_name']) ?>" loading="lazy">
                            <?php endif; ?>
                            <strong><?= e($item['item_name']) ?></strong>
                            <div class="small text-secondary"><?= e($item['category']) ?> &middot; <?= e(formatDate($item['date_reported'])) ?></div>
                            <div class="small text-secondary">Reporter contact: <?= e($item['reporter_contact'] ?: 'Not provided') ?></div>
                        </td>
                        <td class="d-none d-md-table-cell"><?= e($item['report_type']) ?></td>
                        <td class="d-none d-md-table-cell"><?= e($item['location_text']) ?></td>
                        <td><?= e($item['status']) ?></td>
                        <td>
                            <div class="d-flex flex-column flex-sm-row justify-content-end align-items-end gap-2">
                                <a class="btn btn-sm btn-outline-success" href="index.php?action=edit&amp;id=<?= e($item['id']) ?>">Edit</a>
                                <form method="post" action="index.php?action=delete-item"
                                      data-confirm="Delete this report and its claim requests? This cannot be undone.">
                                    <?= csrfField() ?>
                                    <input type="hidden" name="id" value="<?= e($item['id']) ?>">
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$items): ?>
                    <tr><td colspan="5" class="text-center text-secondary">No open item reports.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
