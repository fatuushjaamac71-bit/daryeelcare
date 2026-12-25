<?php
// pages/admin/dashboard.php — only a logged-in admin can open this page
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_role('admin');            // authorisation: check the role on EVERY private page

$user = current_user();
$stats = [
    'today' => (int)$pdo->query("SELECT COUNT(*) FROM appointments WHERE appointment_date=CURDATE()")->fetchColumn(),
    'booked' => (int)$pdo->query("SELECT COUNT(*) FROM appointments WHERE status='booked'")->fetchColumn(),
    'completed' => (int)$pdo->query("SELECT COUNT(*) FROM appointments WHERE status='completed'")->fetchColumn(),
    'no_show' => (int)$pdo->query("SELECT COUNT(*) FROM appointments WHERE status='no_show'")->fetchColumn(),
];
$pageTitle = 'Admin dashboard';
require __DIR__ . '/../../includes/header.php';
?>
<section class="welcome">
    <div>
        <p class="eyebrow">Admin dashboard</p>
        <h1>Welcome, <?= e($user['name']) ?></h1>
        <p>You are logged in as <b>admin</b>. Manage the clinic below.</p>
    </div>
    <span class="chip"><i class="icon ic-calendar"></i> <?= date('l, j F Y') ?></span>
</section>

<div class="section section-head"><h2>Manage the clinic</h2></div>
<div class="tiles">
    <a class="tile" href="<?= BASE_URL ?>/pages/admin/departments/index.php">
        <span class="icon-box"><i class="icon ic-building"></i></span>
        <b>Departments</b><span>Add and edit clinic sections</span><em>Open</em>
    </a>
    <a class="tile" href="<?= BASE_URL ?>/pages/admin/doctors/index.php">
        <span class="icon-box"><i class="icon ic-users"></i></span>
        <b>Doctors</b><span>Add, edit and deactivate doctors</span><em>Open</em>
    </a>
    <a class="tile" href="<?= BASE_URL ?>/pages/admin/schedules/index.php">
        <span class="icon-box"><i class="icon ic-clock"></i></span>
        <b>Schedules</b><span>Working days and hours</span><em>Open</em>
    </a>
    <a class="tile" href="#today-numbers">
        <span class="icon-box"><i class="icon ic-chart"></i></span>
        <b>Today in numbers</b><span>Appointments, visits, no-shows</span><em>Open</em>
    </a>
</div>
<div class="card" id="today-numbers">
    <h2>Today in numbers</h2>
    <div class="tiles">
        <div class="tile"><b><?= $stats['today'] ?></b><span>Appointments today</span></div>
        <div class="tile"><b><?= $stats['booked'] ?></b><span>Booked appointments</span></div>
        <div class="tile"><b><?= $stats['completed'] ?></b><span>Completed visits</span></div>
        <div class="tile"><b><?= $stats['no_show'] ?></b><span>No-shows</span></div>
    </div>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
