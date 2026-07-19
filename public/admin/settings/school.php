<?php
require_once __DIR__ . '/../../includes/db.php';
auth_require_role(['admin']);
$page_title = 'School Settings';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_verify();
    $upd = db()->prepare('INSERT INTO settings (k,v) VALUES (?,?) ON DUPLICATE KEY UPDATE v=VALUES(v)');
    foreach (['school_name','school_address','school_phone','school_email','receipt_prefix'] as $k) {
        $upd->execute([$k, (string)post($k,'')]);
    }
    flash_set('success','Settings saved.');
    redirect('/admin/settings/school.php');
}
include __DIR__.'/../partials/head.php'; ?>
<div class="card" style="max-width:600px">
  <h2>School profile</h2>
  <form method="post"><?=csrf_field()?>
    <label>School name</label><input class="input" name="school_name" value="<?=e(setting('school_name'))?>">
    <label style="margin-top:10px">Address</label><textarea class="input" name="school_address" rows="2"><?=e(setting('school_address'))?></textarea>
    <label style="margin-top:10px">Phone</label><input class="input" name="school_phone" value="<?=e(setting('school_phone'))?>">
    <label style="margin-top:10px">Email</label><input class="input" name="school_email" value="<?=e(setting('school_email'))?>">
    <label style="margin-top:10px">Receipt prefix</label><input class="input" name="receipt_prefix" value="<?=e(setting('receipt_prefix','SFK'))?>">
    <div class="actions" style="margin-top:14px"><button class="btn">Save</button></div>
  </form>
</div>
<?php include __DIR__.'/../partials/foot.php'; ?>
