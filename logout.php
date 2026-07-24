<?php
require_once __DIR__ . '/includes/session.php';
audit_log($_SESSION['user_id'] ?? null, 'logout', 'User ended session.');
session_destroy();
header('Location: ' . app_path('login.php'));
exit;
