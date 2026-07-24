<?php
require_once __DIR__ . '/../config/database.php';

function hospital_hash_password(string $password): string
{
    /* ============================================================
     * EDUCATIONAL VULNERABILITY: Weak Password Hashing - OWASP A02:2021
     * This code contains an intentional security flaw for
     * cybersecurity education purposes.
     * DO NOT USE THIS PATTERN IN PRODUCTION SYSTEMS.
     * ============================================================ */
    return md5($password);
}

function current_user(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }
    $userId = (int) $_SESSION['user_id'];
    return db_one("SELECT * FROM users WHERE user_id={$userId} AND is_active=1");
}

function role_home(string $role): string
{
    $map = [
        'patient' => 'patient/dashboard.php',
        'doctor' => 'doctor/dashboard.php',
        'nurse' => 'nurse/dashboard.php',
        'admin' => 'admin/dashboard.php',
        'billing' => 'billing/dashboard.php',
        'lab' => 'lab/dashboard.php',
    ];
    return app_path($map[$role] ?? 'login.php');
}

function app_path(string $path = ''): string
{
    $base = '/mivinjeni-hospital';
    return $base . '/' . ltrim($path, '/');
}

function audit_log(?int $userId, string $action, string $details = ''): void
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    $action = mysqli_real_escape_string($GLOBALS['conn'], $action);
    $details = mysqli_real_escape_string($GLOBALS['conn'], $details);
    db_query("INSERT INTO audit_logs (user_id, action, ip_address, details) VALUES (" . ($userId ?: 'NULL') . ", '{$action}', '{$ip}', '{$details}')");
}
