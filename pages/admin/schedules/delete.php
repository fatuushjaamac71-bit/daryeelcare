<?php
require_once __DIR__ . '/../../../includes/db.php'; require_once __DIR__ . '/../../../includes/auth.php'; require_role('admin');
if($_SERVER['REQUEST_METHOD']!=='POST')redirect('/pages/admin/schedules/index.php'); check_csrf(); $id=(int)($_POST['id']??0);
$q=$pdo->prepare('DELETE FROM doctor_schedules WHERE id=?');$q->execute([$id]);flash($q->rowCount()?'success':'error',$q->rowCount()?'Schedule deleted.':'Schedule not found.');redirect('/pages/admin/schedules/index.php');
