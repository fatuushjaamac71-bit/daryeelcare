<?php
require_once __DIR__ . '/../../../includes/db.php';
require_once __DIR__ . '/../../../includes/auth.php';
require_role('admin');
$days = [1=>'Monday',2=>'Tuesday',3=>'Wednesday',4=>'Thursday',5=>'Friday',6=>'Saturday',7=>'Sunday'];
$doctors = $pdo->query("SELECT d.id, u.full_name FROM doctors d JOIN users u ON u.id=d.user_id JOIN departments dep ON dep.id=d.department_id WHERE u.is_active=1 AND dep.is_active=1 ORDER BY u.full_name")->fetchAll();
$errors=[]; $doctorId=''; $day=''; $start='08:00'; $end='12:00'; $slot='20';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 check_csrf(); $doctorId=(int)($_POST['doctor_id']??0); $day=(int)($_POST['day_of_week']??0); $start=$_POST['start_time']??''; $end=$_POST['end_time']??''; $slot=(int)($_POST['slot_minutes']??20);
 if (!$doctorId || !in_array($day,[1,2,3,4,5,6,7],true)) $errors[]='Choose a doctor and a valid day.';
 if (!$start || !$end || $start >= $end) $errors[]='Start time must be before end time.';
 if ($slot<5 || $slot>120) $errors[]='Slot length must be between 5 and 120 minutes.';
 if (!$errors) { $q=$pdo->prepare('SELECT COUNT(*) FROM doctor_schedules WHERE doctor_id=? AND day_of_week=?'); $q->execute([$doctorId,$day]); if ($q->fetchColumn()) $errors[]='This doctor already has a schedule for that day.'; }
 if (!$errors) { $q=$pdo->prepare('INSERT INTO doctor_schedules (doctor_id,day_of_week,start_time,end_time,slot_minutes) VALUES (?,?,?,?,?)'); $q->execute([$doctorId,$day,$start,$end,$slot]); flash('success','Schedule added successfully.'); redirect('/pages/admin/schedules/index.php'); }
}
$pageTitle='Add schedule'; require __DIR__.'/../../../includes/header.php';
?>
<div class="page-head"><h1>Add schedule</h1></div><?= show_flash() ?>
<div class="card"><form method="post"><?= csrf_field() ?>
<?php foreach($errors as $error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endforeach; ?>
<label>Doctor</label><select name="doctor_id" required><option value="">Choose doctor</option><?php foreach($doctors as $d): ?><option value="<?= (int)$d['id'] ?>" <?= (string)$doctorId===(string)$d['id']?'selected':'' ?>><?= e($d['full_name']) ?></option><?php endforeach; ?></select>
<label>Day</label><select name="day_of_week" required><option value="">Choose day</option><?php foreach($days as $n=>$name): ?><option value="<?= $n ?>" <?= (string)$day===(string)$n?'selected':'' ?>><?= e($name) ?></option><?php endforeach; ?></select>
<label>Start time</label><input type="time" name="start_time" value="<?= e($start) ?>" required>
<label>End time</label><input type="time" name="end_time" value="<?= e($end) ?>" required>
<label>Slot length (minutes)</label><input type="number" name="slot_minutes" min="5" max="120" value="<?= e($slot) ?>" required>
<button class="btn btn-primary" type="submit">Save schedule</button> <a href="<?= BASE_URL ?>/pages/admin/schedules/index.php">Cancel</a></form></div>
<?php require __DIR__.'/../../../includes/footer.php'; ?>
