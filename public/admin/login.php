<?php
require_once __DIR__ . '/../includes/db.php';
if (current_user()) redirect('/admin/dashboard.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    [$ok, $msg] = auth_login(trim((string)post('username','')), (string)post('password',''));
    if ($ok) {
        $r = get('redirect');
        redirect($r && str_starts_with($r,'/') ? $r : '/admin/dashboard.php');
    }
    $error = $msg;
}
?><!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Sign in · <?=e(setting('school_name','Admin'))?></title>
<link rel="stylesheet" href="assets/admin.css">
</head><body class="auth">
<form class="box" method="post" autocomplete="off">
  <h1>Sign in</h1>
  <p><?=e(setting('school_name','Srushti Future Kids'))?> · Admin</p>
  <?php if ($error): ?><div class="flash error"><?=e($error)?></div><?php endif; ?>
  <?=csrf_field()?>
  <div style="margin-bottom:10px">
    <label>Username or Email</label>
    <input class="input" name="username" required autofocus value="<?=e(post('username',''))?>">
  </div>
  <div style="margin-bottom:14px">
    <label>Password</label>
    <input class="input" name="password" type="password" required>
  </div>
  <button class="btn" style="width:100%">Sign in</button>
  <p style="margin-top:14px;font-size:12px">Default: <code>superadmin</code> / <code>ChangeMe@123</code></p>
</form></body></html>
