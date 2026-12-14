<section class="hero">
    <div class="hero-copy">
        <p class="eyebrow"><span class="eyebrow-dot"></span> A campus that looks out for each other</p>
        <h1>Lost something?<br><span>Let’s find it.</span></h1>
        <p class="hero-description">A water bottle, a favorite hoodie, your keys. Browse what’s been found around campus—or help someone get their things back.</p>
        <div class="hero-actions">
            <a class="button button-dark" href="index.php?type=Found&amp;status=Open#browse">Browse found items <span aria-hidden="true">↘</span></a>
            <a class="button button-soft" href="index.php?action=create">＋&nbsp; Report an item</a>
        </div>
        <div class="community-proof"><span class="proof-icon">↗</span><span><strong>Good things happen</strong><br>when we look out for each other.</span></div>
    </div>
    <div class="hero-art" aria-label="Illustration of everyday campus items">
        <div class="art-sun"></div>
        <div class="art-note"><span class="note-pin"></span><span class="note-title">FOUND!</span><span class="note-lines">a little kindness<br>goes a long way</span><span class="note-smile">☺</span></div>
        <div class="art-bottle"><span class="bottle-cap"></span><span class="bottle-flower">✳</span></div>
        <div class="art-book"><span class="book-label">FIELD<br>NOTES</span></div>
        <div class="art-keys"><span class="key-ring"></span><span class="key-one"></span><span class="key-two"></span><span class="key-tag">U</span></div>
        <div class="art-sparkle sparkle-one">✳</div><div class="art-sparkle sparkle-two">✳</div>
        <div class="art-caption">THE LITTLE THINGS<br>MAKE A BIG DIFFERENCE</div>
    </div>
</section>

<section class="stats-strip" aria-label="Campus community stats">
    <div class="stat"><span class="stat-number"><?= e($stats['total']) ?></span><span class="stat-label">items reported</span></div>
    <div class="stat-divider"></div>
    <div class="stat"><span class="stat-number"><?= e($stats['open']) ?></span><span class="stat-label">still looking for home</span></div>
    <div class="stat-divider"></div>
    <div class="stat"><span class="stat-number"><?= e($stats['found']) ?></span><span class="stat-label">found &amp; waiting</span></div>
    <div class="stat-note"><span aria-hidden="true">✳</span> Every report brings us closer.</div>
</section>

<section class="browse-section" id="browse">
    <div class="section-heading">
        <div><p class="eyebrow">THE COMMUNITY BOARD</p><h2>Out there, somewhere.</h2><p class="section-intro">The latest lost and found reports from around campus.</p></div>
        <a class="text-link" href="index.php?action=create">Have something to report? <span>↗</span></a>
    </div>
    <form class="filter-bar" method="get" action="index.php#browse">
        <label class="search-field"><span aria-hidden="true">⌕</span><input type="search" name="q" value="<?= e($filters['q']) ?>" placeholder="Search items, places..." aria-label="Search items or places"></label>
        <label class="select-wrap"><span class="sr-only">Report type</span>
            <select name="type"><option value="">All reports</option><?php foreach (['Lost', 'Found'] as $option): ?><option value="<?= e($option) ?>" <?= $filters['type'] === $option ? 'selected' : '' ?>><?= e($option) ?> items</option><?php endforeach; ?></select>
        </label>
        <label class="select-wrap category-select"><span class="sr-only">Category</span>
            <select name="category"><option value="">All categories</option><?php foreach ($categories as $option): ?><option value="<?= e($option) ?>" <?= $filters['category'] === $option ? 'selected' : '' ?>><?= e($option) ?></option><?php endforeach; ?></select>
        </label>
        <label class="select-wrap"><span class="sr-only">Status</span>
            <select name="status"><option value="">Any status</option><?php foreach (['Open' => 'Still open', 'Claimed' => 'Reunited'] as $option => $label): ?><option value="<?= e($option) ?>" <?= $filters['status'] === $option ? 'selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?></select>
        </label>
        <button class="button button-dark filter-button" type="submit">Search <span aria-hidden="true">→</span></button>
        <?php if (implode('', $filters) !== ''): ?><a class="clear-filters" href="index.php#browse">Clear</a><?php endif; ?>
    </form>

    <?php if ($items): ?>
        <div class="item-grid">
        <?php foreach ($items as $item):
            $icons = ['Electronics' => '⌁', 'Bags & wallets' => '▱', 'Clothing' => '◉', 'Books & stationery' => '▤', 'Keys & ID cards' => '⌘', 'Other' => '✳'];
            $date = new DateTime($item['date_reported']);
            $relative = $date->format('M j');
        ?>
            <article class="item-card card">
                <div class="item-card-top">
                    <div class="item-icon item-icon-<?= e(strtolower(str_replace([' ', '&'], ['', ''], $item['category']))) ?>"><?= e($icons[$item['category']] ?? '✳') ?></div>
                    <span class="item-type type-<?= strtolower(e($item['report_type'])) ?>"><?= e($item['report_type']) ?></span>
                </div>
                <div class="item-card-content">
                    <div class="item-meta"><?= e($item['category']) ?> <span>·</span> <?= e($relative) ?></div>
                    <h3><a href="index.php?action=view&amp;id=<?= e($item['id']) ?>"><?= e($item['item_name']) ?></a></h3>
                    <p class="item-description"><?= e($item['description'] ?: 'No extra details shared yet.') ?></p>
                </div>
                <div class="item-card-bottom">
                    <span class="item-location"><span aria-hidden="true">⌖</span> <?= e($item['location_text']) ?></span>
                    <?php if ($item['status'] === 'Open'): ?>
                        <a class="claim-link" href="index.php?action=claim&amp;id=<?= e($item['id']) ?>" aria-label="Claim <?= e($item['item_name']) ?>">Claim <span aria-hidden="true">↗</span></a>
                    <?php else: ?>
                        <span class="claimed-badge">Reunited ✓</span>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
        </div>
        <?php if ($pages > 1):
            $activeFilters = array_filter($filters, fn (string $value): bool => $value !== '');
            $pageUrl = fn (int $number): string => 'index.php?' . http_build_query($activeFilters + ['page' => $number]) . '#browse';
        ?>
            <nav class="pager" aria-label="Report pages">
                <?php if ($page > 1): ?><a class="button button-outline" href="<?= e($pageUrl($page - 1)) ?>">← Previous</a><?php else: ?><span></span><?php endif; ?>
                <span class="pager-status">Page <?= e($page) ?> of <?= e($pages) ?> · <?= e($total) ?> reports</span>
                <?php if ($page < $pages): ?><a class="button button-outline" href="<?= e($pageUrl($page + 1)) ?>">Next →</a><?php else: ?><span></span><?php endif; ?>
            </nav>
        <?php endif; ?>
    <?php else: ?>
        <div class="empty-state"><span class="empty-icon">✳</span><h3>No reports just yet.</h3><p>Be the first to help out, or try a different search.</p><a class="button button-dark" href="index.php?action=create">Report an item</a></div>
    <?php endif; ?>
</section>

<section class="kindness-banner"><div class="kindness-mark">✳</div><div><p class="eyebrow">A SMALL ACT, A BIG DEAL</p><h2>Found it? Make someone’s day.</h2><p>One quick report could be the reason someone gets their favorite thing back.</p></div><a class="button button-light" href="index.php?action=create">Post a found item <span aria-hidden="true">→</span></a></section>
