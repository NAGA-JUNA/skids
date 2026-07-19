<?php
require_once __DIR__ . '/../../includes/db.php';
auth_require_role(['admin']);
$page_title = 'Add Student';

$id = (int)get('id', post('id', 0));
$s  = ['admission_no'=>'','name'=>'','dob'=>'','gender'=>'male','class_id'=>'','section'=>'','address'=>'','phone'=>'','status'=>'active','photo'=>null];
if ($id) {
    $st = db()->prepare('SELECT * FROM students WHERE id=?'); $st->execute([$id]);
    $s = $st->fetch() ?: $s;
    $page_title = 'Edit Student';
}

if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_verify();
    $data = [
        'admission_no' => trim((string)post('admission_no')),
        'name'         => trim((string)post('name')),
        'dob'          => post('dob') ?: null,
        'gender'       => post('gender','male'),
        'class_id'     => (int)post('class_id') ?: null,
        'section'      => trim((string)post('section')) ?: null,
        'address'      => trim((string)post('address')) ?: null,
        'phone'        => trim((string)post('phone')) ?: null,
        'status'       => post('status','active'),
    ];
    // photo upload
    if (!empty($_FILES['photo']['tmp_name']) && is_uploaded_file($_FILES['photo']['tmp_name'])) {
        $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
        if (in_array($ext,['jpg','jpeg','png','webp'],true) && $_FILES['photo']['size'] < 2*1024*1024) {
            $fn = 'stu_'.time().'_'.bin2hex(random_bytes(3)).'.'.$ext;
            $dest = __DIR__.'/../../assets/uploads/'.$fn;
            if (@move_uploaded_file($_FILES['photo']['tmp_name'], $dest)) $data['photo'] = '/assets/uploads/'.$fn;
        }
    }
    try {
        if ($id) {
            $set = []; $args = [];
            foreach ($data as $k=>$v) if ($k!=='photo' || $v!==null) { $set[]="$k=?"; $args[]=$v; }
            $args[] = $id;
            db()->prepare('UPDATE students SET '.implode(',',$set).' WHERE id=?')->execute($args);
            log_activity($_SESSION['uid'],'student_update',(string)$id);
            flash_set('success','Student updated.');
        } else {
            $cols = array_keys($data); $ph = rtrim(str_repeat('?,',count($cols)),',');
            db()->prepare('INSERT INTO students ('.implode(',',$cols).') VALUES ('.$ph.')')->execute(array_values($data));
            $id = (int)db()->lastInsertId();
            log_activity($_SESSION['uid'],'student_create',(string)$id);
            flash_set('success','Student added.');
        }
        redirect('/admin/students/view.php?id='.$id);
    } catch (Throwable $ex) { flash_set('error','Save failed: '.$ex->getMessage()); }
}
$classes = db()->query('SELECT id,name,section FROM classes ORDER BY name,section')->fetchAll();
include __DIR__.'/../partials/head.php'; ?>
<div class="card">
  <h2><?= $id ? 'Edit' : 'Add' ?> student</h2>
  <form method="post" enctype="multipart/form-data">
    <?=csrf_field()?><?php if($id):?><input type="hidden" name="id" value="<?=$id?>"><?php endif; ?>
    <div class="row">
      <div><label>Admission No.</label><input class="input" name="admission_no" required value="<?=e($s['admission_no'])?>"></div>
      <div><label>Name</label><input class="input" name="name" required value="<?=e($s['name'])?>"></div>
      <div><label>DOB</label><input class="input" name="dob" type="date" value="<?=e($s['dob'])?>"></div>
      <div><label>Gender</label>
        <select name="gender"><?php foreach(['male','female','other'] as $g): ?><option <?=$s['gender']===$g?'selected':''?>><?=$g?></option><?php endforeach; ?></select>
      </div>
      <div><label>Class</label>
        <select name="class_id"><option value="">—</option>
        <?php foreach($classes as $c): ?><option value="<?=$c['id']?>" <?=$s['class_id']==$c['id']?'selected':''?>><?=e($c['name'].' '.$c['section'])?></option><?php endforeach; ?>
        </select>
      </div>
      <div><label>Section</label><input class="input" name="section" value="<?=e($s['section'])?>"></div>
      <div><label>Phone</label><input class="input" name="phone" value="<?=e($s['phone'])?>"></div>
      <div><label>Status</label>
        <select name="status"><?php foreach(['active','inactive','alumni'] as $g): ?><option <?=$s['status']===$g?'selected':''?>><?=$g?></option><?php endforeach; ?></select>
      </div>
    </div>
    <label>Address</label><textarea class="input" name="address" rows="2"><?=e($s['address'])?></textarea>
    <label style="margin-top:10px">Photo (jpg/png/webp, ≤2 MB)</label><input type="file" name="photo" accept="image/*">
    <?php if(!empty($s['photo'])): ?><div style="margin-top:8px"><img src="<?=e($s['photo'])?>" style="height:60px;border-radius:6px"></div><?php endif; ?>
    <div class="actions" style="margin-top:14px"><button class="btn">Save</button><a class="btn secondary" href="/admin/students/index.php">Cancel</a></div>
  </form>
</div>
<?php include __DIR__.'/../partials/foot.php'; ?>
