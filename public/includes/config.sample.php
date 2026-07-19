<?php
// Copy this file to config.php on the server and fill in real values.
// Never commit config.php.

return [
    'db' => [
        'host' => 'localhost',
        'name' => 'your_db_name',
        'user' => 'your_db_user',
        'pass' => 'your_db_password',
        'charset' => 'utf8mb4',
    ],
    'app' => [
        'name'       => 'Srushti Future Kids',
        'base_url'   => 'https://srushtifuturekids.com',
        'timezone'   => 'Asia/Kolkata',
        'env'        => 'production', // 'production' | 'development'
        'session_name' => 'sfk_sid',
    ],
    'mail' => [
        // Optional SMTP - leave enabled=false to skip
        'enabled'    => false,
        'host'       => 'smtp.hostinger.com',
        'port'       => 587,
        'username'   => '',
        'password'   => '',
        'from_email' => 'no-reply@srushtifuturekids.com',
        'from_name'  => 'Srushti Future Kids',
    ],
];
