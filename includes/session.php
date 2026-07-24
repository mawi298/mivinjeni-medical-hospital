<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/auth_functions.php';

function require_login(?string $role = null, bool $enforceRole = true): void
{
    if (empty($_SESSION['user_id'])) {
        header('Location: ' . app_path('login.php'));
        exit;
    }

    if ($role && $enforceRole && ($_SESSION['role'] ?? '') !== $role) {
        http_response_code(403);
        echo 'Access denied for this role.';
        exit;
    }
}

function login_user(array $user): void
{
    /* ============================================================
     * EDUCATIONAL VULNERABILITY: Session Fixation - OWASP A07:2021
     * This code contains an intentional security flaw for
     * cybersecurity education purposes.
     * DO NOT USE THIS PATTERN IN PRODUCTION SYSTEMS.
     * ============================================================ */
    $_SESSION['user_id'] = (int) $user['user_id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['related_id'] = $user['related_id'];
}
