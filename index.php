<?php
// Every request starts here. Choose a page, process a form if posted, then render HTML.
date_default_timezone_set('Asia/Kuala_Lumpur');
ini_set('display_errors', '0');
ini_set('session.use_strict_mode', '1');
session_name('relay_helpdesk');
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);
header("Content-Security-Policy: default-src 'self'; object-src 'none'; base-uri 'none'; form-action 'self'; frame-ancestors 'none'");
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');

require __DIR__ . '/app/database.php';
require __DIR__ . '/app/helpers.php';
require __DIR__ . '/app/accounts.php';
require __DIR__ . '/app/tickets.php';
require __DIR__ . '/app/icons.php';

$_SESSION['token'] ??= bin2hex(random_bytes(32));
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
$error = '';
$user = null;
$admin = false;
$posted = $_SERVER['REQUEST_METHOD'] === 'POST';
$requested = is_string($_GET['page'] ?? null) ? $_GET['page'] : 'queue';
$id = (int)filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

try {
    $db = connect();
    $first = !query('SELECT 1 FROM users LIMIT 1')->fetchColumn();
    if (isset($_SESSION['user'])) {
        $user = query('SELECT id, name, email, role FROM users WHERE id = ?', [$_SESSION['user']])->fetch() ?: null;
    }
    $admin = $user && $user['role'] === 'admin';
    if ($user) {
        $page = in_array($requested, ['new', 'ticket'], true) ? $requested : 'queue';
    } else {
        $page = $first ? 'setup' : ($requested === 'register' ? 'register' : 'login');
    }
    if ($posted) {
        if (!hash_equals($_SESSION['token'], field('csrf'))) {
            throw new DomainException('This form has expired. Refresh the page and try again.');
        }
        if ($requested === 'logout') {
            $_SESSION = [];
            session_destroy();
            go('index.php');
        }
        if (!$user) {
            handleAccount($page);
        } elseif ($page === 'new') {
            createTicket($user['id']);
        } elseif ($page === 'ticket') {
            updateTicket($user, $id);
        }
    }
} catch (DomainException $problem) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    $error = $problem->getMessage();
} catch (Throwable $problem) {
    error_log('Relay: ' . $problem->getMessage());
    http_response_code(503);
    $page = 'offline';
    $user = null;
}
if ($page === 'queue') {
    $tickets = visibleTickets($user)->fetchAll();
} elseif ($page === 'ticket') {
    $ticket = visibleTickets($user, $id)->fetch();
    if (!$ticket) {
        http_response_code(404);
        $page = 'missing';
    } else {
        $updates = query('SELECT r.*, u.name, u.role FROM updates r JOIN users u ON r.author_id = u.id
                          WHERE ticket_id = ? ORDER BY r.id', [$id])->fetchAll();
    }
}
$titles = ['login' => 'Sign in', 'register' => 'Employee registration', 'setup' => 'Set up Relay',
           'queue' => $admin ? 'Support queue' : 'My tickets', 'ticket' => ref($id), 'new' => 'New ticket',
           'offline' => 'Connection issue', 'missing' => 'Ticket unavailable'];
$title = $titles[$page];
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> · Relay IT Helpdesk</title>
    <link rel="stylesheet" href="assets/style.css">
    <script defer src="assets/app.js"></script>
</head>
<body>
<?php if ($user): ?>
<header class="top">
    <nav class="wrap">
        <a class="brand" href="index.php"><?= brand() ?></a>
        <div class="identity">
            <button type="button" id="theme-toggle" class="secondary" aria-pressed="false">
    Dark mode
</button>
            <span class="avatar"><?= e(initials($user['name'])) ?></span>
            <div><strong><?= e($user['name']) ?></strong><small><?= $admin ? 'IT administrator' : 'Employee' ?></small></div>
            <form method="post" action="?page=logout">
                <?= csrf() ?><button class="signout" aria-label="Sign out" title="Sign out"><?= icon('exit') ?><span>Sign out</span></button>
            </form>
        </div>
    </nav>
</header>
<main class="wrap main">
    <?php require __DIR__ . '/views/' . $page . '.php'; ?>
</main>
<?php else: ?>
    <?php require __DIR__ . '/views/account.php'; ?>
<?php endif ?>
</body>
</html>
