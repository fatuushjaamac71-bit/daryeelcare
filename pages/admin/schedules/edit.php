<?php
require_once __DIR__ . '/../../../includes/db.php'; require_once __DIR__ . '/../../../includes/auth.php'; require_role('admin');
$id=(int)($_GET['id']??0); $q=$pdo->prepare('SELECT * FROM doctor_schedules WHERE id=?'); $q->execute([$id]); $schedule=$q->fetch();
if(!$schedule){flash('error','Schedule not found.');redirect('/pages/admin/schedules/index.php');}
$days=[1=>'Monday',2=>'Tuesday',3=>'Wednesday',4=>'Thursday',5=>'Friday',6=>'Saturday',7=>'Sunday']; $errors=[];
$day=(int)$schedule['day_of_week']; $start=substr($schedule['start_time'],0,5); $end=substr($schedule['end_time'],0,5); $slot=(int)$schedule['slot_minutes'];
if($_SERVER['REQUEST_METHOD']==='POST'){check_csrf();$day=(int)($_POST['day_of_week']??0);$start=$_POST['start_time']??'';$end=$_POST['end_time']??'';$slot=(int)($_POST['slot_minutes']??20);
 if(!isset($days[$day]))$errors[]='Choose a valid day.'; if(!$start||!$end||$start>=$end)$errors[]='Start time must be before end time.'; if($slot<5||$slot>120)$errors[]='Slot length must be between 5 and 120 minutes.';
 if(!$errors){$q=$pdo->prepare('SELECT COUNT(*) FROM doctor_schedules WHERE doctor_id=? AND day_of_week=? AND id<>?');$q->execute([$schedule['doctor_id'],$day,$id]);if($q->fetchColumn())$errors[]='This doctor already has a schedule for that day.';}
 if(!$errors){$q=$pdo->prepare('UPDATE doctor_schedules SET day_of_week=?,start_time=?,end_time=?,slot_minutes=? WHERE id=?');$q->execute([$day,$start,$end,$slot,$id]);flash('success','Schedule updated successfully.');redirect('/pages/admin/schedules/index.php');}}
$doctor=$pdo->prepare('SELECT u.full_name FROM doctors d JOIN users u ON u.id=d.user_id WHERE d.id=?');$doctor->execute([$schedule['doctor_id']]);$doctorName=$doctor->fetchColumn();
$pageTitle='Edit schedule';require __DIR__.'/../../../includes/header.php';
?>
<div class="page-head"><h1>Edit schedule</h1></div><div class="card"><p><b>Doctor:</b> <?= e($doctorName) ?></p><form method="post"><?= csrf_field() ?><?php foreach($errors as $error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endforeach; ?>
<label>Day</label><select name="day_of_week" required><?php foreach($days as $n=>$name): ?><option value="<?= $n ?>" <?= $day===$n?'selected':'' ?>><?= e($name) ?></option><?php endforeach; ?></select>
<label>Start time</label><input type="time" name="start_time" value="<?= e($start) ?>" required><label>End time</label><input type="time" name="end_time" value="<?= e($end) ?>" required><label>Slot length (minutes)</label><input type="number" name="slot_minutes" min="5" max="120" value="<?= e($slot) ?>" required><button class="btn btn-primary">Update schedule</button> <a href="<?= BASE_URL ?>/pages/admin/schedules/index.php">Cancel</a></form></div>
<?php require __DIR__.'/../../../includes/footer.php'; ?>
