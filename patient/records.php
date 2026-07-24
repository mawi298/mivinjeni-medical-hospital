<?php
require_once __DIR__ . '/../includes/page_factory.php';
require_login('patient');

/* ============================================================
 * EDUCATIONAL VULNERABILITY: IDOR - OWASP A01:2021
 * This code contains an intentional security flaw for
 * cybersecurity education purposes.
 * DO NOT USE THIS PATTERN IN PRODUCTION SYSTEMS.
 * ============================================================ */
$patientId = isset($_GET['patient_id']) ? (int) $_GET['patient_id'] : patient_id_for_session();
app_layout_start('Medical Records', 'patient');
echo '<div class="content"><div class="content-panel"><div class="panel-title"><h2>Medical Records for Patient #' . h($patientId) . '</h2><a class="btn btn-sm btn-outline-primary" href="' . asset('patient/records.php?patient_id=' . ($patientId + 1)) . '">Next Patient</a></div>';
render_records_table("WHERE r.patient_id={$patientId}");
echo '</div></div>';
app_layout_end();
