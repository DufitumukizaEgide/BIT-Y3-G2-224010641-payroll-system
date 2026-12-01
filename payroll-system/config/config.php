<?php
// Edit the database credentials below to match your MySQL / MariaDB server.
return [
    'db' => [
        'host'    => '127.0.0.1',
        'port'    => 3306,
        'name'    => 'payroll_db',
        'user'    => 'root',
        'pass'    => '',
        'charset' => 'utf8mb4',
    ],
    'app' => [
        'name'            => 'Payroll System',
        'company'         => 'dress well Ltd',
        'currency'        => 'RWF',
        'session_timeout' => 1800,   // seconds of inactivity
        'per_page'        => 10,
        'debug'           => false,  // true shows error details (development only)
    ],
    // Footer links. Leave a value empty ('') to hide it.
    'contact' => [
        'email'    => 'dufitumukizaegide6@gmail.com',
        'phone'    => '+250 782819119',
        'address'  => 'butare',
        'facebook' => 'https://www.facebook.com/DUFITUMUKIZA Egide',
        'whatsapp' => '250782819119',   // digits only, with country code
    ],
];
