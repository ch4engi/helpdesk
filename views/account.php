<main class="account">
    <div class="art">
        <div class="brand"><?= brand() ?></div>
        <div class="drawing" aria-hidden="true">
            <div class="orbit"></div>
            <div class="slip shadow-slip"></div>
            <div class="slip example-slip">
                <div class="slip-head"><span><?= icon('Network') ?></span>IT-0042 <b><?= icon('check') ?> Resolved</b></div>
                <strong>Office Wi-Fi is down</strong>
                <span class="example-sub">Network &nbsp;·&nbsp; Level 3</span>
                <div class="tear"></div>
                <div class="slip-footer"><div class="barcode"></div><span><?= icon('ticket') ?> Relay</span></div>
            </div>
        </div>
        <div class="local"><?= icon('shield') ?> Local workspace</div>
    </div>
    <div class="access">
        <section>
        <?php if ($page === 'offline'): ?>
            <h1>Can’t reach the helpdesk</h1>
            <p>Start MySQL in XAMPP and try again. If it’s already running, check the database settings and PHP modules in the setup guide.</p>
            <a class="button" href="index.php">Try again</a>
        <?php else: ?>
            <?php if ($page === 'setup'): ?>
                <div class="kicker">First-time setup</div>
                <h1>Create your admin account</h1>
                <p>You’ll use this account to manage tickets. Employees can register once you finish setup.</p>
            <?php elseif ($page === 'register'): ?>
                <h1>Join as an employee</h1>
                <p>Report IT issues and keep track of your requests.</p>
            <?php else: ?>
                <h1>Welcome back</h1>
                <p>Sign in to your IT helpdesk.</p>
            <?php endif ?>
            <?php if ($error): ?><p class="error" role="alert"><?= e($error) ?></p><?php endif ?>
            <form method="post" class="stack" action="?page=<?= e($page) ?>">
                <?= csrf() ?>
                <?php if ($page !== 'login'): ?>
                <label>Full name<input name="name" required maxlength="70" autocomplete="name" value="<?= e(field('name')) ?>" placeholder="Your name"></label>
                <?php endif ?>
                <label>Email<input type="email" name="email" required maxlength="190" autocomplete="email" value="<?= e(field('email')) ?>" placeholder="you@example.com"></label>
                <label>Password<span class="password">
                    <input id="password" type="password" name="password" required minlength="8" autocomplete="<?= $page === 'login' ? 'current-password' : 'new-password' ?>" placeholder="<?= $page === 'login' ? 'Your password' : 'At least 8 characters' ?>">
                    <button id="reveal" type="button" aria-label="Show password"><?= icon('eye') ?><?= icon('hidden') ?></button>
                </span></label>
                <?php if ($page === 'setup'): ?>
                    <label class="check"><input name="examples" type="checkbox" value="yes" <?= !$posted || field('examples') ? 'checked' : '' ?>>Include six sample tickets</label>
                    <button>Create admin account</button>
                <?php elseif ($page === 'register'): ?>
                    <button>Create employee account</button>
                <?php else: ?>
                    <button>Sign in</button>
                <?php endif ?>
            </form>
            <?php if ($page === 'register'): ?><p class="switch">Already registered? <a href="index.php">Sign in</a></p><?php endif ?>
            <?php if ($page === 'login'): ?><p class="switch">New employee? <a href="?page=register">Create an account</a></p><?php endif ?>
        <?php endif ?>
        </section>
    </div>
</main>
