<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);

$host = getenv('DB_HOST') ?: 'localhost';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') ?: '';
$db = getenv('DB_NAME') ?: 'mivinjeni_hospital';
$port = (int) (getenv('DB_PORT') ?: 3306);

$conn = mysqli_connect($host, $user, $pass, '', $port);
if (!$conn) {
    die("Unable to connect to MySQL: " . mysqli_connect_error() . PHP_EOL);
}

$schema = file_get_contents(__DIR__ . '/mivinjeni_hospital.sql');
if (!mysqli_multi_query($conn, $schema)) {
    die("Schema import failed: " . mysqli_error($conn) . PHP_EOL);
}
while (mysqli_more_results($conn) && mysqli_next_result($conn)) {
    mysqli_store_result($conn);
}
mysqli_select_db($conn, $db);
mysqli_set_charset($conn, 'utf8mb4');

function q(string $sql): void
{
    global $conn;
    if (!mysqli_query($conn, $sql)) {
        die(mysqli_error($conn) . "\n" . $sql . PHP_EOL);
    }
}

function esc(string $value): string
{
    return mysqli_real_escape_string($GLOBALS['conn'], $value);
}

function add_user(string $username, string $password, string $role, ?int $relatedId = null): int
{
    q("INSERT INTO users (username, password_hash, role, related_id, is_active) VALUES ('" . esc($username) . "', '" . md5($password) . "', '{$role}', " . ($relatedId ?: 'NULL') . ", 1)");
    return mysqli_insert_id($GLOBALS['conn']);
}

$departments = [
    ['Emergency', '24-hour triage, stabilization, and referral coordination', 1, 'Ground', '101'],
    ['Maternity', 'Antenatal, delivery, and postnatal care', 2, 'First', '202'],
    ['Laboratory', 'Clinical laboratory and specimen processing', 3, 'Ground', '118'],
    ['Pharmacy', 'Medication dispensing and stock control', 4, 'Ground', '120'],
    ['General Ward', 'Adult inpatient medical care', 5, 'Second', '230'],
    ['Pediatrics', 'Child health and pediatric admissions', 6, 'First', '215'],
    ['Surgery', 'Theatre and surgical follow-up', 7, 'Second', '245'],
    ['Radiology', 'Diagnostic imaging services', 8, 'Ground', '130'],
];
foreach ($departments as $department) {
    q("INSERT INTO departments (name, description, head_doctor_id, floor, extension) VALUES ('{$department[0]}', '{$department[1]}', {$department[2]}, '{$department[3]}', '{$department[4]}')");
}

$doctorSpecs = [
    ['juma', 'Mwinyi', 'Internal Medicine', 'General Ward', 'doctor123'],
    ['amina', 'Said', 'Obstetrics', 'Maternity', 'Amina@2026#'],
    ['baraka', 'Issa', 'Pediatrics', 'Pediatrics', 'Baraka2024'],
    ['zawadi', 'Kassim', 'Emergency Medicine', 'Emergency', 'emergency1'],
    ['rashid', 'Omar', 'Surgery', 'Surgery', 'Surg#7719'],
    ['neema', 'Moshi', 'Cardiology', 'General Ward', 'HeartCare55'],
    ['hamisi', 'Juma', 'Radiology', 'Radiology', 'Rad!2026Tz'],
    ['rehema', 'Ali', 'Orthopedics', 'Surgery', 'Bones2024'],
    ['salum', 'Bakari', 'Pharmacy Medicine', 'Pharmacy', 'medicines'],
    ['khadija', 'Mrope', 'Laboratory Medicine', 'Laboratory', 'LabStrong!982'],
    ['mussa', 'Hassan', 'Diabetes Care', 'General Ward', 'Diabetes2025'],
    ['fatma', 'Mohamed', 'Maternal Health', 'Maternity', 'F@tmaCare2026'],
];
$doctorIds = [];
foreach ($doctorSpecs as $i => $doctor) {
    $username = $i === 0 ? 'dr.juma' : 'dr.' . $doctor[0];
    $userId = add_user($username, $doctor[4], 'doctor');
    q("INSERT INTO doctors (user_id, first_name, last_name, specialization, license_number, department, phone, email, consultation_fee) VALUES ({$userId}, '" . ucfirst($doctor[0]) . "', '{$doctor[1]}', '{$doctor[2]}', 'MD-TZ-" . str_pad((string)($i + 221), 4, '0', STR_PAD_LEFT) . "', '{$doctor[3]}', '+255 71" . rand(1000000, 9999999) . "', '{$username}@mivinjeni-hospital.local', " . rand(15000, 45000) . ")");
    $doctorId = mysqli_insert_id($conn);
    $doctorIds[] = $doctorId;
    q("UPDATE users SET related_id={$doctorId} WHERE user_id={$userId}");
}

