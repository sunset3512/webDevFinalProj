<?php

ini_set('session.use_strict_mode', '1');

session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
]);

function currentUserId(): ?int
{
    return $_SESSION['user_id'] ?? null;
}

function formToken(): string
{
    return $_SESSION['form_token'] ??= bin2hex(random_bytes(32));
}

function validFormToken(): bool
{
    $submitted = $_POST['form_token'] ?? null;

    return is_string($submitted)
        && isset($_SESSION['form_token'])
        && hash_equals($_SESSION['form_token'], $submitted);
}

function signIn(int $userId): void
{
    session_regenerate_id(true);
    $_SESSION = ['user_id' => $userId];
}
