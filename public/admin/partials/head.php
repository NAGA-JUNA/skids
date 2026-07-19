<?php
require_once __DIR__ . '/../../includes/db.php';
$U = current_user();
$page_title = $page_title ?? 'Admin';
?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=e($page_title)?> · <?=e(setting('school_name','Admin'))?></title>
<link rel="stylesheet" href="<?= parse_url($CONFIG['app']['base_url'], PHP_URL_PATH) ?>/admin/assets/admin.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js" defer></script>
</head>
<body class="app">
<?php if ($U): ?>
<aside class="sidebar">
  <div class="brand"><span>SFK</span> Admin</div>
  <nav>
    <a href="<?= parse_url($CONFIG['app']['base_url'], PHP_URL_PATH) ?>/admin/dashboard.php">🏠 Dashboard</a>
    <?php if ($U['role']==='admin'): ?>
      <a href="<?= parse_url($CONFIG['app']['base_url'], PHP_URL_PATH) ?>/admin/students/index.php">🎒 Students</a>
      <a href="<?= parse_url($CONFIG['app']['base_url'], PHP_URL_PATH) ?>/admin/classes/index.php">🏫 Classes</a>
      <a href="<?= parse_url($CONFIG['app']['base_url'], PHP_URL_PATH) ?>/admin/attendance/mark.php">📋 Attendance</a>
      <a href="<?= parse_url($CONFIG['app']['base_url'], PHP_URL_PATH) ?>/admin/fees/invoices.php">💳 Fees</a>
      <a href="<?= parse_url($CONFIG['app']['base_url'], PHP_URL_PATH) ?>/admin/enquiries/index.php">📞 Enquiries</a>
      <a href="<?= parse_url($CONFIG['app']['base_url'], PHP_URL_PATH) ?>/admin/users/index.php">👤 Users</a>
      <a href="<?= parse_url($CONFIG['app']['base_url'], PHP_URL_PATH) ?>/admin/settings/school.php">⚙️ Settings</a>
      <a href="<?= parse_url($CONFIG['app']['base_url'], PHP_URL_PATH) ?>/admin/reports/activity-log.php">📜 Activity Log</a>
    <?php elseif ($U['role']==='teacher'): ?>
      <a href="<?= parse_url($CONFIG['app']['base_url'], PHP_URL_PATH) ?>/admin/attendance/mark.php">📋 Mark Attendance</a>
      <a href="<?= parse_url($CONFIG['app']['base_url'], PHP_URL_PATH) ?>/admin/students/index.php">🎒 Students</a>
      <a href="<?= parse_url($CONFIG['app']['base_url'], PHP_URL_PATH) ?>/admin/attendance/report.php">📊 Reports</a>
    <?php else: ?>
      <a href="<?= parse_url($CONFIG['app']['base_url'], PHP_URL_PATH) ?>/admin/attendance/my.php">📅 My Child · Attendance</a>
      <a href="<?= parse_url($CONFIG['app']['base_url'], PHP_URL_PATH) ?>/admin/fees/my.php">💳 My Child · Fees</a>
    <?php endif; ?>
    <a href="<?= parse_url($CONFIG['app']['base_url'], PHP_URL_PATH) ?>/admin/profile.php">🔐 Profile</a>
    <a href="<?= parse_url($CONFIG['app']['base_url'], PHP_URL_PATH) ?>/admin/logout.php">↩ Logout</a>
  </nav>
</aside>
<?php endif; ?>
<main class="content">
  <header class="topbar">
    <div><strong><?=e($page_title)?></strong></div>
    <div class="who">
      <?php if ($U): ?><?=e($U['name'])?> <span class="pill"><?=e($U['role'])?></span><?php endif; ?>
    </div>
  </header>
  <?php foreach (flash_all() as $f): ?>
    <div class="flash <?=e($f['type'])?>"><?=e($f['msg'])?></div>
  <?php endforeach; ?>
  <section class="wrap">