$adminId = add_user('admin', 'Mivinjeni@2024!', 'admin');
add_user('admin.records', 'records2024', 'admin');
add_user('admin.ops', 'Ops!7762Tz', 'admin');
$billingUser = add_user('billing.neema', 'billing123', 'billing');
add_user('billing.hamisi', 'B!lling2026#', 'billing');
add_user('lab.tech', 'lab123', 'lab');

$nurseIds = [];
$nurseFirst = ['Amina','Neema','Rehema','Zawadi','Khadija','Fatma','Halima','Mariam','Sauda','Nuru','Tatu','Upendo','Agnes','Joyce','Elizabeth','Pendo','Jokha','Sofia','Hawa','Latifa','Monica','Grace','Rose','Stella','Hadija'];
$nurseLast = ['Said','Mushi','Ali','Kassim','Omar','Mohamed','John','Hassan','Bakari','Mrope','Mwansasu','Shayo','Massawe','Kimaro','Joseph','Mdegela','Mwinuka','Lema','Banzi','Mkumbo','Sanga','Mallya','Mrema','Kileo','Mfinanga'];
$nurseDepartments = ['Maternity','ICU','Emergency','General Ward','Pediatrics'];
foreach ($nurseFirst as $i => $first) {
    $username = $i === 0 ? 'nurse.amina' : 'nurse.' . strtolower($first) . ($i + 1);
    $passwords = ['nurse2024','ward123','care2025','Nurse#' . rand(1000, 9999), bin2hex(random_bytes(6)) . '!'];
    $userId = add_user($username, $passwords[$i % count($passwords)], 'nurse');
    $dept = $nurseDepartments[$i % count($nurseDepartments)];
    q("INSERT INTO nurses (user_id, first_name, last_name, department, shift, license_number) VALUES ({$userId}, '{$first}', '{$nurseLast[$i]}', '{$dept}', '" . (['Morning','Evening','Night'][$i % 3]) . "', 'NRS-TZ-" . str_pad((string)($i + 451), 4, '0', STR_PAD_LEFT) . "')");
    $nurseId = mysqli_insert_id($conn);
    $nurseIds[] = $nurseId;
    q("UPDATE users SET related_id={$nurseId} WHERE user_id={$userId}");
}

$firstNames = ['Juma','Amina','Baraka','Zawadi','Neema','Rashid','Rehema','Hamisi','Khadija','Mussa','Fatma','Salum','Hassan','Asha','Omar','Mariam','Bakari','Saidi','Nuru','Pendo','Yusuph','Halima','Iddi','Tatu','Upendo','Shaban','Hadija','Mwanahamisi','Said','Kassim','Suleiman','Faraja','Mwanajuma','Grace','Joseph','Peter','Elizabeth','Daniel','Agnes','Joyce','Selemani','Rajabu','Sophia','Latifa','Hawa','Issa','Abdallah','Yahya','Nasra','Jokha','Ramadhani','John','Monica','Stella','Rose','Mariam','Amani','Tumaini','Ismail','Zainabu'];
$lastNames = ['Mwinyi','Said','Issa','Kassim','Moshi','Omar','Ali','Juma','Mrope','Hassan','Mohamed','Bakari','Massawe','Shayo','Kimaro','Joseph','Mdegela','Mwinuka','Lema','Banzi','Mkumbo','Sanga','Mallya','Mrema','Kileo','Mfinanga','Ngowi','Msuya','Kombe','Mapunda','Chacha','Nyoni','Mahenge','Mwakasege','Mkude','Mcharo','Ngalawa','Chande','Kisonga','Mlay','Mkapa','Mrema','Moshi','Maganga','Mfinanga','Mbise','Tarimo','Swai','Macha','Lugoe','Mrema','Lema','Sanga','Komba','Mosha','Mtei','Nanyaro','Mwakyusa','Kiwia','Lugano'];
$patientIds = [];
$bloodGroups = ['A+','A-','B+','B-','AB+','O+','O-'];
$insurers = ['NHIF','Jubilee Health','Strategies Insurance','AAR Tanzania','Self Pay'];
for ($i = 0; $i < 60; $i++) {
    $first = $firstNames[$i];
    $last = $lastNames[$i];
    $username = $i === 2 ? 'patient.baraka' : strtolower($first . '.' . $last . ($i + 1));
    $passwordPool = ['patient123','hospital','mivinjeni','care2024','Tanzania55','Med@' . rand(1000, 9999), bin2hex(random_bytes(6)) . '#'];
    $password = $i === 2 ? 'patient123' : $passwordPool[$i % count($passwordPool)];
    $userId = add_user($username, $password, 'patient');
    $dob = date('Y-m-d', strtotime('-' . rand(1, 82) . ' years -' . rand(0, 340) . ' days'));
    $gender = $i % 2 === 0 ? 'Male' : 'Female';
    $phone = '+255 7' . rand(10000000, 99999999);
    $email = strtolower($first . '.' . $last . '@example.co.tz');
    $address = ['Mivinjeni','Kigamboni','Temeke','Ilala','Mbagala','Kariakoo'][$i % 6] . ', Tanzania';
    q("INSERT INTO patients (user_id, first_name, last_name, dob, gender, blood_group, address, phone, email, emergency_contact, emergency_phone, insurance_provider, insurance_number, registration_date) VALUES ({$userId}, '{$first}', '{$last}', '{$dob}', '{$gender}', '{$bloodGroups[$i % count($bloodGroups)]}', '{$address}', '{$phone}', '{$email}', '{$first} Family', '+255 6" . rand(10000000, 99999999) . "', '{$insurers[$i % count($insurers)]}', 'INS" . rand(100000, 999999) . "', DATE_SUB(CURDATE(), INTERVAL " . rand(1, 900) . " DAY))");
    $patientId = mysqli_insert_id($conn);
    $patientIds[] = $patientId;
    q("UPDATE users SET related_id={$patientId} WHERE user_id={$userId}");
}

