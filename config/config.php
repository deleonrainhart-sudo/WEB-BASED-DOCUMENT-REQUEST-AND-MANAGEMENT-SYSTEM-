<?php
/**
 * Application configuration.
 *
 * Edit the 'db' block if your XAMPP MySQL user or password is different.
 * XAMPP defaults: user "root", empty password.
 */
return [
    'app' => [
        'name'     => 'Barangay Alapan 1-B Document Requests',
        'timezone' => 'Asia/Manila',
        'debug'    => false,   // set to false before presenting/deploying
        'per_page' => 10,     // rows per page in tables
    ],

    // Details printed on generated certificates (see app/Views/print/document.php)
    'barangay' => [
        'name'     => 'Barangay Alapan 1-B',
        'city'     => 'City of Imus',
        'province' => 'Province of Cavite',
        'country'  => 'Republic of the Philippines',
        'office'   => 'Office of the Punong Barangay',
    ],

    'db' => [
        'host'    => '127.0.0.1',
        'port'    => 3306,
        'name'    => 'alapan1b_docs',
        'user'    => 'root',
        'pass'    => '',
        'charset' => 'utf8mb4',
    ],

    'upload' => [
        'max_bytes' => 2 * 1024 * 1024, // 2 MB per file (XAMPP's default PHP limit is 2 MB)
        'dir'       => __DIR__ . '/../storage/uploads',
        // allowed MIME type => file extension used when storing
        'mimes'     => [
            'image/jpeg'      => 'jpg',
            'image/png'       => 'png',
            'application/pdf' => 'pdf',
        ],
    ],
];
