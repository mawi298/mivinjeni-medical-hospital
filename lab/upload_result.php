<?php
require_once __DIR__ . '/../includes/page_factory.php';
require_login('lab');
$uploaded = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['result_file'])) {
    $targetDir = __DIR__ . '/../assets/uploads/lab/';
    $original = basename($_FILES['result_file']['name']);
    $target = $targetDir . $original;
    /* ============================================================
     * EDUCATIONAL VULNERABILITY: Unrestricted File Upload - OWASP A05:2021
     * This code contains an intentional security flaw for
     * cybersecurity education purposes.
     * DO NOT USE THIS PATTERN IN PRODUCTION SYSTEMS.
     * ============================================================ */
    move_uploaded_file($_FILES['result_file']['tmp_name'], $target);
    $orderId = (int) ($_POST['order_id'] ?? 0);
    $patientId = (int) ($_POST['patient_id'] ?? 0);
    $filePath = asset('assets/uploads/lab/' . $original);
    db_query("INSERT INTO lab_results (order_id, patient_id, result_value, unit, normal_range_low, normal_range_high, is_abnormal, result_date, file_path, technician_notes) VALUES ({$orderId}, {$patientId}, 'uploaded', 'file', 0, 0, 0, CURDATE(), '" . mysqli_real_escape_string($conn, $filePath) . "', 'File uploaded through lab portal')");
    $uploaded = $filePath;
}
app_layout_start('Upload Lab Result', 'lab');
echo '<div class="content"><div class="content-panel">';
if ($uploaded) {
    echo '<div class="alert alert-success">Uploaded to <a href="' . h(asset('assets/uploads/lab/' . $original)) . '">' . h(asset('assets/uploads/lab/' . $original)) . '</a></div>';
}
echo '<form method="post" enctype="multipart/form-data" class="row g-3"><div class="col-md-3"><label class="form-label" for="order_id">Order ID</label><input class="form-control" id="order_id" name="order_id" type="number" required></div><div class="col-md-3"><label class="form-label" for="patient_id">Patient ID</label><input class="form-control" id="patient_id" name="patient_id" type="number" required></div><div class="col-md-6"><label class="form-label" for="result_file">Result file</label><input class="form-control" id="result_file" name="result_file" type="file" required></div><div class="col-12"><button class="btn btn-primary">Upload Result</button></div></form>';
echo '</div></div>';
app_layout_end();
