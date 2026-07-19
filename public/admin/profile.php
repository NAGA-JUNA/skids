<?php
require_once __DIR__ . '/../includes/db.php';
$U = auth_require();
$page_title = 'My Profile';
$msg = '';

if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_verify();
    $name  = trim((string)post('name',''));
    $email = trim((string)post('email',''));
    $pw    = (string)post('new_password','');
    $cur   = (string)post('current_password','');

    $st = db()->prepare('SELECT password_hash FROM users WHERE id=?');
    $st->execute([$U['id']]);
    $hash = $st->fetchColumn();
    if (!password_verify($cur, $hash)) {
        flash_set('error','Current password is wrong.');
    } else {
        if ($pw !== '' && strlen($pw) < 8) {
            flash_set('error','New password must be at least 8 characters.');
        } else {
            $params = [$name, $email, $U['id']];
            $sql = 'UPDATE users SET name=?, email=?';
            if ($pw !== '') { $sql .= ', password_hash=?'; array_splice($params,2,0,[password_hash($pw,PASSWORD_BCRYPT)]); }
            $sql .= ' WHERE id=?';
            db()->prepare($sql)->execute($params);
            log_activity($U['id'],'profile_update');
            flash_set('success','Profile updated.');
        }
    }
    redirect('/admin/profile.php');
}
include __DIR__.'/partials/head.php';
?>
<div class="card" style="max-width:520px">
  <h2>Update profile</h2>
  <form method="post">
    <?=csrf_field()?>
    <label>Name</label><input class="input" name="name" value="<?=e($U['name'])?>" required>
    <label style="margin-top:10px">Email</label><input class="input" name="email" type="email" value="<?=e($U['email'])?>">
    <hr style="border-color:var(--border);margin:16px 0">
    <label>Current password</label><input class="input" name="current_password" type="password" required>
    <label style="margin-top:10px">New password (leave blank to keep)</label><input class="input" name="new_password" type="password">
    <div class="actions" style="margin-top:14px"><button class="btn">Save</button></div>
  </form>
</div>
<?php include __DIR__.'/partials/foot.php'; ?>
