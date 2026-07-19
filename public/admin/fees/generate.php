<?php
require_once __DIR__ . '/../../includes/db.php';
auth_require_role(['admin']);
$page_title = 'Generate Invoices';

if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_verify();
    $ay      = (int)post('ay');
    $classId = (int)post('class_id');
    $period  = trim((string)post('period_label'));
    $due     = post('due_date') ?: null;
    if (!$ay || !$classId || !$period) { flash_set('error','Missing fields'); redirect('/admin/fees/generate.php'); }

    $students = db()->prepare("SELECT id FROM students WHERE class_id=? AND status='active'");
    $students->execute([$classId]); $students = $students->fetchAll();

    $fs = db()->prepare('SELECT * FROM fee_structures WHERE academic_year_id=? AND class_id=?');
    $fs->execute([$ay,$classId]); $fs = $fs->fetchAll();
    if (!$fs) { flash_set('error','No fee structure defined for this class/AY.'); redirect('/admin/fees/generate.php'); }
    $total = array_sum(array_column($fs,'amount'));

    $created = 0;
    $pdo = db(); $pdo->beginTransaction();
    try {
        $insInv = $pdo->prepare('INSERT IGNORE INTO invoices (student_id,academic_year_id,period_label,total,due_date,status) VALUES (?,?,?,?,?,\'unpaid\')');
        $insItem = $pdo->prepare('INSERT INTO invoice_items (invoice_id,fee_head_id,amount) VALUES (?,?,?)');
        foreach ($students as $s) {
            $insInv->execute([$s['id'],$ay,$period,$total,$due]);
            $invId = (int)$pdo->lastInsertId();
            if ($invId) {
                foreach ($fs as $f) $insItem->execute([$invId,$f['fee_head_id'],$f['amount']]);
                $created++;
            }
        }
        $pdo->commit();
        log_activity($_SESSION['uid'],'invoices_generate',"$classId/$period/$created");
        flash_set('success',"Generated $created invoices.");
    } catch (Throwable $e) { $pdo->rollBack(); flash_set('error','Failed: '.$e->getMessage()); }
    redirect('/admin/fees/invoices.php');
}
$ays = db()->query('SELECT * FROM academic_years ORDER BY id DESC')->fetchAll();
$classes = db()->query('SELECT id,name,section FROM classes ORDER BY name,section')->fetchAll();
include __DIR__.'/../partials/head.php'; ?>
<div class="card" style="max-width:600px">
  <h2>Generate invoices</h2>
  <form method="post">
    <?=csrf_field()?>
    <label>Academic Year</label><select name="ay"><?php foreach($ays as $a): ?><option value="<?=$a['id']?>" <?=$a['is_current']?'selected':''?>><?=e($a['label'])?></option><?php endforeach; ?></select>
    <label style="margin-top:10px">Class</label><select name="class_id"><?php foreach($classes as $c): ?><option value="<?=$c['id']?>"><?=e($c['name'].' '.$c['section'])?></option><?php endforeach; ?></select>
    <label style="margin-top:10px">Period label</label><input class="input" name="period_label" placeholder="e.g. 2026-04 or Term-1" required>
    <label style="margin-top:10px">Due date</label><input class="input" type="date" name="due_date">
    <div class="actions" style="margin-top:14px"><button class="btn">Generate</button></div>
  </form>
</div>
<?php include __DIR__.'/../partials/foot.php'; ?>
