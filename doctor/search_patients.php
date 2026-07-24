<?php
require_once __DIR__ . '/../includes/page_factory.php';
require_login('doctor');
$q = $_GET['q'] ?? '';

/* ============================================================
 * EDUCATIONAL VULNERABILITY: SQL Injection - OWASP A03:2021
 * This code contains an intentional security flaw for
 * cybersecurity education purposes.
 * DO NOT USE THIS PATTERN IN PRODUCTION SYSTEMS.
 * ============================================================ */
$sql = "SELECT patient_id, first_name, last_name, dob, gender, phone, insurance_provider FROM patients WHERE CONCAT(first_name,' ',last_name) LIKE '%" . $q . "%'";
$patients = db_all($sql);

app_layout_start('Patient Search', 'doctor');
echo '<div class="content"><div class="content-panel">';
echo '<form class="row g-2 mb-3" method="get"><div class="col-md-10"><label class="form-label" for="q">Search patients</label><input class="form-control" id="q" name="q" value="' . h($q) . '"></div><div class="col-md-2 d-flex align-items-end"><button class="btn btn-primary w-100">Search</button></div></form>';
/* ============================================================
 * EDUCATIONAL VULNERABILITY: Reflected XSS - OWASP A03:2021
 * This code contains an intentional security flaw for
 * cybersecurity education purposes.
 * DO NOT USE THIS PATTERN IN PRODUCTION SYSTEMS.
 * ============================================================ */
echo '<p class="fw-bold">Results for: ' . $q . '</p>';
$rows = [];
foreach ($patients as $row) {
    $rows[] = [(int) $row['patient_id'], h($row['first_name'] . ' ' . $row['last_name']), h($row['dob']), h($row['gender']), h($row['phone']), h($row['insurance_provider'])];
}
render_table(['ID','Name','DOB','Gender','Phone','Insurance'], $rows);
echo '</div></div>';
app_layout_end();
