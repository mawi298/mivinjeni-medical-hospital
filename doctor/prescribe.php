<?php
require_once __DIR__ . '/../includes/page_factory.php';
require_login('doctor');
$saved = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patientId = (int) ($_POST['patient_id'] ?? 0);
    $doctorId = doctor_id_for_session();
    $drug = mysqli_real_escape_string($conn, $_POST['drug_name'] ?? '');
    $dosage = mysqli_real_escape_string($conn, $_POST['dosage'] ?? '');
    $frequency = mysqli_real_escape_string($conn, $_POST['frequency'] ?? '');
    $duration = mysqli_real_escape_string($conn, $_POST['duration'] ?? '');
    $instructions = mysqli_real_escape_string($conn, $_POST['instructions'] ?? '');
    /* ============================================================
     * EDUCATIONAL VULNERABILITY: CSRF - OWASP A01:2021
     * This code contains an intentional security flaw for
     * cybersecurity education purposes.
     * DO NOT USE THIS PATTERN IN PRODUCTION SYSTEMS.
     * ============================================================ */
    db_query("INSERT INTO prescriptions (patient_id, doctor_id, drug_name, dosage, frequency, duration, instructions, prescribed_date, status) VALUES ({$patientId}, {$doctorId}, '{$drug}', '{$dosage}', '{$frequency}', '{$duration}', '{$instructions}', CURDATE(), 'active')");
    $saved = true;
}
app_layout_start('E-Prescriptions', 'doctor');
echo '<div class="content"><div class="content-panel">';
if ($saved) {
    echo '<div class="alert alert-success">Prescription saved.</div>';
}
echo '<form method="post" class="row g-3"><div class="col-md-4"><label class="form-label" for="patient_id">Patient ID</label><input class="form-control" id="patient_id" name="patient_id" type="number" required></div><div class="col-md-8"><label class="form-label" for="drug_name">Drug name</label><input class="form-control" id="drug_name" name="drug_name" required></div><div class="col-md-4"><label class="form-label" for="dosage">Dosage</label><input class="form-control" id="dosage" name="dosage" value="1 tablet"></div><div class="col-md-4"><label class="form-label" for="frequency">Frequency</label><input class="form-control" id="frequency" name="frequency" value="BD"></div><div class="col-md-4"><label class="form-label" for="duration">Duration</label><input class="form-control" id="duration" name="duration" value="7 days"></div><div class="col-12"><label class="form-label" for="instructions">Instructions</label><textarea class="form-control" id="instructions" name="instructions" rows="3">Take after meals.</textarea></div><div class="col-12"><button class="btn btn-primary" type="submit">Prescribe</button></div></form>';
echo '</div><div class="content-panel"><div class="panel-title"><h2>Recent Prescriptions</h2></div>';
render_prescriptions_table('WHERE pr.doctor_id=' . doctor_id_for_session());
echo '</div></div>';
app_layout_end();
