<?php
function signIn(int $id): void {
    session_regenerate_id(true);
    $_SESSION = ['user' => $id, 'token' => bin2hex(random_bytes(32))];
    go('index.php');
}

function handleAccount(string $page): void {
    global $db;
    $email = strtolower(field('email'));
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    if ($page === 'login') {
        $account = query('SELECT id, password_hash FROM users WHERE email = ?', [$email])->fetch();
        if (!$account || !$account['password_hash'] || !password_verify($password, $account['password_hash'])) {
            throw new DomainException('Check your email and password, then try again.');
        }
        signIn($account['id']);
    }

    $name = field('name');
    if ($name === '' || mb_strlen($name) > 70 || !mb_check_encoding($name, 'UTF-8')) {
        throw new DomainException('Enter a name of up to 70 characters.');
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
        throw new DomainException('Enter a valid email address.');
    }
    if (mb_strlen(trim($password)) < 8 || strlen($password) > 72 || str_contains($password, "\0")) {
        throw new DomainException('Use at least 8 characters and no more than 72 bytes for the password.');
    }

    // Only the first account can be an administrator. The role never comes from the form.
    $first = $page === 'setup';
    $db->beginTransaction();
    try {
        query('INSERT INTO users (id, name, email, password_hash, role) VALUES (?, ?, ?, ?, ?)', [
            $first ? 1 : null, $name, $email, password_hash($password, PASSWORD_DEFAULT),
            $first ? 'admin' : 'employee'
        ]);
        $id = $first ? 1 : (int)$db->lastInsertId();
        if ($first && field('examples') === 'yes') {
            require __DIR__ . '/examples.php';
        }
        $db->commit();
    } catch (PDOException $error) {
        $db->rollBack();
        if ($error->errorInfo[1] === 1062) {
            throw new DomainException('This account already exists. Sign in or use another email.');
        }
        throw $error;
    }
    signIn($id);
}
