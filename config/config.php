<?php
declare(strict_types=1);


return [
    'app' => [
        'name'     => 'Nexora',
        'timezone' => 'Africa/Tunis',
    ],
    'db' => [
        'host'    => '127.0.0.1',
        'port'    => 3306,
        'name'    => 'nexora',
        'user'    => 'root',
        'pass'    => '',
        'charset' => 'utf8mb4',
    ],
    'cookies' => [
        'lifetime' => 60 * 60 * 24 * 365, // 1 an
    ],
    'mail_log' => __DIR__ . '/../storage/messages.log',
];
