<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$hash = '$2y$12$fB3Ej4GHQHKMULrUe345seNOe8dH8/vEbylV0dORU9DQWZVsO6JMq';
$passwords = ['password', 'password123', 'siti123456', 'siti12345', 'siti@apps.ipb.ac.id', '12345678', '1234567890'];
foreach ($passwords as $p) {
    if (Illuminate\Support\Facades\Hash::check($p, $hash)) {
        echo "Found: " . $p . "\n";
        exit;
    }
}
echo "Not found\n";
