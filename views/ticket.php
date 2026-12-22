<div class="crumb"><a href="index.php"><?= e($titles['queue']) ?></a> / <?= ref($id) ?></div>
<?php if ($flash): ?><p class="flash" role="status"><?= icon('check') ?><?= e($flash) ?></p><?php endif ?>
<h1 class="subject"><?= e($ticket['subject']) ?></h1>
<div class="detail">
    <aside class="panel padded info">
        <h2>Ticket details</h2>
        <dl>
            <dt>Status</dt><dd><?= tag($ticket['status']) ?></dd>
            <dt>Priority</dt><dd class="priority <?= e($ticket['priority']) ?>"><i></i><?= e($ticket['priority']) ?></dd>
            <dt>Category</dt><dd><?= e($ticket['category']) ?></dd>
            <dt>Requested by</dt><dd><?= e($ticket['name']) ?><small><?= e($ticket['email']) ?></small></dd>
            <dt>Created</dt><dd><?= e(stamp($ticket['created_at'])) ?></dd>
        </dl>
    </aside>
    <section class="panel thread">
        <div class="padded">
            <h2>Conversation</h2>
            <?php
            $firstPost = ['name' => $ticket['name'], 'created_at' => $ticket['created_at'],
                          'changes' => '', 'message' => $ticket['description'], 'role' => ''];
            foreach (array_merge([$firstPost], $updates) as $post): ?>
            <article>
                <span class="avatar"><?= e(initials($post['name'])) ?></span>
                <div class="entry">
                    <strong><?= e($post['name']) ?><?= $post['role'] === 'admin' ? ' · IT' : '' ?></strong>
                    <small><?= e(stamp($post['created_at'])) ?></small>
                    <?php if ($post['changes']): ?><div class="change"><?= e($post['changes']) ?></div><?php endif ?>
                    <?php if ($post['message'] !== ''): ?><p><?= e($post['message']) ?></p><?php endif ?>
                </div>
            </article>
            <?php endforeach ?>
        </div>
        <form method="post" class="stack padded" action="?page=ticket&amp;id=<?= $id ?>#reply" id="reply">
            <?php if ($error): ?><div class="error" role="alert"><?= e($error) ?></div><?php endif ?>
            <?= csrf() ?>
            <?php if ($admin): ?>
            <div class="pair">
                <label>Status<select name="status"><?php options(STATUSES, field('status') ?: $ticket['status']) ?></select></label>
                <label>Priority<select name="priority"><?php options(PRIORITIES, field('priority') ?: $ticket['priority']) ?></select></label>
            </div>
            <?php endif ?>
            <label>Reply
                <textarea name="message" rows="4" maxlength="4000" <?= !$admin ? 'required' : '' ?> placeholder="Write a reply…"><?= e(field('message')) ?></textarea>
            </label>
            <?php if ($admin): ?><small>Include the fix in your reply when resolving a ticket.</small>
            <?php elseif ($ticket['status'] === 'Resolved'): ?><small>Replying will reopen this ticket.</small><?php endif ?>
            <div class="actions"><button><?= $admin ? 'Save update' : 'Send reply' ?></button></div>
        </form>
    </section>
</div>
