<?php
require_once __DIR__ . '/../../includes/db.php';
auth_require_role(['admin']);
$page_title = 'Invoices';

$status = get('status','');
$q = get('q','');
$w = []; $args = [];
if ($status) { $w[] = 'i.status=?'; $args[] = $status; }
if ($q) { $w[] = '(s.name LIKE ? OR s.admission_no LIKE ? OR i.period_label LIKE ?)'; $args[]="%$q%"; $args[]="%$q%"; $args[]="%$q%"; }
$where = $w ? 'WHERE '.implode(' AND ',$w) : '';
$st = db()->prepare("SELECT i.*, s.name sname, s.admission_no adm FROM invoices i JOIN students s ON s.id=i.student_id $where ORDER BY i.id DESC LIMIT 200");
$st->execute($args); $rows = $st->fetchAll();
include __DIR__.'/../partials/head.php'; ?>
<div class="card">
  <div class="actions" style="justify-content:space-between">
    <form method="get" class="row" style="align-items:end;margin:0;flex:1">
      <div><label>Search</label><input class="input" name="q" value="<?=e($q)?>"></div>
      <div><label>Status</label><select name="status">
        <option value="">All</option>
        <?php foreach(['unpaid','partial','paid','void'] as $o): ?><option value="<?=$o?>" <?=$status===$o?'selected':''?>><?=$o?></option><?php endforeach; ?>
      </select></div>
      <div><button class="btn">Filter</button></div>
    </form>
    <a class="btn secondary" href="/admin/fees/generate.php">+ Generate for class</a>
    <a class="btn secondary" href="/admin/fees/structures.php">Fee structures</a>
    <a class="btn secondary" href="/admin/fees/report.php">Outstanding report</a>
  </div>
</div>
<div class="card"><h2><?=count($rows)?> invoice(s)</h2>
  <table class="table"><thead><tr><th>#</th><th>Student</th><th>Period</th><th>Total</th><th>Paid</th><th>Status</th><th>Due</th><th></th></tr></thead><tbody>
  <?php foreach($rows as $r): ?>
    <tr><td><?=$r['id']?></td><td><?=e($r['sname'])?> <span class="pill"><?=e($r['adm'])?></span></td>
      <td><?=e($r['period_label'])?></td><td><?=money($r['total'])?></td><td><?=money($r['paid'])?></td>
      <td><span class="badge <?=$r['status']==='paid'?'ok':($r['status']==='partial'?'warn':'err')?>"><?=e($r['status'])?></span></td>
      <td><?=e($r['due_date'] ?? '—')?></td>
      <td class="actions"><a class="btn small" href="/admin/fees/payment.php?invoice=<?=$r['id']?>">Pay</a></td>
    </tr>
  <?php endforeach; ?>
  </tbody></table>
</div>
<?php include __DIR__.'/../partials/foot.php'; ?>
