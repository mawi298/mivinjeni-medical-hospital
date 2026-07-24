<?php
require_once __DIR__ . '/includes/ui.php';
$created = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first = mysqli_real_escape_string($conn, $_POST['first_name'] ?? '');
    $last = mysqli_real_escape_string($conn, $_POST['last_name'] ?? '');
    $username = strtolower(preg_replace('/[^a-z0-9.]/', '', "{$first}.{$last}" . rand(10, 99)));
    $passwordHash = hospital_hash_password($_POST['password'] ?? 'patient123');
    db_query("INSERT INTO users (username, password_hash, role, is_active) VALUES ('{$username}', '{$passwordHash}', 'patient', 1)");
    $userId = mysqli_insert_id($conn);
    $dob = mysqli_real_escape_string($conn, $_POST['dob'] ?? '');
    $gender = mysqli_real_escape_string($conn, $_POST['gender'] ?? '');
    $phone = mysqli_real_escape_string($conn, $_POST['phone'] ?? '');
    $email = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
    $address = mysqli_real_escape_string($conn, $_POST['address'] ?? '');
    db_query("INSERT INTO patients (user_id, first_name, last_name, dob, gender, address, phone, email, registration_date) VALUES ({$userId}, '{$first}', '{$last}', '{$dob}', '{$gender}', '{$address}', '{$phone}', '{$email}', CURDATE())");
    $patientId = mysqli_insert_id($conn);
    db_query("UPDATE users SET related_id={$patientId} WHERE user_id={$userId}");
    $created = $username;
}
public_head('Patient Registration');
public_nav();
?>
<section class="section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="section-title"><span class="eyebrow">Patient Registration</span><h1>Create your patient profile</h1></div>
        <?php if ($created): ?><div class="alert alert-success">Registration complete. Your username is <strong><?php echo h($created); ?></strong>.</div><?php endif; ?>
        <form class="form-panel" method="post">
          <div class="row g-3">
            <div class="col-md-6"><label class="form-label" for="first_name">First name</label><input class="form-control" id="first_name" name="first_name" required></div>
            <div class="col-md-6"><label class="form-label" for="last_name">Last name</label><input class="form-control" id="last_name" name="last_name" required></div>
            <div class="col-md-4"><label class="form-label" for="dob">Date of birth</label><input class="form-control" id="dob" name="dob" type="date" required></div>
            <div class="col-md-4"><label class="form-label" for="gender">Gender</label><select class="form-select" id="gender" name="gender"><option>Female</option><option>Male</option></select></div>
            <div class="col-md-4"><label class="form-label" for="phone">Phone</label><input class="form-control" id="phone" name="phone" required></div>
            <div class="col-md-6"><label class="form-label" for="email">Email</label><input class="form-control" id="email" type="email" name="email"></div>
            <div class="col-md-6"><label class="form-label" for="password">Password</label><input class="form-control" id="password" type="password" name="password" required></div>
            <div class="col-12"><label class="form-label" for="address">Address</label><textarea class="form-control" id="address" name="address" rows="3"></textarea></div>
            <div class="col-12"><button class="btn btn-primary" type="submit"><i class="fa-solid fa-floppy-disk me-2"></i>Register Patient</button></div>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>
<?php public_footer(); ?>
