<?php
require_once __DIR__ . '/../../includes/db.php';
$U = auth_require_role(['admin']);
$page_title = 'Record Payment';

$invId = (int)get('invoice', post('invoice',0));
$inv = null;
if ($invId) {
    $st = db()->prepare('SELECT i.*, s.name sname, s.admission_no adm FROM invoices i JOIN students s ON s.id=i.student_id WHERE i.id=?');
    $st->execute([$invId]); $inv = $st->fetch();
}
if (!$inv) { http_response_code(404); exit('Invoice not found'); }

if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_verify();
    $amt = (float)post('amount');
    $method = post('method','cash');
    if ($amt <= 0) { flash_set('error','Amount must be > 0'); redirect('/admin/fees/payment.php?invoice='.$invId); }

    // build receipt no
    $prefix = setting('receipt_prefix','SFK');
    $next   = (int)setting('receipt_next',1);
    $receipt = $prefix.'-'.str_pad((string)$next, 6, '0', STR_PAD_LEFT);
    db()->prepare('UPDATE settings SET v=? WHERE k=\'receipt_next\'')->execute([(string)($next+1)]);

    $pdo = db(); $pdo->beginTransaction();
    try {
        $pdo->prepare('INSERT INTO payments (invoice_id,amount,method,reference,receipt_no,received_by,note) VALUES (?,?,?,?,?,?,?)')
            ->execute([$invId,$amt,$method,trim((string)post('reference'))?:null,$receipt,$U['id'],trim((string)post('note'))?:null]);
        $newPaid = $inv['paid'] + $amt;
        $newStatus = $newPaid >= $inv['total'] ? 'paid' : ($newPaid > 0 ? 'partial' : 'unpaid');
        $pdo->prepare('UPDATE invoices SET paid=?, status=? WHERE id=?')->execute([$newPaid,$newStatus,$invId]);
        $pdo->commit();
        log_activity($U['id'],'payment',"$invId/$receipt/$amt");
        flash_set('success',"Payment saved. Receipt #$receipt");
        redirect('/admin/fees/receipt.php?receipt='.urlencode($receipt));
    } catch (Throwable $e) { $pdo->rollBack(); flash_set('error','Failed: '.$e->getMessage()); }
}
$pays = db()->prepare('SELECT * FROM payments WHERE invoice_id=? ORDER BY id DESC'); $pays->execute([$invId]);
include __DIR__.'/../partials/head.php'; ?>
<div class="card">
  <h2>Invoice #<?=$invId?> · <?=e($inv['sname'])?> <span class="pill"><?=e($inv['adm'])?></span></h2>
  <p><b>Period:</b> <?=e($inv['period_label'])?> · <b>Total:</b> <?=money($inv['total'])?> · <b>Paid:</b> <?=money($inv['paid'])?> · <b>Balance:</b> <?=money($inv['total']-$inv['paid'])?></p>
</div>
<div class="grid two">
  <div class="card">
    <h2>Record payment</h2>
    <form method="post"><?=csrf_field()?><input type="hidden" name="invoice" value="<?=$invId?>">
      <label>Amount</label><input class="input" type="number" step="0.01" name="amount" required value="<?=e($inv['total']-$inv['paid'])?>">
      <label style="margin-top:10px">Method</label>
      <select name="method"><option>cash</option><option>upi</option><option>cheque</option><option>bank</option><option>card</option><option>other</option></select>
      <label style="margin-top:10px">Reference (UPI ref/cheque no.)</label><input class="input" name="reference">
      <label style="margin-top:10px">Note</label><input class="input" name="note">
      <div class="actions" style="margin-top:14px"><button class="btn">Save payment</button></div>
    </form>
  </div>
  <div class="card">
    <h2>Payments so far</h2>
    <table class="table"><thead><tr><th>Receipt</th><th>Date</th><th>Amount</th><th>Method</th><th></th></tr></thead><tbody>
    <?php foreach($pays as $p): ?>
      <tr><td><?=e($p['receipt_no'])?></td><td><?=e($p['paid_at'])?></td><td><?=money($p['amount'])?></td><td><?=e($p['method'])?></td>
      <td><a class="btn small" href="/admin/fees/receipt.php?receipt=<?=urlencode($p['receipt_no'])?>">Print</a></td></tr>
    <?php endforeach; ?>
    </tbody></table>
  </div>
</div>
<?php include __DIR__.'/../partials/foot.php'; ?>
