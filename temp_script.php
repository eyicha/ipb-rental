<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Storage;

$files = Storage::disk('public')->files('items');
echo json_encode($files) . "\n\n";

echo Storage::disk('public')->exists(
    'items/nxrJ0vNqcc3PpXNchmykdNpQRqdCDDhFoNx7LqcC.jpg'
) ? 'EXISTS' : 'NOT FOUND';
echo "\n";
