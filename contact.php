<?php
require_once __DIR__ . '/includes/ui.php';
$saved = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name'] ?? '');
    $phone = mysqli_real_escape_string($conn, $_POST['phone'] ?? '');
    $email = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
    $message = mysqli_real_escape_string($conn, $_POST['message'] ?? '');
    db_query("INSERT INTO contact_messages (name, phone, email, message) VALUES ('{$name}', '{$phone}', '{$email}', '{$message}')");
    $saved = true;
}
public_head('Contact');
public_nav();
?>
<section class="section">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-5">
        <span class="eyebrow">Hospital Contact</span>
        <h1>Reach Mivinjeni Medical Hospital</h1>
        <p>Mivinjeni Road, Mivinjeni, Tanzania</p>
        <p><strong>Emergency:</strong> +255 712 345 678<br><strong>Reception:</strong> +255 713 000 420<br><strong>Email:</strong> info@mivinjeni-hospital.local</p>
        <p><strong>Visiting hours:</strong><br>General Ward 16:00 - 18:30<br>Maternity 15:00 - 17:00</p>
      </div>
      <div class="col-lg-7">
        <?php if ($saved): ?><div class="alert alert-success">Your message was recorded by reception.</div><?php endif; ?>
        <?php include __DIR__ . '/includes/contact_form.php'; ?>
      </div>
    </div>
  </div>
</section>
<?php public_footer(); ?>
