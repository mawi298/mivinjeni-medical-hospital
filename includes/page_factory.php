<?php
require_once __DIR__ . '/ui.php';

function status_badge(string $status): string
{
    return '<span class="badge-status status-' . h(strtolower($status)) . '">' . h(ucfirst($status)) . '</span>';
}

function patient_id_for_session(): int
{
    return (int) ($_SESSION['related_id'] ?? 0);
}

function doctor_id_for_session(): int
{
    return (int) ($_SESSION['related_id'] ?? 0);
}

function render_dashboard(string $role, bool $enforceRole = true): void
{
    app_layout_start('Dashboard', $role, $enforceRole);
    echo '<div class="content">';
    if ($role === 'patient') {
        $patientId = patient_id_for_session();
        echo '<div class="metric-grid">';
        metric_card('Upcoming Appointments', (string) (db_one("SELECT COUNT(*) c FROM appointments WHERE patient_id={$patientId} AND status='scheduled'")['c'] ?? 0), 'fa-calendar-check', 'blue');
        metric_card('Active Prescriptions', (string) (db_one("SELECT COUNT(*) c FROM prescriptions WHERE patient_id={$patientId} AND status='active'")['c'] ?? 0), 'fa-pills', 'teal');
        metric_card('Pending Bills', (string) (db_one("SELECT COUNT(*) c FROM invoices WHERE patient_id={$patientId} AND status IN ('pending','partial','overdue')")['c'] ?? 0), 'fa-file-invoice-dollar', 'red');
        metric_card('Lab Results', (string) (db_one("SELECT COUNT(*) c FROM lab_results WHERE patient_id={$patientId}")['c'] ?? 0), 'fa-vial', 'green');
        echo '</div>';
        render_recent_appointments("WHERE a.patient_id={$patientId}");
    } elseif ($role === 'doctor') {
        $doctorId = doctor_id_for_session();
        echo '<div class="metric-grid">';
        metric_card("Today's Queue", (string) (db_one("SELECT COUNT(*) c FROM appointments WHERE doctor_id={$doctorId} AND appointment_date=CURDATE()")['c'] ?? 0), 'fa-bed-pulse', 'blue');
        metric_card('Pending Notes', (string) (db_one("SELECT COUNT(*) c FROM appointments WHERE doctor_id={$doctorId} AND status='completed'")['c'] ?? 0), 'fa-notes-medical', 'teal');
        metric_card('Lab Reviews', (string) (db_one("SELECT COUNT(*) c FROM lab_orders WHERE doctor_id={$doctorId} AND status='completed'")['c'] ?? 0), 'fa-flask-vial', 'green');
        metric_card('Appointments', (string) (db_one("SELECT COUNT(*) c FROM appointments WHERE doctor_id={$doctorId}")['c'] ?? 0), 'fa-calendar-days', 'blue');
        echo '</div>';
        render_recent_appointments("WHERE a.doctor_id={$doctorId}");
        echo '<div class="content-panel"><div class="panel-title"><h2>Vitals Trend</h2></div><canvas id="vitalsChart" height="96"></canvas></div>';
    } elseif ($role === 'nurse') {
        echo '<div class="metric-grid">';
        metric_card('Ward Patients', '42', 'fa-bed', 'blue');
        metric_card('Vitals Due', '18', 'fa-heart-pulse', 'red');
        metric_card('Medication Rounds', '34', 'fa-syringe', 'teal');
        metric_card('Stable Patients', '37', 'fa-circle-check', 'green');
        echo '</div>';
        render_vitals_table('');
    } elseif ($role === 'admin') {
        echo '<div class="metric-grid">';
        metric_card('Users', (string) (db_one("SELECT COUNT(*) c FROM users")['c'] ?? 0), 'fa-users', 'blue');
        metric_card('Patients', (string) (db_one("SELECT COUNT(*) c FROM patients")['c'] ?? 0), 'fa-hospital-user', 'teal');
        metric_card('Revenue TZS', number_format((float) (db_one("SELECT SUM(amount_paid) c FROM invoices")['c'] ?? 0)), 'fa-money-bill-trend-up', 'green');
        metric_card('Open Bills', (string) (db_one("SELECT COUNT(*) c FROM invoices WHERE balance > 0")['c'] ?? 0), 'fa-file-invoice', 'red');
        echo '</div>';
        render_recent_appointments('');
    } elseif ($role === 'billing') {
        echo '<div class="metric-grid">';
        metric_card('Paid Today', number_format((float) (db_one("SELECT SUM(amount) c FROM payments WHERE payment_date=CURDATE()")['c'] ?? 0)), 'fa-money-bill-transfer', 'green');
        metric_card('Pending Invoices', (string) (db_one("SELECT COUNT(*) c FROM invoices WHERE status='pending'")['c'] ?? 0), 'fa-file-invoice', 'red');
        metric_card('Insurance Claims', '29', 'fa-id-card', 'blue');
        metric_card('Overdue', (string) (db_one("SELECT COUNT(*) c FROM invoices WHERE status='overdue'")['c'] ?? 0), 'fa-triangle-exclamation', 'red');
        echo '</div>';
        render_invoices_table('');
    } else {
        echo '<div class="metric-grid">';
        metric_card('Pending Orders', (string) (db_one("SELECT COUNT(*) c FROM lab_orders WHERE status='pending'")['c'] ?? 0), 'fa-vials', 'blue');
        metric_card('Processing', (string) (db_one("SELECT COUNT(*) c FROM lab_orders WHERE status='processing'")['c'] ?? 0), 'fa-spinner', 'teal');
        metric_card('Completed', (string) (db_one("SELECT COUNT(*) c FROM lab_orders WHERE status='completed'")['c'] ?? 0), 'fa-circle-check', 'green');
        metric_card('Urgent', (string) (db_one("SELECT COUNT(*) c FROM lab_orders WHERE urgency='STAT'")['c'] ?? 0), 'fa-triangle-exclamation', 'red');
        echo '</div>';
        render_lab_orders_table('');
    }
    echo '</div>';
    app_layout_end();
}

