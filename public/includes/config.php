<?php
// config.php generated for XAMPP local environment
return [
    'db' => [
        'host' => 'localhost',
        'name' => 'srushti_preschool',
        'user' => 'root',
        'pass' => '',
        'charset' => 'utf8mb4',
    ],
    'app' => [
        'name'       => 'Srushti Future Kids',
        'base_url'   => 'http://localhost/Srushti/public', // Using XAMPP local server
        'timezone'   => 'Asia/Kolkata',
        'env'        => 'development', // Set to development for local testing
        'session_name' => 'sfk_sid',
    ],
    'mail' => [
        'enabled'    => false,
        'host'       => 'smtp.hostinger.com',
        'port'       => 587,
        'username'   => '',
        'password'   => '',
        'from_email' => 'no-reply@srushtifuturekids.com',
        'from_name'  => 'Srushti Future Kids',
    ],
];
