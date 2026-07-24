<?php
require_once __DIR__ . '/session.php';

function h($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function asset(string $path): string
{
    $base = '/mivinjeni-hospital';
    return $base . '/' . ltrim($path, '/');
}

function logo_markup(bool $light = false): string
{
    $textClass = $light ? 'text-white' : 'text-dark';
    return '<a class="brand-mark ' . $textClass . '" href="' . asset('') . '"><img src="' . asset('assets/images/logo.svg') . '" alt="Mivinjeni Medical Hospital logo"><span><strong>Mivinjeni Medical</strong><small>Care with Compassion</small></span></a>';
}

function public_head(string $title): void
{
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>' . h($title) . ' | Mivinjeni Medical Hospital</title>';
    echo '<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>';
    echo '<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700&display=swap" rel="stylesheet">';
    echo '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">';
    echo '<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">';
    echo '<link href="' . asset('assets/css/style.css') . '" rel="stylesheet"></head><body>';
}

function public_nav(): void
{
    echo '<div class="emergency-strip"><i class="fa-solid fa-truck-medical"></i> 24/7 Emergency: +255 712 345 678</div>';
    echo '<nav class="navbar navbar-expand-lg site-nav"><div class="container">';
    echo logo_markup();
    echo '<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#siteNav"><span class="navbar-toggler-icon"></span></button>';
    echo '<div class="collapse navbar-collapse" id="siteNav"><ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">';
    echo '<li class="nav-item"><a class="nav-link" href="' . asset('') . '#services">Services</a></li><li class="nav-item"><a class="nav-link" href="' . asset('') . '#departments">Departments</a></li><li class="nav-item"><a class="nav-link" href="' . asset('') . '#doctors">Doctors</a></li><li class="nav-item"><a class="nav-link" href="' . asset('contact.php') . '">Contact</a></li>';
    echo '<li class="nav-item"><a class="btn btn-outline-primary btn-sm" href="' . asset('register.php') . '">Register</a></li><li class="nav-item"><a class="btn btn-primary btn-sm" href="' . asset('login.php') . '">Staff Login</a></li>';
    echo '</ul></div></div></nav>';
}

function public_footer(): void
{
    echo '<footer class="public-footer"><div class="container"><div class="row g-4">';
    echo '<div class="col-md-4">' . logo_markup(true) . '<p class="mt-3">Mivinjeni Medical Hospital is a 120-bed district hospital serving families across Mivinjeni and nearby communities.</p></div>';
    echo '<div class="col-md-3"><h5>Contact</h5><p>Mivinjeni Road, Tanzania<br>+255 712 345 678<br>info@mivinjeni-hospital.local</p></div>';
    echo '<div class="col-md-3"><h5>Visiting Hours</h5><p>General Ward: 16:00 - 18:30<br>Maternity: 15:00 - 17:00<br>Emergency: 24 hours</p></div>';
    echo '<div class="col-md-2"><h5>Services</h5><p>Outpatient<br>Inpatient<br>Pharmacy<br>Laboratory</p></div>';
    echo '</div><div class="footer-bottom">Established 2005. Care with Compassion.</div></div></footer>';
    scripts();
    echo '</body></html>';
}

function scripts(): void
{
    echo '<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>';
    echo '<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>';
    echo '<script src="' . asset('assets/js/app.js') . '"></script>';
}

function role_menu(string $role): array
{
    $menus = [
        'patient' => [
            ['Dashboard', 'patient/dashboard.php', 'fa-gauge-high'],
            ['My Appointments', 'patient/appointments.php', 'fa-calendar-check'],
            ['Medical Records', 'patient/records.php', 'fa-file-medical'],
            ['Prescriptions', 'patient/prescriptions.php', 'fa-pills'],
            ['Lab Results', 'patient/lab_results.php', 'fa-vial'],
            ['Billing & Invoices', 'patient/billing.php', 'fa-file-invoice-dollar'],
            ['Profile', 'patient/profile.php', 'fa-user-pen'],
            ['Messages', 'patient/messages.php', 'fa-envelope'],
        ],
        'doctor' => [
            ['Dashboard', 'doctor/dashboard.php', 'fa-gauge-high'],
            ['Patient List', 'doctor/patients.php', 'fa-bed-pulse'],
            ['SOAP Notes', 'doctor/soap_notes.php', 'fa-notes-medical'],
            ['E-Prescriptions', 'doctor/prescribe.php', 'fa-prescription'],
            ['Lab Orders', 'doctor/lab_orders.php', 'fa-flask-vial'],
            ['Patient Vitals', 'doctor/vitals.php', 'fa-heart-pulse'],
            ['Schedule', 'doctor/schedule.php', 'fa-calendar-days'],
        ],
        'nurse' => [
            ['Dashboard', 'nurse/dashboard.php', 'fa-gauge-high'],
            ['Vitals Entry', 'nurse/vitals.php', 'fa-temperature-half'],
            ['Medication Admin', 'nurse/medication.php', 'fa-syringe'],
            ['Patient Monitoring', 'nurse/monitoring.php', 'fa-bed'],
            ['Nursing Notes', 'nurse/notes.php', 'fa-clipboard'],
        ],
        'admin' => [
            ['Dashboard', 'admin/dashboard.php', 'fa-gauge-high'],
            ['User Management', 'admin/users.php', 'fa-users-gear'],
            ['Departments', 'admin/departments.php', 'fa-building-user'],
            ['Audit Logs', 'admin/audit_logs.php', 'fa-shield-halved'],
            ['System Settings', 'admin/settings.php', 'fa-sliders'],
            ['Reports', 'admin/reports.php', 'fa-chart-column'],
            ['Announcements', 'admin/announcements.php', 'fa-bullhorn'],
        ],
        'billing' => [
            ['Dashboard', 'billing/dashboard.php', 'fa-gauge-high'],
            ['Invoices', 'billing/invoices.php', 'fa-file-invoice'],
            ['Payments', 'billing/payments.php', 'fa-money-bill-transfer'],
            ['Insurance', 'billing/insurance.php', 'fa-id-card'],
            ['Reports', 'billing/reports.php', 'fa-chart-pie'],
        ],
        'lab' => [
            ['Dashboard', 'lab/dashboard.php', 'fa-gauge-high'],
            ['Orders', 'lab/orders.php', 'fa-vials'],
            ['Upload Result', 'lab/upload_result.php', 'fa-upload'],
        ],
    ];
    return $menus[$role] ?? [];
}

function app_layout_start(string $title, string $role, bool $enforceRole = true): void
{
    require_login($role, $enforceRole);
    $user = current_user();
    public_head($title);
    echo '<div class="app-shell">';
    echo '<aside class="sidebar"><div class="sidebar-logo">' . logo_markup(true) . '</div><nav>';
    foreach (role_menu($role) as $item) {
        $itemUrl = asset($item[1]);
        $active = strtok($_SERVER['REQUEST_URI'], '?') === $itemUrl ? ' active' : '';
        echo '<a class="side-link' . $active . '" href="' . h($itemUrl) . '"><i class="fa-solid ' . h($item[2]) . '"></i><span>' . h($item[0]) . '</span></a>';
    }
    echo '</nav></aside>';
    echo '<main class="app-main"><header class="topbar"><div><div class="breadcrumb-line">Mivinjeni / ' . h(ucfirst($role)) . '</div><h1>' . h($title) . '</h1></div>';
    echo '<div class="top-actions"><form class="global-search" method="get" action="' . asset('doctor/search_patients.php') . '"><i class="fa-solid fa-magnifying-glass"></i><input name="q" aria-label="Search patients" placeholder="Search patients"></form><button class="icon-btn" aria-label="Notifications"><i class="fa-regular fa-bell"></i></button><div class="profile-chip">' . h($user['username'] ?? 'User') . '</div><a class="btn btn-sm btn-outline-danger" href="' . asset('logout.php') . '">Logout</a></div></header>';
    render_announcement_banner();
}

function app_layout_end(): void
{
    echo '<footer class="debug-footer">DEBUG: user_id=' . h($_SESSION['user_id'] ?? 'guest') . ' role=' . h($_SESSION['role'] ?? 'none') . ' session=' . h(session_id()) . '</footer>';
    echo '</main></div>';
    scripts();
    echo '</body></html>';
}

function metric_card(string $label, string $value, string $icon, string $tone = 'blue'): void
{
    echo '<div class="metric-card tone-' . h($tone) . '"><div><span>' . h($label) . '</span><strong>' . h($value) . '</strong></div><i class="fa-solid ' . h($icon) . '"></i></div>';
}

function render_table(array $headers, array $rows): void
{
    echo '<div class="table-wrap"><table class="table align-middle data-table"><thead><tr>';
    foreach ($headers as $header) {
        echo '<th>' . h($header) . '</th>';
    }
    echo '</tr></thead><tbody>';
    foreach ($rows as $row) {
        echo '<tr>';
        foreach ($row as $cell) {
            echo '<td>' . $cell . '</td>';
        }
        echo '</tr>';
    }
    echo '</tbody></table></div>';
}

function render_announcement_banner(): void
{
    $announcement = db_one("SELECT content FROM announcements WHERE is_active=1 ORDER BY created_at DESC LIMIT 1");
    if ($announcement) {
        echo '<div class="announcement-banner"><i class="fa-solid fa-bullhorn"></i> ' . $announcement['content'] . '</div>';
    }
}