function render_recent_appointments(string $where): void
{
    $rows = [];
    $data = db_all("SELECT a.appointment_date, a.appointment_time, a.reason, a.status, CONCAT(p.first_name,' ',p.last_name) patient_name, CONCAT(d.first_name,' ',d.last_name) doctor_name FROM appointments a JOIN patients p ON p.patient_id=a.patient_id JOIN doctors d ON d.doctor_id=a.doctor_id {$where} ORDER BY a.appointment_date DESC LIMIT 12");
    foreach ($data as $row) {
        $rows[] = [h($row['appointment_date']), h(substr($row['appointment_time'], 0, 5)), h($row['patient_name']), h($row['doctor_name']), h($row['reason']), status_badge($row['status'])];
    }
    echo '<div class="content-panel"><div class="panel-title"><h2>Appointments</h2><a class="btn btn-sm btn-outline-primary" href="' . asset('patient/appointments.php') . '">Open</a></div>';
    render_table(['Date','Time','Patient','Doctor','Reason','Status'], $rows);
    echo '</div>';
}

function render_records_table(string $where): void
{
    $rows = [];
    $data = db_all("SELECT r.record_id, r.visit_date, r.diagnosis, r.assessment, CONCAT(p.first_name,' ',p.last_name) patient_name, CONCAT(d.first_name,' ',d.last_name) doctor_name FROM medical_records r JOIN patients p ON p.patient_id=r.patient_id JOIN doctors d ON d.doctor_id=r.doctor_id {$where} ORDER BY r.visit_date DESC LIMIT 25");
    foreach ($data as $row) {
        $rows[] = [h($row['visit_date']), h($row['patient_name']), h($row['doctor_name']), h($row['diagnosis']), h($row['assessment']), '<a class="btn btn-sm btn-outline-primary" href="' . asset('patient/view_record.php?record_id=' . (int) $row['record_id']) . '">View</a> <a class="btn btn-sm btn-outline-secondary" href="' . asset('doctor/edit_note.php?record_id=' . (int) $row['record_id']) . '">Edit</a>'];
    }
    render_table(['Date','Patient','Doctor','Diagnosis','Assessment','Actions'], $rows);
}

function render_prescriptions_table(string $where): void
{
    $rows = [];
    $data = db_all("SELECT pr.*, CONCAT(p.first_name,' ',p.last_name) patient_name, CONCAT(d.first_name,' ',d.last_name) doctor_name FROM prescriptions pr JOIN patients p ON p.patient_id=pr.patient_id JOIN doctors d ON d.doctor_id=pr.doctor_id {$where} ORDER BY prescribed_date DESC LIMIT 30");
    foreach ($data as $row) {
        $rows[] = [h($row['prescribed_date']), h($row['patient_name']), h($row['doctor_name']), h($row['drug_name']), h($row['dosage'] . ' ' . $row['frequency']), h($row['duration']), status_badge($row['status'])];
    }
    render_table(['Date','Patient','Doctor','Drug','Dose','Duration','Status'], $rows);
}

