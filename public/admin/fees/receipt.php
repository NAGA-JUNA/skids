<?php
require_once __DIR__ . '/../../includes/db.php';
auth_require_role(['admin']);
$rc = get('receipt','');
$st = db()->prepare('SELECT p.*, i.period_label, i.total, i.paid, s.name sname, s.admission_no adm, s.section, c.name cname
  FROM payments p JOIN invoices i ON i.id=p.invoice_id JOIN students s ON s.id=i.student_id LEFT JOIN classes c ON c.id=s.class_id
  WHERE p.receipt_no=?');
$st->execute([$rc]); $p = $st->fetch();
if (!$p) { http_response_code(404); exit('Not found'); }
?><!doctype html><html><head><meta charset="utf-8"><title>Receipt <?=e($rc)?></title>
<link rel="stylesheet" href="/admin/assets/admin.css"></head>
<body style="background:#fff;color:#000;padding:30px;font-family:system-ui">
<div style="max-width:640px;margin:auto;border:1px solid #ccc;padding:24px;border-radius:10px">
  <div style="display:flex;justify-content:space-between;align-items:center;border-bottom:2px solid #000;padding-bottom:10px">
    <div><h2 style="margin:0"><?=e(setting('school_name','School'))?></h2>
    <small><?=e(setting('school_address',''))?> · <?=e(setting('school_phone',''))?></small></div>
    <div style="text-align:right"><b>RECEIPT</b><br><small>#<?=e($p['receipt_no'])?></small></div>
  </div>
  <table style="width:100%;margin-top:14px">
    <tr><td><b>Student</b></td><td><?=e($p['sname'])?> (<?=e($p['adm'])?>)</td>
        <td><b>Date</b></td><td><?=e($p['paid_at'])?></td></tr>
    <tr><td><b>Class</b></td><td><?=e(trim(($p['cname']??'').' '.($p['section']??'')))?></td>
        <td><b>Period</b></td><td><?=e($p['period_label'])?></td></tr>
    <tr><td><b>Method</b></td><td><?=e($p['method'])?><?= $p['reference']?' · '.e($p['reference']):'' ?></td>
        <td><b>Received by</b></td><td>Admin</td></tr>
  </table>
  <table style="width:100%;margin-top:14px;border-collapse:collapse">
    <thead><tr style="background:#f2f2f2"><th style="padding:6px;text-align:left;border-bottom:1px solid #ccc">Description</th><th style="padding:6px;text-align:right;border-bottom:1px solid #ccc">Amount</th></tr></thead>
    <tbody><tr><td style="padding:6px">Fee payment — <?=e($p['period_label'])?></td><td style="padding:6px;text-align:right"><?=money($p['amount'])?></td></tr></tbody>
    <tfoot>
      <tr><td style="padding:6px;text-align:right"><b>Total paid on invoice</b></td><td style="padding:6px;text-align:right"><?=money($p['paid'])?></td></tr>
      <tr><td style="padding:6px;text-align:right"><b>Invoice total</b></td><td style="padding:6px;text-align:right"><?=money($p['total'])?></td></tr>
      <tr><td style="padding:6px;text-align:right"><b>Balance</b></td><td style="padding:6px;text-align:right"><?=money($p['total']-$p['paid'])?></td></tr>
    </tfoot>
  </table>
  <?php if($p['note']): ?><p style="margin-top:10px"><b>Note:</b> <?=e($p['note'])?></p><?php endif; ?>
  <p style="margin-top:30px;text-align:center;color:#666;font-size:12px">This is a system-generated receipt.</p>
  <div class="actions no-print" style="text-align:center;margin-top:20px">
    <button class="btn" onclick="window.print()">Print</button>
    <a class="btn secondary" href="/admin/fees/invoices.php">Back</a>
  </div>
</div>
</body></html>
