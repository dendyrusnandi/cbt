<?php

return [
    'app' => [
        'name' => 'CBT Project',
        'nav_title' => 'CBT Project',
        'timezone' => 'Asia/Jakarta',
        'debug' => true,
    ],
    'db' => [
        'host' => '127.0.0.1',
        'port' => '3306',
        'database' => 'cbt10',
        'username' => 'root',
        'password' => '',
        'charset' => 'utf8mb4',
    ],
    'mail' => [
        'enabled' => false, // Set true if SMTP/sendmail is configured on server
        'from_address' => 'noreply@localhost',
        'from_name' => 'CBT Project',
    ],
];
