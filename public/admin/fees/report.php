<?php
require_once __DIR__ . '/../../includes/db.php';
auth_require_role(['admin']);
$page_title = 'Outstanding Fees';

$rows = db()->query("
  SELECT s.id, s.admission_no, s.name, c.name cname, c.section csec,
    SUM(i.total - i.paid) due
  FROM students s
  LEFT JOIN classes c ON c.id=s.class_id
  JOIN invoices i ON i.student_id=s.id AND i.status IN ('unpaid','partial')
  WHERE s.status='active'
  GROUP BY s.id
  ORDER BY due DESC")->fetchAll();
$total = array_sum(array_column($rows,'due'));
include __DIR__.'/../partials/head.php'; ?>
<div class="card"><h2>Total outstanding: <?=money($total)?></h2>
  <table class="table"><thead><tr><th>Adm</th><th>Name</th><th>Class</th><th>Due</th><th></th></tr></thead><tbody>
  <?php foreach($rows as $r): ?>
    <tr><td><?=e($r['admission_no'])?></td><td><?=e($r['name'])?></td><td><?=e(trim(($r['cname']??'').' '.($r['csec']??'')))?></td>
      <td><?=money($r['due'])?></td>
      <td><a class="btn small" href="/admin/students/view.php?id=<?=$r['id']?>">Open</a></td></tr>
  <?php endforeach; ?>
  </tbody></table>
</div>
<?php include __DIR__.'/../partials/foot.php'; ?>
