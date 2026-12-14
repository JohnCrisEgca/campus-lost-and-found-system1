<?php $pageTitle = $item['item_name']; ?>
<section class="form-page item-detail-page">
    <a class="back-link" href="index.php#browse">← Back to the board</a>
    <article class="detail-card">
        <div class="detail-top">
            <span class="item-icon"><?= $item['report_type'] === 'Found' ? '✳' : '⌁' ?></span>
            <span class="item-type type-<?= strtolower(e($item['report_type'])) ?>"><?= e($item['report_type']) ?> item</span>
            <?php if ($item['status'] === 'Claimed'): ?><span class="claimed-badge">Reunited ✓</span><?php endif; ?>
        </div>
        <p class="eyebrow"><?= e($item['category']) ?> · REPORTED <?= e((new DateTime($item['date_reported']))->format('M j, Y')) ?></p>
        <h1><?= e($item['item_name']) ?></h1>
        <p class="detail-location"><span aria-hidden="true">⌖</span> <?= e($item['location_text']) ?></p>
        <div class="detail-description"><h2>More details</h2><p><?= nl2br(e($item['description'] ?: 'No additional details were shared.')) ?></p></div>
        <?php if ($item['status'] === 'Open'): ?>
            <a class="button button-dark btn" href="index.php?action=claim&amp;id=<?= e($item['id']) ?>">This might be mine <span aria-hidden="true">→</span></a>
        <?php endif; ?>
    </article>
</section>
