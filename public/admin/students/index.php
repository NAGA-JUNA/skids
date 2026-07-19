<?php
require_once __DIR__ . '/../../includes/db.php';
$U = auth_require_role(['admin','teacher']);
$page_title = 'Students';

$q       = trim((string)get('q',''));
$classId = (int)get('class_id',0);
$page    = (int)get('page',1);
$per     = 20;

$where = ["s.status <> 'inactive'"]; $args = [];
if ($q) { $where[] = "(s.name LIKE ? OR s.admission_no LIKE ?)"; $args[]="%$q%"; $args[]="%$q%"; }
if ($classId) { $where[] = 's.class_id=?'; $args[] = $classId; }
$w = implode(' AND ', $where);

$tot = db()->prepare("SELECT COUNT(*) FROM students s WHERE $w"); $tot->execute($args); $tot = (int)$tot->fetchColumn();
$pg = paginate($tot, $per, $page);

$st = db()->prepare("SELECT s.*, c.name cname, c.section csec FROM students s LEFT JOIN classes c ON c.id=s.class_id WHERE $w ORDER BY s.id DESC LIMIT {$pg['per']} OFFSET {$pg['offset']}");
$st->execute($args); $rows = $st->fetchAll();

$classes = db()->query('SELECT id,name,section FROM classes ORDER BY name,section')->fetchAll();
include __DIR__.'/../partials/head.php'; ?>
<div class="card">
  <form method="get" class="row" style="align-items:end;margin:0">
    <div><label>Search</label><input class="input" name="q" value="<?=e($q)?>" placeholder="Name or admission no."></div>
    <div><label>Class</label>
      <select name="class_id"><option value="0">All</option>
        <?php foreach($classes as $c): ?><option value="<?=$c['id']?>" <?=$classId==$c['id']?'selected':''?>><?=e($c['name'].' '.$c['section'])?></option><?php endforeach; ?>
      </select>
    </div>
    <div><button class="btn">Filter</button></div>
    <?php if($U['role']==='admin'): ?>
    <div style="text-align:right"><a class="btn secondary" href="/admin/students/create.php">+ Add student</a>
      <a class="btn secondary" href="/admin/students/import.php">CSV Import</a></div>
    <?php endif; ?>
  </form>
</div>
<div class="card">
  <h2><?=$tot?> student(s)</h2>
  <table class="table"><thead><tr><th>Adm.No</th><th>Name</th><th>Class</th><th>Phone</th><th>Status</th><th></th></tr></thead><tbody>
  <?php foreach($rows as $r): ?>
    <tr>
      <td><?=e($r['admission_no'])?></td>
      <td><?=e($r['name'])?></td>
      <td><?=e(trim(($r['cname']??'').' '.($r['csec']??'—')))?></td>
      <td><?=e($r['phone'])?></td>
      <td><span class="badge <?=$r['status']==='active'?'ok':'warn'?>"><?=e($r['status'])?></span></td>
      <td class="actions">
        <a class="btn small" href="/admin/students/view.php?id=<?=$r['id']?>">View</a>
        <?php if($U['role']==='admin'): ?><a class="btn small secondary" href="/admin/students/edit.php?id=<?=$r['id']?>">Edit</a><?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody></table>
  <div class="pagination">
    <?php for($i=1;$i<=$pg['pages'];$i++): ?>
      <?php if($i==$pg['page']): ?><span class="cur"><?=$i?></span>
      <?php else: ?><a href="?<?=http_build_query(array_merge($_GET,['page'=>$i]))?>"><?=$i?></a><?php endif; ?>
    <?php endfor; ?>
  </div>
</div>
<?php include __DIR__.'/../partials/foot.php'; ?>
