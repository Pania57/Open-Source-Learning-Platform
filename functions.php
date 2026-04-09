<?php

require_once __DIR__ . '/config.php';

/**
 * Check if a user is logged in.
 */
function is_logged_in(): bool
{
    return isset($_SESSION['user']);
}

/**
 * Get the current logged in user or null.
 */
function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

/**
 * Require user to be logged in, otherwise redirect to login.
 */
function require_login(): void
{
    if (!is_logged_in()) {
        header('Location: ' . BASE_URL . '/index.php?page=login');
        exit;
    }
}

/**
 * Require specific role, otherwise redirect to dashboard or login.
 *
 * @param string $role 'admin' | 'instructor' | 'student'
 */
function require_role(string $role): void
{
    require_login();

    $user = current_user();
    if (!$user || ($user['role'] ?? null) !== $role) {
        header('Location: ' . BASE_URL . '/index.php?page=dashboard');
        exit;
    }
}

/**
 * Escape HTML output.
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}


