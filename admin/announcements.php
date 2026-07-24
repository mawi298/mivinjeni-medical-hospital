<?php
require_once __DIR__ . '/../includes/page_factory.php';
require_login('admin', false);
$saved = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title'] ?? '');
    $content = mysqli_real_escape_string($conn, $_POST['content'] ?? '');
    db_query("UPDATE announcements SET is_active=0");
    db_query("INSERT INTO announcements (title, content, is_active) VALUES ('{$title}', '{$content}', 1)");
    $saved = true;
}
app_layout_start('Announcements', 'admin', false);
echo '<div class="content"><div class="content-panel">';
if ($saved) {
    echo '<div class="alert alert-success">Announcement posted.</div>';
}
echo '<form method="post" class="row g-3"><div class="col-md-4"><label class="form-label" for="title">Title</label><input class="form-control" id="title" name="title" required></div><div class="col-md-8"><label class="form-label" for="content">Content</label><input class="form-control" id="content" name="content" required></div><div class="col-12"><button class="btn btn-primary">Publish</button></div></form>';
echo '</div><div class="content-panel"><div class="panel-title"><h2>Active Announcements</h2></div>';
foreach (db_all("SELECT title, content, created_at FROM announcements ORDER BY created_at DESC LIMIT 10") as $row) {
    /* ============================================================
     * EDUCATIONAL VULNERABILITY: Stored XSS - OWASP A03:2021
     * This code contains an intentional security flaw for
     * cybersecurity education purposes.
     * DO NOT USE THIS PATTERN IN PRODUCTION SYSTEMS.
     * ============================================================ */
    echo '<article class="border-bottom py-3"><h3 class="h5">' . h($row['title']) . '</h3><p>' . $row['content'] . '</p><small>' . h($row['created_at']) . '</small></article>';
}
echo '</div></div>';
app_layout_end();
