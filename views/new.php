<div class="narrow">
    <div class="crumb"><a href="index.php"><?= e($titles['queue']) ?></a> / New ticket</div>
    <h1>New ticket</h1>
    <p>Describe the issue and how it affects your work.</p>
    <?php if ($error): ?><p class="error" role="alert"><?= e($error) ?></p><?php endif ?>
    <form action="?page=new" method="post" class="panel padded stack">
        <?= csrf() ?>
        <label>Subject
            <input name="subject" placeholder="e.g. Office Wi-Fi is down" required maxlength="120" value="<?= e(field('subject')) ?>">
        </label>
        <label>Category
            <select name="category" required><option value="">Choose a category</option><?php options(CATEGORIES, field('category')) ?></select>
        </label>
        <label>Description
            <textarea name="description" required rows="6" maxlength="4000" placeholder="What happened? What have you already tried?"><?= e(field('description')) ?></textarea>
        </label>
        <small>Leave out passwords and other sensitive information.</small>
        <div class="actions"><a href="index.php">Cancel</a><button>Submit ticket</button></div>
    </form>
</div>
