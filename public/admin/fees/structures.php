<?php
require_once __DIR__ . '/../../includes/db.php';
auth_require_role(['admin']);
$page_title = 'Fee Structures';

if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_verify();
    $act = post('action');
    if ($act === 'save') {
        db()->prepare('INSERT INTO fee_structures (academic_year_id,class_id,fee_head_id,amount,term) VALUES (?,?,?,?,?)
                       ON DUPLICATE KEY UPDATE amount=VALUES(amount)')
            ->execute([(int)post('ay'),(int)post('class_id'),(int)post('fee_head_id'),(float)post('amount'),post('term')]);
        flash_set('success','Saved.');
    } elseif ($act === 'delete') {
        db()->prepare('DELETE FROM fee_structures WHERE id=?')->execute([(int)post('id')]);
        flash_set('success','Deleted.');
    }
    redirect('/admin/fees/structures.php');
}
$ays = db()->query('SELECT * FROM academic_years ORDER BY id DESC')->fetchAll();
$classes = db()->query('SELECT id,name,section FROM classes ORDER BY name,section')->fetchAll();
$heads = db()->query('SELECT id,name FROM fee_heads WHERE is_active=1 ORDER BY name')->fetchAll();
$rows = db()->query('SELECT fs.*, c.name cname, c.section csec, h.name hname, ay.label aylabel
  FROM fee_structures fs JOIN classes c ON c.id=fs.class_id JOIN fee_heads h ON h.id=fs.fee_head_id JOIN academic_years ay ON ay.id=fs.academic_year_id
  ORDER BY ay.label DESC, c.name, h.name')->fetchAll();
include __DIR__.'/../partials/head.php'; ?>
<div class="card">
  <h2>Add / update fee</h2>
  <form method="post" class="row" style="align-items:end">
    <?=csrf_field()?><input type="hidden" name="action" value="save">
    <div><label>Academic Year</label><select name="ay" required><?php foreach($ays as $a): ?><option value="<?=$a['id']?>" <?=$a['is_current']?'selected':''?>><?=e($a['label'])?></option><?php endforeach; ?></select></div>
    <div><label>Class</label><select name="class_id" required><?php foreach($classes as $c): ?><option value="<?=$c['id']?>"><?=e($c['name'].' '.$c['section'])?></option><?php endforeach; ?></select></div>
    <div><label>Fee head</label><select name="fee_head_id" required><?php foreach($heads as $h): ?><option value="<?=$h['id']?>"><?=e($h['name'])?></option><?php endforeach; ?></select></div>
    <div><label>Term</label><select name="term"><option>monthly</option><option>quarterly</option><option>yearly</option><option>one_time</option></select></div>
    <div><label>Amount</label><input class="input" name="amount" type="number" step="0.01" required></div>
    <div><button class="btn">Save</button></div>
  </form>
</div>
<div class="card"><h2>All fee structures</h2>
  <table class="table"><thead><tr><th>AY</th><th>Class</th><th>Head</th><th>Term</th><th>Amount</th><th></th></tr></thead><tbody>
  <?php foreach($rows as $r): ?>
    <tr><td><?=e($r['aylabel'])?></td><td><?=e($r['cname'].' '.$r['csec'])?></td><td><?=e($r['hname'])?></td><td><?=e($r['term'])?></td><td><?=money($r['amount'])?></td>
    <td class="actions"><form method="post" onsubmit="return confirm('Delete?')"><?=csrf_field()?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=$r['id']?>"><button class="btn small danger">Delete</button></form></td></tr>
  <?php endforeach; ?>
  </tbody></table>
</div>
<?php include __DIR__.'/../partials/foot.php'; ?>
