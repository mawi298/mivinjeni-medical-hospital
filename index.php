<?php
require_once __DIR__ . '/includes/ui.php';
public_head('Home');
public_nav();
?>
<section class="hero">
  <div class="container">
    <div class="hero-inner">
      <span class="eyebrow text-white">Mivinjeni, Tanzania</span>
      <h1>Mivinjeni Medical Hospital</h1>
      <p>Care with Compassion at a 120-bed district hospital offering outpatient, inpatient, maternity, laboratory, pharmacy, and emergency services for the community.</p>
      <div class="hero-actions">
        <a class="btn btn-primary btn-lg" href="register.php"><i class="fa-solid fa-user-plus me-2"></i>Register as Patient</a>
        <a class="btn btn-light btn-lg" href="contact.php"><i class="fa-solid fa-phone me-2"></i>Contact Hospital</a>
      </div>
    </div>
  </div>
</section>
<section class="stats-band">
  <div class="container">
    <div class="stats-inner">
      <div class="stat"><strong>120</strong><span>Beds</span></div>
      <div class="stat"><strong>50+</strong><span>Clinical Staff</span></div>
      <div class="stat"><strong>24/7</strong><span>Emergency</span></div>
      <div class="stat"><strong>15+</strong><span>Specialties</span></div>
    </div>
  </div>
</section>
<section class="section image-band">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <img class="about-image" src="https://images.unsplash.com/photo-1550831107-1553da8c8464?auto=format&fit=crop&w=1200&q=80" alt="Doctor consulting with patient">
      </div>
      <div class="col-lg-6">
        <span class="eyebrow">Our Mission</span>
        <h2>Reliable district-level care close to home.</h2>
        <p>Mivinjeni Medical Hospital was established in 2005 to provide respectful, practical, and timely health services. Our clinicians combine modern diagnostics with community-centered care.</p>
        <div class="row g-3 mt-2">
          <div class="col-sm-6"><strong class="text-teal">Outpatient clinics</strong><p>Daily consultations and follow-up care.</p></div>
          <div class="col-sm-6"><strong class="text-teal">Integrated records</strong><p>Coordinated care from triage to billing.</p></div>
        </div>
      </div>
    </div>
  </div>
</section>
<section class="section" id="services">
  <div class="container">
    <div class="section-title"><span class="eyebrow">Services</span><h2>Complete hospital services for everyday and urgent care.</h2></div>
    <div class="service-grid">
      <?php
      $services = [
          ['Emergency Care', 'fa-truck-medical', 'Twenty-four hour stabilization and referral support.'],
          ['Maternity', 'fa-person-breastfeeding', 'Antenatal care, safe delivery, and postnatal review.'],
          ['Laboratory', 'fa-vial-virus', 'Malaria, hematology, chemistry, and microbiology testing.'],
          ['Pharmacy', 'fa-prescription-bottle-medical', 'Dispensing, counseling, and stock-controlled medicines.'],
          ['Surgery', 'fa-user-doctor', 'Scheduled and emergency surgical care.'],
          ['Pediatrics', 'fa-child-reaching', 'Child health, immunization, and acute pediatric care.'],
      ];
      foreach ($services as $service) {
          echo '<article class="service-card"><i class="fa-solid ' . h($service[1]) . '"></i><h3>' . h($service[0]) . '</h3><p>' . h($service[2]) . '</p></article>';
      }
      ?>
    </div>
  </div>
</section>
<section class="section image-band" id="departments">
  <div class="container">
    <div class="section-title"><span class="eyebrow">Departments</span><h2>Departments designed around real patient pathways.</h2></div>
    <div class="department-grid">
      <?php foreach (['Emergency', 'Maternity', 'Laboratory', 'Pharmacy', 'General Ward', 'Pediatrics'] as $department): ?>
        <article class="department-card"><h3><?php echo h($department); ?></h3><p>Coordinated staff, ward resources, and department-specific clinical records.</p></article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<section class="section">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-4"><img class="feature-image" src="https://images.unsplash.com/photo-1516841273335-e39b37888115?auto=format&fit=crop&w=900&q=80" alt="Ambulance emergency response"></div>
      <div class="col-md-4"><img class="feature-image" src="https://images.unsplash.com/photo-1555252333-9f8e92e65df9?auto=format&fit=crop&w=900&q=80" alt="Mother and baby maternity care"></div>
      <div class="col-md-4"><img class="feature-image" src="https://images.unsplash.com/photo-1581093458791-9d15482442f6?auto=format&fit=crop&w=900&q=80" alt="Medical laboratory technician"></div>
    </div>
  </div>
</section>
<section class="section" id="doctors">
  <div class="container">
    <div class="section-title"><span class="eyebrow">Meet Our Doctors</span><h2>Experienced clinicians across priority specialties.</h2></div>
    <div class="doctor-grid">
      <?php
      $doctors = [
          ['Dr. Juma Mwinyi', 'Internal Medicine', 'https://images.unsplash.com/photo-1622253692010-333f2da6031d?auto=format&fit=crop&w=500&q=80'],
          ['Dr. Amina Said', 'Obstetrics', 'https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=500&q=80'],
          ['Dr. Baraka Issa', 'Pediatrics', 'https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?auto=format&fit=crop&w=500&q=80'],
      ];
      foreach ($doctors as $doctor) {
          echo '<article class="doctor-card"><img src="' . h($doctor[2]) . '" alt="' . h($doctor[0]) . '"><h3>' . h($doctor[0]) . '</h3><p>' . h($doctor[1]) . '</p></article>';
      }
      ?>
    </div>
  </div>
</section>
<section class="section contact-strip">
  <div class="container">
    <div class="row align-items-center g-4">
      <div class="col-lg-5"><span class="eyebrow text-white">Contact</span><h2>Send a message to the hospital desk.</h2><p>Messages are recorded for reception follow-up during office hours.</p></div>
      <div class="col-lg-7"><?php include __DIR__ . '/includes/contact_form.php'; ?></div>
    </div>
  </div>
</section>
<?php public_footer(); ?>
