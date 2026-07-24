<?php
require_once __DIR__ . '/../includes/page_factory.php';
require_login('doctor');
$recordId = (int) ($_GET['record_id'] ?? $_POST['record_id'] ?? 0);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subjective = mysqli_real_escape_string($conn, $_POST['subjective_notes'] ?? '');
    $objective = mysqli_real_escape_string($conn, $_POST['objective_notes'] ?? '');
    $assessment = mysqli_real_escape_string($conn, $_POST['assessment'] ?? '');
    $plan = mysqli_real_escape_string($conn, $_POST['plan'] ?? '');
    /* ============================================================
     * EDUCATIONAL VULNERABILITY: IDOR - OWASP A01:2021
     * This code contains an intentional security flaw for
     * cybersecurity education purposes.
     * DO NOT USE THIS PATTERN IN PRODUCTION SYSTEMS.
     * ============================================================ */
    db_query("UPDATE medical_records SET subjective_notes='{$subjective}', objective_notes='{$objective}', assessment='{$assessment}', plan='{$plan}' WHERE record_id={$recordId}");
}
$record = db_one("SELECT * FROM medical_records WHERE record_id={$recordId}");
app_layout_start('Edit SOAP Note', 'doctor');
echo '<div class="content"><div class="content-panel">';
if ($record) {
    echo '<form method="post"><input type="hidden" name="record_id" value="' . (int) $record['record_id'] . '">';
    foreach (['subjective_notes' => 'Subjective', 'objective_notes' => 'Objective', 'assessment' => 'Assessment', 'plan' => 'Plan'] as $name => $label) {
        echo '<div class="mb-3"><label class="form-label" for="' . h($name) . '">' . h($label) . '</label><textarea class="form-control" id="' . h($name) . '" name="' . h($name) . '" rows="4">' . h($record[$name]) . '</textarea></div>';
    }
    echo '<button class="btn btn-primary" type="submit"><i class="fa-solid fa-floppy-disk me-2"></i>Save SOAP Note</button></form>';
} else {
    echo '<p>No record selected. Choose one from SOAP Notes.</p>';
}
echo '</div></div>';
app_layout_end();
