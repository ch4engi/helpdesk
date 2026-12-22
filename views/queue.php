<?php $counts = array_count_values(array_column($tickets, 'status')); ?>
<div class="heading">
    <h1><?= e($title) ?></h1>
    <a href="?page=new" class="button"><?= icon('plus') ?>New ticket</a>
</div>
<div class="tabs" aria-label="Filter by status" role="group">
    <?php foreach (array_merge(['All tickets'], STATUSES) as $status): ?>
    <button type="button" data-status="<?= e($status) ?>" aria-pressed="<?= $status === 'All tickets' ? 'true' : 'false' ?>">
        <?= e($status) ?><span><?= $status === 'All tickets' ? count($tickets) : ($counts[$status] ?? 0) ?></span>
    </button>
    <?php endforeach ?>
</div>
<section class="panel queue">
    <div class="tools">
        <label class="search"><?= icon('search') ?>
            <input type="search" id="search" aria-label="Search tickets" placeholder="Search tickets<?= $admin ? ' or people' : '' ?>">
        </label>
        <select aria-label="Filter by category" id="category"><option value="">All categories</option><?php options(CATEGORIES, '') ?></select>
        <select aria-label="Filter by priority" id="priority"><option value="">All priorities</option><?php options(PRIORITIES, '') ?></select>
    </div>
    <div class="row tablehead" aria-hidden="true">
        <span>Ticket</span><span><?= $admin ? 'Requested by' : 'Category' ?></span>
        <span>Status</span><span>Priority</span><span>Updated</span>
    </div>
    <?php foreach ($tickets as $t): ?>
    <a class="row item" href="?page=ticket&amp;id=<?= $t['id'] ?>" data-status="<?= e($t['status']) ?>"
       data-category="<?= e($t['category']) ?>" data-priority="<?= e($t['priority']) ?>">
        <div class="summary">
            <span class="symbol <?= e($t['category']) ?>"><?= icon($t['category']) ?></span>
            <div><strong><?= e($t['subject']) ?></strong><small><?= ref($t['id']) ?><?= $admin ? ' · ' . e($t['category']) : '' ?></small></div>
        </div>
        <span class="owner"><?= e($admin ? $t['name'] : $t['category']) ?></span>
        <?= tag($t['status']) ?>
        <span class="priority <?= e($t['priority']) ?>"><i></i><?= e($t['priority']) ?></span>
        <time title="<?= e(stamp($t['updated_at'])) ?>"><?= date('j M Y', strtotime($t['updated_at'])) ?><small><?= date('g:i a', strtotime($t['updated_at'])) ?></small></time>
    </a>
    <?php endforeach ?>
    <?php if (!$tickets): ?>
        <div class="empty"><span class="symbol"><?= icon('ticket') ?></span><h2>No tickets yet</h2>
        <p>Create your first ticket to see it here.</p><a class="button" href="?page=new"><?= icon('plus') ?>New ticket</a></div>
    <?php else: ?>
        <div class="empty" id="no-results" hidden><h2>No matching tickets</h2><button class="secondary" id="reset">Clear filters</button></div>
        <div class="result" aria-live="polite"><span id="shown"><?= count($tickets) ?></span> of <?= count($tickets) ?> tickets</div>
    <?php endif ?>
</section>
