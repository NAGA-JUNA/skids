<?php
require_once __DIR__ . '/../../includes/db.php';
$U = auth_require_role(['parent']);
$page_title = 'My Child · Attendance';

$sid = (int)get('student',0);
// Verify parent-student link
$q = db()->prepare('SELECT s.* FROM students s JOIN parent_student ps ON ps.student_id=s.id WHERE ps.parent_user_id=? AND s.id=?');
$q->execute([$U['id'],$sid]); $s = $q->fetch();
if (!$s) { http_response_code(403); exit('Not allowed.'); }

$month = get('month', date('Y-m'));
$from = $month.'-01'; $to = date('Y-m-t', strtotime($from));
$st = db()->prepare('SELECT date,status FROM attendance WHERE student_id=? AND date BETWEEN ? AND ? ORDER BY date');
$st->execute([$sid,$from,$to]);
$byDate = []; foreach($st as $r) $byDate[$r['date']] = $r['status'];
include __DIR__.'/../partials/head.php'; ?>
<div class="card">
  <h2><?=e($s['name'])?> · <?=e($month)?></h2>
  <form method="get" style="margin-bottom:10px">
    <input type="hidden" name="student" value="<?=$sid?>">
    <input class="input" style="width:auto;display:inline-block" name="month" type="month" value="<?=e($month)?>">
    <button class="btn small">Go</button>
  </form>
  <div style="display:grid;grid-template-columns:repeat(7,1fr);gap:6px">
    <?php $days = (int)date('t', strtotime($from));
    for ($d=1;$d<=$days;$d++):
      $day = sprintf('%s-%02d',$month,$d); $s2 = $byDate[$day] ?? '';
      $cls = ['present'=>'ok','absent'=>'err','late'=>'warn','leave'=>'info'][$s2] ?? '';
    ?>
      <div class="card" style="padding:8px;text-align:center">
        <div style="font-weight:700"><?=$d?></div>
        <?php if($s2): ?><span class="badge <?=$cls?>"><?=e($s2)?></span><?php else: ?><span class="badge">—</span><?php endif; ?>
      </div>
    <?php endfor; ?>
  </div>
</div>
<?php include __DIR__.'/../partials/foot.php'; ?>