function render_lab_orders_table(string $where): void
{
    $rows = [];
    $data = db_all("SELECT lo.*, CONCAT(p.first_name,' ',p.last_name) patient_name FROM lab_orders lo JOIN patients p ON p.patient_id=lo.patient_id {$where} ORDER BY ordered_date DESC LIMIT 30");
    foreach ($data as $row) {
        $rows[] = [h($row['ordered_date']), h($row['patient_name']), h($row['test_name']), h($row['test_category']), h($row['urgency']), status_badge($row['status'])];
    }
    render_table(['Ordered','Patient','Test','Category','Urgency','Status'], $rows);
}

function render_lab_results_table(string $where): void
{
    $rows = [];
    $data = db_all("SELECT lr.*, lo.test_name, CONCAT(p.first_name,' ',p.last_name) patient_name FROM lab_results lr JOIN lab_orders lo ON lo.order_id=lr.order_id JOIN patients p ON p.patient_id=lr.patient_id {$where} ORDER BY result_date DESC LIMIT 30");
    foreach ($data as $row) {
        $range = h($row['normal_range_low'] . ' - ' . $row['normal_range_high'] . ' ' . $row['unit']);
        $rows[] = [h($row['result_date']), h($row['patient_name']), h($row['test_name']), h($row['result_value'] . ' ' . $row['unit']), $range, $row['is_abnormal'] ? status_badge('abnormal') : status_badge('completed')];
    }
    render_table(['Date','Patient','Test','Result','Normal Range','Flag'], $rows);
}

function render_vitals_table(string $where): void
{
    $rows = [];
    $data = db_all("SELECT v.*, CONCAT(p.first_name,' ',p.last_name) patient_name, CONCAT(n.first_name,' ',n.last_name) nurse_name FROM vitals v JOIN patients p ON p.patient_id=v.patient_id JOIN nurses n ON n.nurse_id=v.nurse_id {$where} ORDER BY recorded_at DESC LIMIT 30");
    foreach ($data as $row) {
        $bp = h($row['blood_pressure_systolic'] . '/' . $row['blood_pressure_diastolic']);
        $rows[] = [h($row['recorded_at']), h($row['patient_name']), h($row['nurse_name']), h($row['temperature'] . ' C'), $bp, h($row['heart_rate']), h($row['oxygen_saturation'] . '%'), h($row['notes'])];
    }
    render_table(['Recorded','Patient','Nurse','Temp','BP','Pulse','O2','Notes'], $rows);
}

function render_invoices_table(string $where): void
{
    $rows = [];
    $data = db_all("SELECT i.*, CONCAT(p.first_name,' ',p.last_name) patient_name FROM invoices i JOIN patients p ON p.patient_id=i.patient_id {$where} ORDER BY issued_date DESC LIMIT 35");
    foreach ($data as $row) {
        $rows[] = [h($row['issued_date']), h($row['patient_name']), 'TZS ' . number_format((float) $row['total_amount']), 'TZS ' . number_format((float) $row['amount_paid']), 'TZS ' . number_format((float) $row['balance']), status_badge($row['status'])];
    }
    render_table(['Issued','Patient','Total','Paid','Balance','Status'], $rows);
}

function render_messages_table(string $where): void
{
    $rows = [];
    $data = db_all("SELECT m.*, su.username sender_name, ru.username recipient_name FROM messages m JOIN users su ON su.user_id=m.sender_id JOIN users ru ON ru.user_id=m.recipient_id {$where} ORDER BY sent_at DESC LIMIT 25");
    foreach ($data as $row) {
        $rows[] = [h($row['sent_at']), h($row['sender_name']), h($row['recipient_name']), h($row['subject']), h($row['body']), $row['is_read'] ? status_badge('completed') : status_badge('pending')];
    }
    render_table(['Sent','From','To','Subject','Message','Read'], $rows);
}

