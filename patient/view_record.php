<?php
require_once __DIR__ . '/../includes/page_factory.php';
require_login('patient');
$recordId = (int) ($_GET['record_id'] ?? 0);
$record = db_one("SELECT r.*, CONCAT(p.first_name,' ',p.last_name) patient_name, CONCAT(d.first_name,' ',d.last_name) doctor_name FROM medical_records r JOIN patients p ON p.patient_id=r.patient_id JOIN doctors d ON d.doctor_id=r.doctor_id WHERE r.record_id={$recordId}");
app_layout_start('View Medical Record', 'patient');
echo '<div class="content"><article class="content-panel">';
if ($record) {
    echo '<h2>' . h($record['diagnosis']) . '</h2><p><strong>Patient:</strong> ' . h($record['patient_name']) . ' &nbsp; <strong>Doctor:</strong> ' . h($record['doctor_name']) . ' &nbsp; <strong>Date:</strong> ' . h($record['visit_date']) . '</p>';
    echo '<h3>Subjective</h3><p>' . h($record['subjective_notes']) . '</p>';
    echo '<h3>Objective</h3><p>' . h($record['objective_notes']) . '</p>';
    /* ============================================================
     * EDUCATIONAL VULNERABILITY: Stored XSS - OWASP A03:2021
     * This code contains an intentional security flaw for
     * cybersecurity education purposes.
     * DO NOT USE THIS PATTERN IN PRODUCTION SYSTEMS.
     * ============================================================ */
    echo '<h3>Assessment</h3><p>' . $record['assessment'] . '</p>';
    echo '<h3>Plan</h3><p>' . h($record['plan']) . '</p>';
} else {
    echo '<p>Record not found.</p>';
}
echo '</article></div>';
app_layout_end();
