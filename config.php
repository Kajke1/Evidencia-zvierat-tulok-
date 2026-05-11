<?php

declare(strict_types=1);

return [
    'db' => [
        'host'     => 'localhost',
        'port'     => 3306,
        'dbname'   => 'utulok',
        'charset'  => 'utf8mb4',
        'username' => 'root',
        'password' => '',
    ],
    'app' => [
        'name'        => 'Útulok Labky',
        'url'         => 'http://localhost/utulok/public',
        'debug'       => true,
        'timezone'    => 'Europe/Bratislava',
        'upload_dir'  => __DIR__ . '/../public/uploads/',
        'upload_url'  => 'uploads/',
    ],
    'session' => [
        'name'     => 'utulok_session',
        'lifetime' => 3600,
    ],
];