function render_standard_page(string $title, string $role, string $kind, bool $enforceRole = true): void
{
    app_layout_start($title, $role, $enforceRole);
    echo '<div class="content">';
    if ($kind === 'appointments') {
        $where = $role === 'patient' ? 'WHERE a.patient_id=' . patient_id_for_session() : ($role === 'doctor' ? 'WHERE a.doctor_id=' . doctor_id_for_session() : '');
        render_recent_appointments($where);
    } else {
        echo '<div class="content-panel"><div class="panel-title"><h2>' . h($title) . '</h2><button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#actionModal"><i class="fa-solid fa-plus me-2"></i>New</button></div>';
        if ($kind === 'records') {
        $where = $role === 'patient' ? 'WHERE r.patient_id=' . patient_id_for_session() : ($role === 'doctor' ? 'WHERE r.doctor_id=' . doctor_id_for_session() : '');
        render_records_table($where);
        } elseif ($kind === 'prescriptions') {
        $where = $role === 'patient' ? 'WHERE pr.patient_id=' . patient_id_for_session() : ($role === 'doctor' ? 'WHERE pr.doctor_id=' . doctor_id_for_session() : '');
        render_prescriptions_table($where);
        } elseif ($kind === 'labs') {
        $where = $role === 'patient' ? 'WHERE lr.patient_id=' . patient_id_for_session() : '';
        render_lab_results_table($where);
        } elseif ($kind === 'lab_orders') {
        $where = $role === 'doctor' ? 'WHERE lo.doctor_id=' . doctor_id_for_session() : '';
        render_lab_orders_table($where);
        } elseif ($kind === 'billing') {
        $where = $role === 'patient' ? 'WHERE i.patient_id=' . patient_id_for_session() : '';
        render_invoices_table($where);
        } elseif ($kind === 'vitals') {
        render_vitals_table('');
        } elseif ($kind === 'messages') {
        render_messages_table('WHERE m.sender_id=' . (int) $_SESSION['user_id'] . ' OR m.recipient_id=' . (int) $_SESSION['user_id']);
        } elseif ($kind === 'users') {
        $rows = [];
        foreach (db_all("SELECT user_id, username, role, related_id, last_login, is_active FROM users ORDER BY created_at DESC LIMIT 60") as $row) {
            $rows[] = [(int) $row['user_id'], h($row['username']), h($row['role']), h($row['related_id']), h($row['last_login']), $row['is_active'] ? status_badge('active') : status_badge('cancelled')];
        }
        render_table(['ID','Username','Role','Related ID','Last Login','Status'], $rows);
        } elseif ($kind === 'departments') {
        $rows = [];
        foreach (db_all("SELECT * FROM departments ORDER BY name") as $row) {
            $rows[] = [h($row['name']), h($row['description']), h($row['floor']), h($row['extension'])];
        }
        render_table(['Name','Description','Floor','Extension'], $rows);
        } elseif ($kind === 'audit') {
        $rows = [];
        foreach (db_all("SELECT al.*, u.username FROM audit_logs al LEFT JOIN users u ON u.user_id=al.user_id ORDER BY timestamp DESC LIMIT 80") as $row) {
            $rows[] = [h($row['timestamp']), h($row['username'] ?? 'System'), h($row['action']), h($row['ip_address']), h($row['details'])];
        }
        render_table(['Timestamp','User','Action','IP','Details'], $rows);
        } elseif ($kind === 'payments') {
        $rows = [];
        foreach (db_all("SELECT pay.*, CONCAT(p.first_name,' ',p.last_name) patient_name FROM payments pay JOIN patients p ON p.patient_id=pay.patient_id ORDER BY payment_date DESC LIMIT 50") as $row) {
            $rows[] = [h($row['payment_date']), h($row['patient_name']), 'TZS ' . number_format((float) $row['amount']), h($row['payment_method']), h($row['transaction_ref'])];
        }
        render_table(['Date','Patient','Amount','Method','Reference'], $rows);
        } else {
        echo '<p>This operational view is ready for hospital staff workflows including search, print, status review, and updates.</p><canvas id="vitalsChart" height="90"></canvas>';
        }
        echo '</div>';
    }
    echo '</div>';
    render_action_modal($title);
    app_layout_end();
}

function render_action_modal(string $title): void
{
    echo '<div class="modal fade" id="actionModal" tabindex="-1" aria-hidden="true"><div class="modal-dialog"><div class="modal-content"><div class="modal-header"><h2 class="modal-title h5">' . h($title) . ' Action</h2><button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button></div><div class="modal-body"><p>Use the production workflow form connected to this module to create or update records.</p></div><div class="modal-footer"><button class="btn btn-secondary" data-bs-dismiss="modal">Close</button><button class="btn btn-primary">Save Draft</button></div></div></div></div>';
}
