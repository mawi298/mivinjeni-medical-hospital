<form class="form-panel" method="post" action="<?php echo asset('contact.php'); ?>">
  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label" for="name">Full name</label>
      <input class="form-control" id="name" name="name" required>
    </div>
    <div class="col-md-6">
      <label class="form-label" for="phone">Phone</label>
      <input class="form-control" id="phone" name="phone" required>
    </div>
    <div class="col-12">
      <label class="form-label" for="email">Email</label>
      <input class="form-control" id="email" type="email" name="email">
    </div>
    <div class="col-12">
      <label class="form-label" for="message">Message</label>
      <textarea class="form-control" id="message" name="message" rows="4" required></textarea>
    </div>
    <div class="col-12">
      <button class="btn btn-primary" type="submit"><i class="fa-solid fa-paper-plane me-2"></i>Send Message</button>
    </div>
  </div>
</form>
