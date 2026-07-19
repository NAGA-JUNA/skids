<?php
require_once __DIR__ . '/../../includes/db.php';
auth_require_role(['admin']);
$page_title = 'Classes';

if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_verify();
    $act = post('action');
    if ($act === 'create') {
        db()->prepare('INSERT IGNORE INTO classes (name,section,teacher_id) VALUES (?,?,?)')
            ->execute([trim((string)post('name')), trim((string)post('section')) ?: null, (int)post('teacher_id') ?: null]);
        flash_set('success','Class saved.');
    } elseif ($act === 'delete') {
        db()->prepare('DELETE FROM classes WHERE id=?')->execute([(int)post('id')]);
        flash_set('success','Deleted.');
    }
    redirect('/admin/classes/index.php');
}
$rows = db()->query('SELECT c.*, u.name teacher FROM classes c LEFT JOIN users u ON u.id=c.teacher_id ORDER BY c.name,c.section')->fetchAll();
$teachers = db()->query("SELECT id,name FROM users WHERE role='teacher' AND is_active=1 ORDER BY name")->fetchAll();
include __DIR__.'/../partials/head.php'; ?>
<div class="card">
  <h2>Add class</h2>
  <form method="post" class="row" style="align-items:end">
    <?=csrf_field()?><input type="hidden" name="action" value="create">
    <div><label>Name</label><input class="input" name="name" required placeholder="Grade 1"></div>
    <div><label>Section</label><input class="input" name="section" placeholder="A"></div>
    <div><label>Class teacher</label>
      <select name="teacher_id"><option value="">—</option>
        <?php foreach($teachers as $t): ?><option value="<?=$t['id']?>"><?=e($t['name'])?></option><?php endforeach; ?>
      </select>
    </div>
    <div><button class="btn">Add</button></div>
  </form>
</div>
<div class="card"><h2>All classes</h2>
  <table class="table"><thead><tr><th>Class</th><th>Section</th><th>Teacher</th><th>Students</th><th></th></tr></thead><tbody>
  <?php foreach($rows as $r):
    $cnt = db()->prepare("SELECT COUNT(*) FROM students WHERE class_id=? AND status='active'");
    $cnt->execute([$r['id']]); $cnt = (int)$cnt->fetchColumn();
  ?>
    <tr><td><?=e($r['name'])?></td><td><?=e($r['section'])?></td><td><?=e($r['teacher'] ?? '—')?></td><td><?=$cnt?></td>
    <td class="actions">
      <form method="post" onsubmit="return confirm('Delete class?')"><?=csrf_field()?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=$r['id']?>"><button class="btn small danger">Delete</button></form>
    </td></tr>
  <?php endforeach; ?>
  </tbody></table>
</div>
<?php include __DIR__.'/../partials/foot.php'; ?>
