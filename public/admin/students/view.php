<?php
require_once __DIR__ . '/../../includes/db.php';
$U = auth_require_role(['admin','teacher']);
$id = (int)get('id',0);
$st = db()->prepare('SELECT s.*, c.name cname, c.section csec FROM students s LEFT JOIN classes c ON c.id=s.class_id WHERE s.id=?');
$st->execute([$id]); $s = $st->fetch();
if (!$s) { http_response_code(404); exit('Not found'); }
$page_title = 'Student · '.$s['name'];

$att = db()->prepare("SELECT status, COUNT(*) c FROM attendance WHERE student_id=? GROUP BY status"); $att->execute([$id]);
$attMap = ['present'=>0,'absent'=>0,'late'=>0,'leave'=>0];
foreach ($att as $r) $attMap[$r['status']] = (int)$r['c'];
$total = array_sum($attMap);
$pct = $total ? round(($attMap['present']/$total)*100) : 0;

$inv = db()->prepare('SELECT * FROM invoices WHERE student_id=? ORDER BY id DESC LIMIT 10');
$inv->execute([$id]); $inv = $inv->fetchAll();
$due = db()->prepare("SELECT COALESCE(SUM(total-paid),0) FROM invoices WHERE student_id=? AND status IN ('unpaid','partial')");
$due->execute([$id]); $due = (float)$due->fetchColumn();
include __DIR__.'/../partials/head.php'; ?>
<div class="grid two">
  <div class="card">
    <h2><?=e($s['name'])?></h2>
    <?php if(!empty($s['photo'])): ?><img src="<?=e($s['photo'])?>" style="height:100px;border-radius:10px;margin-bottom:10px"><?php endif; ?>
    <p><b>Admission No:</b> <?=e($s['admission_no'])?><br>
    <b>Class:</b> <?=e(trim(($s['cname']??'').' '.($s['csec']??'')))?><br>
    <b>Gender:</b> <?=e($s['gender'])?> · <b>DOB:</b> <?=e($s['dob'])?><br>
    <b>Phone:</b> <?=e($s['phone'])?><br>
    <b>Address:</b> <?=e($s['address'])?><br>
    <b>Status:</b> <span class="badge ok"><?=e($s['status'])?></span></p>
    <?php if($U['role']==='admin'): ?><a class="btn small secondary" href="/admin/students/edit.php?id=<?=$id?>">Edit</a><?php endif; ?>
  </div>
  <div class="card">
    <h2>Attendance</h2>
    <div class="kpi" style="display:grid;grid-template-columns:repeat(4,1fr);gap:10px">
      <div class="card"><div class="l">Present</div><div class="n"><?=$attMap['present']?></div></div>
      <div class="card"><div class="l">Absent</div><div class="n"><?=$attMap['absent']?></div></div>
      <div class="card"><div class="l">Late</div><div class="n"><?=$attMap['late']?></div></div>
      <div class="card"><div class="l">%</div><div class="n"><?=$pct?>%</div></div>
    </div>
  </div>
</div>
<div class="card">
  <h2>Fees · Outstanding: <?=money($due)?></h2>
  <table class="table"><thead><tr><th>Period</th><th>Total</th><th>Paid</th><th>Status</th><th></th></tr></thead><tbody>
  <?php foreach($inv as $i): ?>
    <tr><td><?=e($i['period_label'])?></td><td><?=money($i['total'])?></td><td><?=money($i['paid'])?></td>
      <td><span class="badge <?=$i['status']==='paid'?'ok':($i['status']==='partial'?'warn':'err')?>"><?=e($i['status'])?></span></td>
      <td class="actions"><a class="btn small" href="/admin/fees/payment.php?invoice=<?=$i['id']?>">Record payment</a></td>
    </tr>
  <?php endforeach; ?>
  </tbody></table>
</div>
<?php include __DIR__.'/../partials/foot.php'; ?>