$diagnoses = ['Uncomplicated malaria','Hypertension','Type 2 diabetes mellitus','Community acquired pneumonia','Antenatal care review','Acute gastroenteritis','Urinary tract infection','Asthma exacerbation','Minor soft tissue injury','Anemia in pregnancy'];
$drugs = ['Artemether/Lumefantrine','Paracetamol','Amoxicillin','Metformin','Amlodipine','ORS sachets','Ceftriaxone','Ferrous sulphate','Salbutamol inhaler','Omeprazole'];
$tests = ['Malaria MRDT','Full Blood Count','Random Blood Sugar','Urinalysis','Liver Function Test','Renal Function Test','Pregnancy Test','Blood Grouping','HIV Rapid Test','Chest X-ray'];

for ($i = 0; $i < 160; $i++) {
    $patientId = $patientIds[array_rand($patientIds)];
    $doctorId = $doctorIds[array_rand($doctorIds)];
    $deptId = rand(1, count($departments));
    $date = date('Y-m-d', strtotime('-' . rand(0, 180) . ' days'));
    $status = ['scheduled','completed','cancelled','no-show'][$i % 4];
    q("INSERT INTO appointments (patient_id, doctor_id, department_id, appointment_date, appointment_time, reason, status, notes) VALUES ({$patientId}, {$doctorId}, {$deptId}, '{$date}', '" . str_pad((string)rand(7, 16), 2, '0', STR_PAD_LEFT) . ":30:00', 'Clinical consultation and follow-up', '{$status}', 'Reception triage completed')");
}

for ($i = 0; $i < 220; $i++) {
    $patientId = $patientIds[array_rand($patientIds)];
    $doctorId = $doctorIds[array_rand($doctorIds)];
    $diagnosis = $diagnoses[$i % count($diagnoses)];
    q("INSERT INTO medical_records (patient_id, doctor_id, visit_date, diagnosis, subjective_notes, objective_notes, assessment, plan, follow_up_date) VALUES ({$patientId}, {$doctorId}, DATE_SUB(CURDATE(), INTERVAL " . rand(1, 180) . " DAY), '{$diagnosis}', 'Patient reports symptoms consistent with {$diagnosis}.', 'Vitals reviewed; examination documented.', 'Stable with treatment response expected.', 'Medication, counselling, and return precautions provided.', DATE_ADD(CURDATE(), INTERVAL " . rand(7, 45) . " DAY))");
}

