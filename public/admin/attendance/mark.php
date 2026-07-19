<?php
require_once __DIR__ . '/../../includes/db.php';
$U = auth_require_role(['admin','teacher']);
$page_title = 'Mark Attendance';

$classId = (int)get('class_id', post('class_id', 0));
$date    = get('date', post('date', date('Y-m-d')));

if ($_SERVER['REQUEST_METHOD']==='POST' && post('save')) {
    csrf_verify();
    $marks = post('status', []);
    $ins = db()->prepare('INSERT INTO attendance (student_id,date,status,marked_by) VALUES (?,?,?,?)
                          ON DUPLICATE KEY UPDATE status=VALUES(status), marked_by=VALUES(marked_by)');
    foreach ($marks as $sid => $st) {
        if (!in_array($st,['present','absent','late','leave'],true)) continue;
        $ins->execute([(int)$sid, $date, $st, $U['id']]);
    }
    log_activity($U['id'],'attendance_mark',"$classId/$date");
    flash_set('success','Attendance saved.');
    redirect('/admin/attendance/mark.php?class_id='.$classId.'&date='.$date);
}

$classes = db()->query('SELECT id,name,section FROM classes ORDER BY name,section')->fetchAll();
$students = [];
$existing = [];
if ($classId) {
    $st = db()->prepare("SELECT id,admission_no,name FROM students WHERE class_id=? AND status='active' ORDER BY name");
    $st->execute([$classId]); $students = $st->fetchAll();
    if ($students) {
        $ids = array_column($students,'id');
        $in  = rtrim(str_repeat('?,',count($ids)),',');
        $q   = db()->prepare("SELECT student_id, status FROM attendance WHERE date=? AND student_id IN ($in)");
        $q->execute(array_merge([$date], $ids));
        foreach ($q as $r) $existing[(int)$r['student_id']] = $r['status'];
    }
}
include __DIR__.'/../partials/head.php'; ?>
<div class="card">
  <form method="get" class="row" style="align-items:end;margin:0">
    <div><label>Class</label>
      <select name="class_id" required><option value="">— pick —</option>
        <?php foreach($classes as $c): ?><option value="<?=$c['id']?>" <?=$classId==$c['id']?'selected':''?>><?=e($c['name'].' '.$c['section'])?></option><?php endforeach; ?>
      </select>
    </div>
    <div><label>Date</label><input class="input" name="date" type="date" value="<?=e($date)?>"></div>
    <div><button class="btn">Load</button></div>
  </form>
</div>
<?php if($classId && $students): ?>
<form method="post">
  <?=csrf_field()?><input type="hidden" name="class_id" value="<?=$classId?>"><input type="hidden" name="date" value="<?=e($date)?>">
  <div class="card">
    <h2><?=count($students)?> students · <?=e($date)?></h2>
    <div class="actions no-print" style="margin-bottom:8px">
      <button type="button" class="btn small secondary" onclick="setAll('present')">All Present</button>
      <button type="button" class="btn small secondary" onclick="setAll('absent')">All Absent</button>
    </div>
    <table class="table"><thead><tr><th>Adm.No</th><th>Name</th><th>Status</th></tr></thead><tbody>
    <?php foreach($students as $s): $cur = $existing[$s['id']] ?? 'present'; ?>
      <tr><td><?=e($s['admission_no'])?></td><td><?=e($s['name'])?></td>
        <td>
          <?php foreach(['present','absent','late','leave'] as $opt): ?>
            <label style="display:inline-flex;align-items:center;gap:4px;margin-right:10px">
              <input type="radio" name="status[<?=$s['id']?>]" value="<?=$opt?>" <?=$cur===$opt?'checked':''?>> <?=$opt?>
            </label>
          <?php endforeach; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody></table>
    <div class="actions" style="margin-top:12px"><button class="btn" name="save" value="1">Save attendance</button></div>
  </div>
</form>
<script>
function setAll(v){ document.querySelectorAll('input[type=radio][value="'+v+'"]').forEach(r=>r.checked=true); }
</script>
<?php elseif($classId): ?>
<div class="card">No active students in this class.</div>
<?php endif; ?>
<?php include __DIR__.'/../partials/foot.php'; ?>
