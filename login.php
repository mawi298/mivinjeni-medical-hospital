<?php
require_once __DIR__ . '/includes/ui.php';
public_head('Login');
?>
<main class="auth-page">
  <section class="auth-card">
    <div class="mb-4"><?php echo logo_markup(); ?></div>
    <h1 class="h3">Hospital System Login</h1>
    <p class="text-secondary">Use your hospital username and password.</p>
    <?php if (!empty($_GET['error'])): ?><div class="alert alert-danger">Invalid login attempt.</div><?php endif; ?>
    <form method="post" action="<?php echo asset('auth/login.php'); ?>">
      <div class="mb-3">
        <label class="form-label" for="username">Username</label>
        <input class="form-control" id="username" name="username" autocomplete="username" required>
      </div>
      <div class="mb-3">
        <label class="form-label" for="password">Password</label>
        <input class="form-control" id="password" type="password" name="password" autocomplete="current-password" required>
      </div>
      <button class="btn btn-primary w-100" type="submit"><i class="fa-solid fa-right-to-bracket me-2"></i>Login</button>
    </form>
    <div class="mt-3 small text-secondary">Patient self-service users can register from the public site.</div>
  </section>
</main>
<?php scripts(); echo '</body></html>'; ?>
