<?php
require_once __DIR__ . '/../includes/page_factory.php';
app_layout_start('Patient List', 'doctor');
$rows = [];
foreach (db_all("SELECT patient_id, first_name, last_name, dob, gender, blood_group, phone, insurance_provider FROM patients ORDER BY last_name LIMIT 60") as $row) {
    $rows[] = [(int) $row['patient_id'], h($row['first_name'] . ' ' . $row['last_name']), h($row['dob']), h($row['gender']), h($row['blood_group']), h($row['phone']), h($row['insurance_provider'])];
}
echo '<div class="content"><div class="content-panel"><div class="panel-title"><h2>Assigned and Registered Patients</h2><a class="btn btn-sm btn-outline-primary" href="' . asset('doctor/search_patients.php') . '">Search</a></div>';
render_table(['ID','Name','DOB','Gender','Blood','Phone','Insurance'], $rows);
echo '</div></div>';
app_layout_end();
