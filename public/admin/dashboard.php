<?php
require_once __DIR__ . '/../includes/db.php';
$U = auth_require();
$page_title = 'Dashboard';

$stats = [];
if ($U['role'] === 'admin') {
    $stats['students']   = (int)db()->query("SELECT COUNT(*) FROM students WHERE status='active'")->fetchColumn();
    $stats['classes']    = (int)db()->query('SELECT COUNT(*) FROM classes')->fetchColumn();
    $stats['enq_new']    = (int)db()->query("SELECT COUNT(*) FROM enquiries WHERE status='new'")->fetchColumn();
    $stats['dues']       = (float)db()->query("SELECT COALESCE(SUM(total-paid),0) FROM invoices WHERE status IN ('unpaid','partial')")->fetchColumn();
    $today = date('Y-m-d');
    $stats['att_pct'] = 0;
    $tot = (int)db()->query("SELECT COUNT(*) FROM students WHERE status='active'")->fetchColumn();
    if ($tot) {
        $st = db()->prepare("SELECT COUNT(*) FROM attendance WHERE date=? AND status='present'");
        $st->execute([$today]);
        $stats['att_pct'] = round(((int)$st->fetchColumn() / $tot) * 100);
    }
    // Enrollment trend (last 6 months)
    $trend = db()->query("SELECT DATE_FORMAT(created_at,'%Y-%m') m, COUNT(*) c FROM students WHERE created_at > (NOW() - INTERVAL 6 MONTH) GROUP BY m ORDER BY m")->fetchAll();
    // Fee collection (last 6 months)
    $fee = db()->query("SELECT DATE_FORMAT(paid_at,'%Y-%m') m, SUM(amount) s FROM payments WHERE paid_at > (NOW() - INTERVAL 6 MONTH) GROUP BY m ORDER BY m")->fetchAll();
    $enqFunnel = db()->query("SELECT status, COUNT(*) c FROM enquiries GROUP BY status")->fetchAll();
}
include __DIR__ . '/partials/head.php';
?>
<?php if ($U['role']==='admin'): ?>
  <div class="grid kpi">
    <div class="card"><div class="l">Active Students</div><div class="n"><?=$stats['students']?></div></div>
    <div class="card"><div class="l">Classes</div><div class="n"><?=$stats['classes']?></div></div>
    <div class="card"><div class="l">Today Attendance</div><div class="n"><?=$stats['att_pct']?>%</div></div>
    <div class="card"><div class="l">New Enquiries</div><div class="n"><?=$stats['enq_new']?></div></div>
    <div class="card"><div class="l">Fees Outstanding</div><div class="n"><?=money($stats['dues'])?></div></div>
  </div>
  <div class="grid two">
    <div class="card"><h2>Enrollment (6 mo)</h2><canvas id="c1" height="140"></canvas></div>
    <div class="card"><h2>Fee Collection (6 mo)</h2><canvas id="c2" height="140"></canvas></div>
  </div>
  <div class="card"><h2>Enquiry Funnel</h2><canvas id="c3" height="80"></canvas></div>
  <script>
  window.addEventListener('load', ()=>{
    const T = <?=json_encode($trend)?>, F = <?=json_encode($fee)?>, E = <?=json_encode($enqFunnel)?>;
    const opt = {responsive:true, plugins:{legend:{display:false}}, scales:{x:{ticks:{color:'#94a3b8'}},y:{ticks:{color:'#94a3b8'}}}};
    new Chart(c1,{type:'line',data:{labels:T.map(r=>r.m),datasets:[{data:T.map(r=>+r.c),borderColor:'#22d3ee',backgroundColor:'rgba(34,211,238,.2)',fill:true,tension:.3}]},options:opt});
    new Chart(c2,{type:'bar', data:{labels:F.map(r=>r.m),datasets:[{data:F.map(r=>+r.s),backgroundColor:'#a78bfa'}]},options:opt});
    new Chart(c3,{type:'bar', data:{labels:E.map(r=>r.status),datasets:[{data:E.map(r=>+r.c),backgroundColor:['#22d3ee','#a78bfa','#f59e0b','#10b981','#ef4444']}]},options:{...opt, indexAxis:'y'}});
  });
  </script>
<?php elseif ($U['role']==='teacher'): ?>
  <div class="card"><h2>Welcome, <?=e($U['name'])?></h2>
    <p>Quick actions:</p>
    <div class="actions">
      <a class="btn" href="/admin/attendance/mark.php">Mark today's attendance</a>
      <a class="btn secondary" href="/admin/students/index.php">View students</a>
    </div>
  </div>
<?php else: ?>
  <?php
  $kids = db()->prepare('SELECT s.* FROM students s JOIN parent_student ps ON ps.student_id=s.id WHERE ps.parent_user_id=?');
  $kids->execute([$U['id']]); $kids = $kids->fetchAll();
  ?>
  <div class="card"><h2>My Children</h2>
    <?php if(!$kids): ?><p>No students linked yet. Ask the school admin to link your account.</p>
    <?php else: ?>
      <table class="table"><thead><tr><th>Name</th><th>Admission No.</th><th>Class</th><th></th></tr></thead><tbody>
      <?php foreach ($kids as $k): ?>
        <tr><td><?=e($k['name'])?></td><td><?=e($k['admission_no'])?></td><td><?=e($k['section'])?></td>
        <td class="actions">
          <a class="btn small" href="/admin/attendance/my.php?student=<?=$k['id']?>">Attendance</a>
          <a class="btn small secondary" href="/admin/fees/my.php?student=<?=$k['id']?>">Fees</a>
        </td></tr>
      <?php endforeach; ?>
      </tbody></table>
    <?php endif; ?>
  </div>
<?php endif; ?>
<?php include __DIR__ . '/partials/foot.php'; ?>
