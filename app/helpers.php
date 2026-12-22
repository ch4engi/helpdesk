<?php
function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function field(string $key): string {
    return is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : '';
}

function go(string $path, string $message = ''): void {
    if ($message !== '') {
        $_SESSION['flash'] = $message;
    }
    header('Location: ' . $path, true, 303);
    exit;
}

function csrf(): string {
    return '<input type="hidden" name="csrf" value="' . e($_SESSION['token']) . '">';
}

function initials(string $name): string {
    $parts = preg_split('/\s+/u', trim($name));
    $letters = mb_substr($parts[0], 0, 1);
    if (count($parts) > 1) {
        $letters .= mb_substr(end($parts), 0, 1);
    }
    return mb_strtoupper($letters);
}

function ref($id): string {
    return sprintf('IT-%04d', $id);
}

function stamp(string $value): string {
    return date('j M Y, g:i a', strtotime($value));
}

function tag(string $status): string {
    $class = strtolower(str_replace(' ', '-', $status));
    return '<span class="tag ' . e($class) . '">' . e($status) . '</span>';
}

function options(array $values, string $current): void {
    foreach ($values as $value) {
        echo '<option ' . ($current === $value ? 'selected' : '') . '>' . e($value) . '</option>';
    }
}
