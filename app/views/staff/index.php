<?php $pageTitle = 'Staff desk'; ?>
<section class="staff-dashboard">
    <div class="section-heading">
        <div><p class="eyebrow">CAMPUS TEAM · STAFF DESK</p><h1>Claim requests.</h1><p class="section-intro">Review owner details privately. Approving a claim marks the item as reunited.</p></div>
    </div>
    <div class="staff-section-heading"><h2>Claim requests <span><?= e(count($claims)) ?></span></h2></div>
    <?php if ($claims): ?>
        <div class="staff-claims">
        <?php foreach ($claims as $claim): ?>
            <article class="staff-claim-card">
                <div class="staff-claim-heading"><div><span class="item-meta"><?= e($claim['report_type']) ?> · <?= e($claim['location_text']) ?></span><h2><?= e($claim['item_name']) ?></h2></div><span class="pending-badge">Pending review</span></div>
                <div class="claimant-details"><p><span>CLAIMANT</span><?= e($claim['claimant_name']) ?></p><p><span>CONTACT</span><?= e($claim['contact_info']) ?></p><p><span>ITEM DETAILS</span><?= e($claim['verification_notes'] ?: 'No extra details provided.') ?></p><p><span>SUBMITTED</span><?= e((new DateTime($claim['created_at']))->format('M j, Y · g:i a')) ?></p></div>
                <div class="staff-actions">
                    <?php foreach (['Approved' => 'Approve & reunite', 'Rejected' => 'Decline claim'] as $decision => $label): ?>
                        <form method="post" action="index.php?action=staff-review" data-confirm="<?= $decision === 'Approved' ? 'Approve this claim and mark the item as reunited?' : 'Decline this claim?' ?>">
                            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="claim_id" value="<?= e($claim['id']) ?>"><input type="hidden" name="decision" value="<?= e($decision) ?>">
                            <button class="button btn <?= $decision === 'Approved' ? 'button-dark' : 'button-outline' ?>" type="submit"><?= e($label) ?></button>
                        </form>
                    <?php endforeach; ?>
                </div>
            </article>
        <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-state"><span class="empty-icon">♡</span><h3>All caught up.</h3><p>There are no claim requests waiting for review.</p><a class="button button-dark btn" href="index.php">Back to the board</a></div>
    <?php endif; ?>

    <?php if ($history): ?>
        <div class="staff-section-heading item-management-heading"><h2>Recent decisions</h2></div>
        <div class="table-responsive staff-table-wrap">
            <table class="table align-middle staff-table history-table">
                <thead><tr><th>Item</th><th>Claimant</th><th>Decision</th><th>Date</th></tr></thead>
                <tbody>
                <?php foreach ($history as $record): ?>
                    <tr>
                        <td><strong><?= e($record['item_name']) ?></strong></td>
                        <td><?= e($record['claimant_name']) ?><span class="history-contact"><?= e($record['contact_info']) ?></span></td>
                        <td><span class="status-badge status-<?= strtolower(e($record['claim_status'])) ?>"><?= e($record['claim_status']) ?></span></td>
                        <td><?= $record['claim_status'] === 'Approved' ? 'Claimed' : 'Submitted' ?> <?= e((new DateTime($record['date_claimed'] ?? $record['created_at']))->format('M j, Y')) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <div class="staff-section-heading item-management-heading"><h2>Item reports <span><?= e(count($items)) ?></span></h2><a class="text-link" href="index.php?action=create">＋ Add a report</a></div>
    <?php if ($items): ?>
        <div class="table-responsive staff-table-wrap">
            <table class="table align-middle staff-table">
                <thead><tr><th>Item</th><th>Type</th><th>Location</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><strong><?= e($item['item_name']) ?></strong><span><?= e($item['category']) ?> · <?= e((new DateTime($item['date_reported']))->format('M j, Y')) ?></span></td>
                        <td><?= e($item['report_type']) ?></td>
                        <td><?= e($item['location_text']) ?></td>
                        <td><span class="status-badge status-<?= strtolower(e($item['status'])) ?>"><?= e($item['status']) ?></span></td>
                        <td class="text-end">
                            <div class="staff-actions table-actions">
                                <a class="button button-outline btn" href="index.php?action=edit&amp;id=<?= e($item['id']) ?>">Edit</a>
                                <form method="post" action="index.php?action=delete-item" data-confirm="Delete this report and its related claim requests? This cannot be undone.">
                                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="id" value="<?= e($item['id']) ?>">
                                    <button class="button button-danger btn" type="submit">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="empty-state"><span class="empty-icon">✳</span><h3>No item reports yet.</h3><p>New community reports will appear here for staff management.</p></div>
    <?php endif; ?>
</section>
