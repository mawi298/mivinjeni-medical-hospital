<?php
require_once __DIR__ . '/../includes/session.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . app_path('login.php'));
    exit;
}

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

/* ============================================================
 * EDUCATIONAL VULNERABILITY: SQL Injection - OWASP A03:2021
 * This code contains an intentional security flaw for
 * cybersecurity education purposes.
 * DO NOT USE THIS PATTERN IN PRODUCTION SYSTEMS.
 * ============================================================ */
$sql = "SELECT * FROM users WHERE username='" . $username . "' AND password_hash='" . md5($password) . "'";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die('<pre>Login query failed: ' . mysqli_error($conn) . "\nQuery: " . $sql . '</pre>');
}

if (mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);
    login_user($user);
    db_query("UPDATE users SET last_login=NOW() WHERE user_id=" . (int) $user['user_id']);
    audit_log((int) $user['user_id'], 'login', 'User logged in from vulnerable login form.');
    header('Location: ' . role_home($user['role']));
    exit;
}

header('Location: ' . app_path('login.php?error=1'));
exit;
