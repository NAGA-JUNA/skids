<?php
require_once __DIR__ . '/../../includes/db.php';
auth_require_role(['admin']);
$page_title = 'CSV Import Students';
$report = null;

if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_verify();
    if (!empty($_FILES['csv']['tmp_name']) && is_uploaded_file($_FILES['csv']['tmp_name'])) {
        $fh = fopen($_FILES['csv']['tmp_name'],'r');
        $head = array_map('trim', fgetcsv($fh) ?: []);
        $req  = ['admission_no','name'];
        $miss = array_diff($req, $head);
        if ($miss) { flash_set('error','Missing columns: '.implode(',',$miss)); redirect('/admin/students/import.php'); }
        $ok=0;$fail=0;$errs=[];
        while (($row = fgetcsv($fh)) !== false) {
            $r = array_combine($head, array_pad($row, count($head), null));
            try {
                db()->prepare('INSERT INTO students (admission_no,name,dob,gender,section,phone,address) VALUES (?,?,?,?,?,?,?)')
                    ->execute([
                        $r['admission_no'] ?? null, $r['name'] ?? null,
                        !empty($r['dob'])?date('Y-m-d',strtotime($r['dob'])):null,
                        $r['gender'] ?? null, $r['section'] ?? null,
                        $r['phone'] ?? null, $r['address'] ?? null,
                    ]);
                $ok++;
            } catch (Throwable $e) { $fail++; $errs[]=$r['admission_no'].': '.$e->getMessage(); }
        }
        fclose($fh);
        $report = ['ok'=>$ok,'fail'=>$fail,'errs'=>$errs];
    }
}
include __DIR__.'/../partials/head.php'; ?>
<div class="card">
  <h2>CSV Import</h2>
  <p>Required columns: <code>admission_no,name</code>. Optional: <code>dob,gender,section,phone,address</code>. First row is header.</p>
  <form method="post" enctype="multipart/form-data">
    <?=csrf_field()?>
    <input type="file" name="csv" accept=".csv" required>
    <button class="btn">Import</button>
  </form>
  <?php if($report): ?>
    <p style="margin-top:14px">Imported: <b><?=$report['ok']?></b> · Failed: <b><?=$report['fail']?></b></p>
    <?php if($report['errs']): ?><pre style="white-space:pre-wrap;color:#fecaca"><?=e(implode("\n",$report['errs']))?></pre><?php endif; ?>
  <?php endif; ?>
</div>
<?php include __DIR__.'/../partials/foot.php'; ?>
