<?php
require_once __DIR__ . '/../../includes/db.php';
auth_require_role(['admin']);
$page_title = 'Enquiries';

if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_verify();
    $act = post('action');
    if ($act === 'status') {
        db()->prepare('UPDATE enquiries SET status=? WHERE id=?')->execute([post('status'),(int)post('id')]);
        flash_set('success','Status updated.');
    } elseif ($act === 'delete') {
        db()->prepare('DELETE FROM enquiries WHERE id=?')->execute([(int)post('id')]);
        flash_set('success','Deleted.');
    }
    redirect('/admin/enquiries/index.php');
}
$status = get('status','');
$w = $status ? 'WHERE status=?' : '';
$args = $status ? [$status] : [];
$st = db()->prepare("SELECT * FROM enquiries $w ORDER BY id DESC LIMIT 200"); $st->execute($args);
$rows = $st->fetchAll();
$counts = db()->query('SELECT status, COUNT(*) c FROM enquiries GROUP BY status')->fetchAll();
$countMap = []; foreach($counts as $c) $countMap[$c['status']] = $c['c'];
include __DIR__.'/../partials/head.php'; ?>
<div class="card">
  <div class="actions">
    <?php foreach(['','new','contacted','visited','admitted','lost'] as $st): $label = $st ?: 'all'; ?>
      <a class="btn small <?=$status===$st?'':'secondary'?>" href="?status=<?=$st?>"><?=$label?> <?php if($st): ?>(<?=$countMap[$st]??0?>)<?php endif; ?></a>
    <?php endforeach; ?>
  </div>
</div>
<div class="card"><h2><?=count($rows)?> enquiry(s)</h2>
  <table class="table"><thead><tr><th>Date</th><th>Parent</th><th>Child</th><th>Phone</th><th>Grade</th><th>Status</th><th></th></tr></thead><tbody>
  <?php foreach($rows as $r): ?>
    <tr>
      <td><?=e(substr($r['created_at'],0,10))?></td>
      <td><?=e($r['parent_name'])?><br><small><?=e($r['email'])?></small></td>
      <td><?=e($r['child_name'])?></td>
      <td><?=e($r['phone'])?></td>
      <td><?=e($r['grade'])?></td>
      <td>
        <form method="post" style="display:inline"><?=csrf_field()?><input type="hidden" name="action" value="status"><input type="hidden" name="id" value="<?=$r['id']?>">
          <select name="status" onchange="this.form.submit()">
            <?php foreach(['new','contacted','visited','admitted','lost'] as $o): ?><option value="<?=$o?>" <?=$r['status']===$o?'selected':''?>><?=$o?></option><?php endforeach; ?>
          </select>
        </form>
      </td>
      <td class="actions">
        <a class="btn small" href="/admin/enquiries/view.php?id=<?=$r['id']?>">Open</a>
        <form method="post" onsubmit="return confirm('Delete?')" style="display:inline"><?=csrf_field()?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=$r['id']?>"><button class="btn small danger">Del</button></form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody></table>
</div>
<?php include __DIR__.'/../partials/foot.php'; ?>
