<?php
require_once __DIR__ . '/includes/ui.php';
require_login(null);
$file = $_GET['file'] ?? 'README.md';
/* ============================================================
 * EDUCATIONAL VULNERABILITY: Path Traversal - OWASP A01:2021
 * This code contains an intentional security flaw for
 * cybersecurity education purposes.
 * DO NOT USE THIS PATTERN IN PRODUCTION SYSTEMS.
 * ============================================================ */
$content = @file_get_contents($file);
public_head('Report Viewer');
public_nav();
echo '<section class="section"><div class="container"><div class="content-panel"><h1>Report Viewer</h1><p class="text-secondary">Viewing: ' . h($file) . '</p><pre>' . h($content ?: 'Unable to read report.') . '</pre></div></div></section>';
public_footer();
