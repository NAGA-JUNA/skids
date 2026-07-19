<?php
require_once __DIR__ . '/../../includes/db.php';
$U = auth_require_role(['parent']);
$page_title = 'My Child · Fees';
$sid = (int)get('student',0);
$q = db()->prepare('SELECT s.* FROM students s JOIN parent_student ps ON ps.student_id=s.id WHERE ps.parent_user_id=? AND s.id=?');
$q->execute([$U['id'],$sid]); $s = $q->fetch();
if (!$s) { http_response_code(403); exit('Not allowed'); }
$inv = db()->prepare('SELECT * FROM invoices WHERE student_id=? ORDER BY id DESC');
$inv->execute([$sid]);
include __DIR__.'/../partials/head.php'; ?>
<div class="card"><h2><?=e($s['name'])?> · Fees</h2>
  <table class="table"><thead><tr><th>Period</th><th>Total</th><th>Paid</th><th>Balance</th><th>Status</th></tr></thead><tbody>
  <?php foreach($inv as $i): ?>
    <tr><td><?=e($i['period_label'])?></td><td><?=money($i['total'])?></td><td><?=money($i['paid'])?></td>
      <td><?=money($i['total']-$i['paid'])?></td>
      <td><span class="badge <?=$i['status']==='paid'?'ok':($i['status']==='partial'?'warn':'err')?>"><?=e($i['status'])?></span></td>
    </tr>
  <?php endforeach; ?>
  </tbody></table>
</div>
<?php include __DIR__.'/../partials/foot.php'; ?>
