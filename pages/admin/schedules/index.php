<?php
require_once __DIR__ . '/../../../includes/db.php';
require_once __DIR__ . '/../../../includes/auth.php';
require_role('admin');
$days = [1=>'Monday',2=>'Tuesday',3=>'Wednesday',4=>'Thursday',5=>'Friday',6=>'Saturday',7=>'Sunday'];
$stmt = $pdo->query("SELECT s.*, u.full_name AS doctor_name FROM doctor_schedules s JOIN doctors d ON d.id=s.doctor_id JOIN users u ON u.id=d.user_id ORDER BY u.full_name, s.day_of_week");
$schedules = $stmt->fetchAll();
$pageTitle = 'Doctor schedules';
require __DIR__ . '/../../../includes/header.php';
?>
<div class="page-head"><h1>Doctor schedules</h1><a class="btn btn-primary" href="<?= BASE_URL ?>/pages/admin/schedules/create.php">Add schedule</a></div>
<?= show_flash() ?>
<div class="card"><div class="table-wrap"><table class="table"><thead><tr><th>Doctor</th><th>Day</th><th>Start</th><th>End</th><th>Slot (minutes)</th><th>Actions</th></tr></thead><tbody>
<?php if (!$schedules): ?><tr><td colspan="6">No schedules have been added.</td></tr><?php endif; ?>
<?php foreach ($schedules as $s): ?><tr><td><?= e($s['doctor_name']) ?></td><td><?= e($days[(int)$s['day_of_week']] ?? 'Unknown') ?></td><td><?= e(substr($s['start_time'],0,5)) ?></td><td><?= e(substr($s['end_time'],0,5)) ?></td><td><?= e($s['slot_minutes']) ?></td><td><a href="<?= BASE_URL ?>/pages/admin/schedules/edit.php?id=<?= (int)$s['id'] ?>">Edit</a> <form method="post" action="<?= BASE_URL ?>/pages/admin/schedules/delete.php" style="display:inline" onsubmit="return confirm('Delete this schedule?')"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$s['id'] ?>"><button type="submit" class="btn btn-light">Delete</button></form></td></tr><?php endforeach; ?>
</tbody></table></div></div>
<?php require __DIR__ . '/../../../includes/footer.php'; ?>
