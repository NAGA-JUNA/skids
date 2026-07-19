<?php
require_once __DIR__ . '/../../includes/db.php';
$U = auth_require_role(['admin']);
$id = (int)get('id',0);
$st = db()->prepare('SELECT * FROM enquiries WHERE id=?'); $st->execute([$id]); $en = $st->fetch();
if (!$en) { http_response_code(404); exit('Not found'); }
$page_title = 'Enquiry #'.$id;

if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_verify();
    $note = trim((string)post('note'));
    if ($note !== '') {
        db()->prepare('INSERT INTO enquiry_notes (enquiry_id,user_id,note) VALUES (?,?,?)')->execute([$id,$U['id'],$note]);
        flash_set('success','Note added.');
    }
    redirect('/admin/enquiries/view.php?id='.$id);
}
$notes = db()->prepare('SELECT en.*, u.name uname FROM enquiry_notes en LEFT JOIN users u ON u.id=en.user_id WHERE enquiry_id=? ORDER BY id DESC');
$notes->execute([$id]);
include __DIR__.'/../partials/head.php'; ?>
<div class="grid two">
  <div class="card">
    <h2><?=e($en['parent_name'])?> · Child: <?=e($en['child_name'])?></h2>
    <p><b>Phone:</b> <?=e($en['phone'])?><br><b>Email:</b> <?=e($en['email'])?><br>
    <b>Grade:</b> <?=e($en['grade'])?><br><b>Source:</b> <?=e($en['source'])?><br>
    <b>Status:</b> <span class="badge info"><?=e($en['status'])?></span><br>
    <b>Received:</b> <?=e($en['created_at'])?></p>
    <p><b>Message:</b><br><?=nl2br(e($en['message']))?></p>
  </div>
  <div class="card">
    <h2>Follow-up notes</h2>
    <form method="post" style="margin-bottom:10px">
      <?=csrf_field()?>
      <textarea class="input" name="note" rows="3" placeholder="Add a follow-up note..."></textarea>
      <div class="actions" style="margin-top:8px"><button class="btn small">Add</button></div>
    </form>
    <?php foreach($notes as $n): ?>
      <div style="border-top:1px solid var(--border);padding:8px 0">
        <small style="color:var(--mute)"><?=e($n['created_at'])?> · <?=e($n['uname']??'system')?></small>
        <div><?=nl2br(e($n['note']))?></div>
      </div>
    <?php endforeach; ?>
  </div>
</div>
<?php include __DIR__.'/../partials/foot.php'; ?>
