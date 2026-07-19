<?php
require_once __DIR__ . '/../includes/db.php';
auth_logout();
redirect('/admin/login.php');
