<?php
require_once __DIR__ . '/../../includes/db.php';
auth_require_role(['admin']);
$page_title = 'Activity Log';
$rows = db()->query('SELECT a.*, u.name uname FROM activity_logs a LEFT JOIN users u ON u.id=a.user_id ORDER BY a.id DESC LIMIT 300')->fetchAll();
include __DIR__.'/../partials/head.php'; ?>
<div class="card">
  <h2>Recent activity</h2>
  <table class="table"><thead><tr><th>When</th><th>User</th><th>Action</th><th>Detail</th><th>IP</th></tr></thead><tbody>
  <?php foreach($rows as $r): ?>
    <tr><td><?=e($r['created_at'])?></td><td><?=e($r['uname']??'—')?></td><td><span class="badge info"><?=e($r['action'])?></span></td>
      <td><?=e($r['detail'])?></td><td><?=e($r['ip_address'])?></td></tr>
  <?php endforeach; ?>
  </tbody></table>
</div>
<?php include __DIR__.'/../partials/foot.php'; ?>
