<?php

declare(strict_types=1);

return [
    'db' => [
        'host' => getenv('DB_HOST') ?: 'mysql',
        'name' => getenv('DB_NAME') ?: 'blog',
        'user' => getenv('DB_USER') ?: 'root',
        'password' => getenv('DB_PASSWORD') ?: 'secret',
    ],
    'smarty' => [
        'template_dir' => __DIR__ . '/templates',
        'compile_dir' => '/var/smarty/compile',
        'cache_dir' => '/var/smarty/cache',
    ],
];