for ($i = 0; $i < 320; $i++) {
    $patientId = $patientIds[array_rand($patientIds)];
    $nurseId = $nurseIds[array_rand($nurseIds)];
    q("INSERT INTO vitals (patient_id, nurse_id, recorded_at, temperature, blood_pressure_systolic, blood_pressure_diastolic, heart_rate, respiratory_rate, oxygen_saturation, weight_kg, height_cm, notes) VALUES ({$patientId}, {$nurseId}, DATE_SUB(NOW(), INTERVAL " . rand(0, 720) . " HOUR), " . rand(361, 389) / 10 . ", " . rand(95, 165) . ", " . rand(58, 102) . ", " . rand(58, 118) . ", " . rand(14, 28) . ", " . rand(91, 100) . ", " . rand(38, 104) . ", " . rand(145, 190) . ", 'Routine vitals round')");
}

for ($i = 0; $i < 190; $i++) {
    $patientId = $patientIds[array_rand($patientIds)];
    $doctorId = $doctorIds[array_rand($doctorIds)];
    $drug = $drugs[$i % count($drugs)];
    q("INSERT INTO prescriptions (patient_id, doctor_id, drug_name, dosage, frequency, duration, instructions, prescribed_date, status) VALUES ({$patientId}, {$doctorId}, '{$drug}', '" . (['1 tablet','2 tablets','5 ml','500 mg'][$i % 4]) . "', '" . (['OD','BD','TDS','QID'][$i % 4]) . "', '" . rand(3, 14) . " days', 'Take after meals unless advised otherwise.', DATE_SUB(CURDATE(), INTERVAL " . rand(0, 120) . " DAY), '" . (['active','completed','discontinued'][$i % 3]) . "')");
}

for ($i = 0; $i < 115; $i++) {
    $patientId = $patientIds[array_rand($patientIds)];
    $doctorId = $doctorIds[array_rand($doctorIds)];
    $test = $tests[$i % count($tests)];
    q("INSERT INTO lab_orders (patient_id, doctor_id, test_name, test_category, ordered_date, status, urgency) VALUES ({$patientId}, {$doctorId}, '{$test}', 'Routine diagnostics', DATE_SUB(CURDATE(), INTERVAL " . rand(0, 100) . " DAY), '" . (['pending','collected','processing','completed'][$i % 4]) . "', '" . (['Routine','Urgent','STAT'][$i % 3]) . "')");
    $orderId = mysqli_insert_id($conn);
    $value = rand(35, 160) / 10;
    q("INSERT INTO lab_results (order_id, patient_id, result_value, unit, normal_range_low, normal_range_high, is_abnormal, result_date, file_path, technician_notes) VALUES ({$orderId}, {$patientId}, '{$value}', '" . (['g/dL','mmol/L','cells/uL','mg/dL'][$i % 4]) . "', 4.0, 12.0, " . ($value > 12 ? 1 : 0) . ", CURDATE(), NULL, 'Reviewed by laboratory technician')");
}

for ($i = 0; $i < 125; $i++) {
    $patientId = $patientIds[array_rand($patientIds)];
    $total = rand(15000, 450000);
    $paid = rand(0, $total);
    $balance = $total - $paid;
    $status = $balance === 0 ? 'paid' : (['pending','partial','overdue'][$i % 3]);
    q("INSERT INTO invoices (patient_id, total_amount, amount_paid, balance, status, issued_date, due_date, description) VALUES ({$patientId}, {$total}, {$paid}, {$balance}, '{$status}', DATE_SUB(CURDATE(), INTERVAL " . rand(0, 180) . " DAY), DATE_ADD(CURDATE(), INTERVAL 14 DAY), 'Consultation, diagnostics, medication, and ward charges')");
    $invoiceId = mysqli_insert_id($conn);
    if ($paid > 0) {
        q("INSERT INTO payments (invoice_id, patient_id, amount, payment_method, transaction_ref, payment_date, received_by) VALUES ({$invoiceId}, {$patientId}, {$paid}, '" . (['Cash','M-Pesa','Tigo Pesa','Insurance'][$i % 4]) . "', 'TXN" . rand(1000000, 9999999) . "', CURDATE(), {$billingUser})");
    }
}

q("INSERT INTO announcements (title, content, is_active) VALUES ('Ward Update', 'Maternity ward visiting hours are 15:00 - 17:00 today.', 1)");
q("INSERT INTO messages (sender_id, recipient_id, subject, body) VALUES ({$adminId}, 1, 'Welcome', 'Welcome to Mivinjeni Medical Hospital Management System.')");

echo "Seed complete: 60 patients, 12 doctors, 25 nurses, 160 appointments, 220 records, 320 vitals, 190 prescriptions, 115 lab orders/results, and 125 invoices created.\n";
