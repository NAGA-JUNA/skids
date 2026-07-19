<?php
require_once __DIR__ . '/../../includes/db.php';
auth_require_role(['admin','teacher']);
$page_title = 'Attendance Report';

$classId = (int)get('class_id',0);
$month   = get('month', date('Y-m'));
$from = $month.'-01';
$to   = date('Y-m-t', strtotime($from));

$classes = db()->query('SELECT id,name,section FROM classes ORDER BY name,section')->fetchAll();
$rows = [];
if ($classId) {
    $st = db()->prepare("
      SELECT s.id, s.admission_no, s.name,
        SUM(a.status='present') p, SUM(a.status='absent') ab, SUM(a.status='late') l, SUM(a.status='leave') lv,
        COUNT(a.id) tot
      FROM students s LEFT JOIN attendance a ON a.student_id=s.id AND a.date BETWEEN ? AND ?
      WHERE s.class_id=? AND s.status='active'
      GROUP BY s.id ORDER BY s.name");
    $st->execute([$from,$to,$classId]);
    $rows = $st->fetchAll();
}
include __DIR__.'/../partials/head.php'; ?>
<div class="card">
  <form method="get" class="row" style="align-items:end;margin:0">
    <div><label>Class</label><select name="class_id" required><option value="">—</option>
      <?php foreach($classes as $c): ?><option value="<?=$c['id']?>" <?=$classId==$c['id']?'selected':''?>><?=e($c['name'].' '.$c['section'])?></option><?php endforeach; ?>
    </select></div>
    <div><label>Month</label><input class="input" name="month" type="month" value="<?=e($month)?>"></div>
    <div><button class="btn">Run</button></div>
  </form>
</div>
<?php if($rows): ?>
<div class="card"><h2><?=e($month)?> · <?=count($rows)?> students</h2>
  <table class="table"><thead><tr><th>Adm</th><th>Name</th><th>P</th><th>A</th><th>L</th><th>Lv</th><th>%</th></tr></thead><tbody>
  <?php foreach($rows as $r): $pct = $r['tot'] ? round(($r['p']/$r['tot'])*100) : 0; ?>
    <tr><td><?=e($r['admission_no'])?></td><td><?=e($r['name'])?></td><td><?=(int)$r['p']?></td><td><?=(int)$r['ab']?></td>
      <td><?=(int)$r['l']?></td><td><?=(int)$r['lv']?></td>
      <td><span class="badge <?=$pct>=85?'ok':($pct>=70?'warn':'err')?>"><?=$pct?>%</span></td></tr>
  <?php endforeach; ?></tbody></table>
</div>
<?php endif; ?>
<?php include __DIR__.'/../partials/foot.php'; ?>
