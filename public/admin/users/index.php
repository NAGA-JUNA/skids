<?php
require_once __DIR__ . '/../../includes/db.php';
auth_require_role(['admin']);
$page_title = 'Users';

if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_verify();
    $act = post('action');
    if ($act === 'create') {
        $u = trim((string)post('username'));
        $n = trim((string)post('name'));
        $e = trim((string)post('email'));
        $r = post('role','teacher');
        $p = (string)post('password','');
        if ($u && $n && strlen($p) >= 8 && in_array($r,['admin','teacher','parent'],true)) {
            try {
                db()->prepare('INSERT INTO users (username,name,email,password_hash,role,is_active) VALUES (?,?,?,?,?,1)')
                    ->execute([$u,$n,$e ?: null, password_hash($p,PASSWORD_BCRYPT), $r]);
                flash_set('success','User created.');
            } catch (Throwable $ex) { flash_set('error','Username/email already in use.'); }
        } else flash_set('error','Missing fields or password < 8 chars.');
    } elseif ($act === 'toggle') {
        db()->prepare('UPDATE users SET is_active = 1 - is_active WHERE id=?')->execute([(int)post('id')]);
        flash_set('success','Status updated.');
    } elseif ($act === 'reset') {
        $newp = bin2hex(random_bytes(4));
        db()->prepare('UPDATE users SET password_hash=? WHERE id=?')
            ->execute([password_hash($newp,PASSWORD_BCRYPT), (int)post('id')]);
        flash_set('success',"Password reset to: $newp (share securely)");
    }
    redirect('/admin/users/index.php');
}
$rows = db()->query('SELECT id,username,name,email,role,is_active,last_login_at FROM users ORDER BY id DESC')->fetchAll();
include __DIR__.'/../partials/head.php';
?>
<div class="card">
  <h2>Create user</h2>
  <form method="post" class="row" style="align-items:end">
    <?=csrf_field()?><input type="hidden" name="action" value="create">
    <div><label>Username</label><input class="input" name="username" required></div>
    <div><label>Name</label><input class="input" name="name" required></div>
    <div><label>Email</label><input class="input" name="email" type="email"></div>
    <div><label>Role</label>
      <select name="role"><option value="admin">Admin</option><option value="teacher" selected>Teacher</option><option value="parent">Parent</option></select>
    </div>
    <div><label>Password (min 8)</label><input class="input" name="password" type="password" required></div>
    <div><button class="btn">Create</button></div>
  </form>
</div>
<div class="card">
  <h2>All users</h2>
  <table class="table">
    <thead><tr><th>Username</th><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Last login</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?=e($r['username'])?></td><td><?=e($r['name'])?></td><td><?=e($r['email'])?></td>
        <td><span class="badge info"><?=e($r['role'])?></span></td>
        <td><?= $r['is_active'] ? '<span class="badge ok">Active</span>' : '<span class="badge err">Disabled</span>' ?></td>
        <td><?=e($r['last_login_at'] ?? '—')?></td>
        <td class="actions">
          <form method="post" style="display:inline"><?=csrf_field()?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?=$r['id']?>"><button class="btn small secondary">Toggle</button></form>
          <form method="post" style="display:inline" onsubmit="return confirm('Reset password?')"><?=csrf_field()?><input type="hidden" name="action" value="reset"><input type="hidden" name="id" value="<?=$r['id']?>"><button class="btn small danger">Reset pw</button></form>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php include __DIR__.'/../partials/foot.php'; ?>
