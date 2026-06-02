<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = App\Models\User::create([
    'name' => 'test2',
    'email' => 'test2@example.com',
    'password' => Illuminate\Support\Facades\Hash::make('password123'),
]);

echo "Assigned: " . $user->password . "\n";
echo "Check normal: " . (Illuminate\Support\Facades\Hash::check('password123', $user->password) ? 'yes' : 'no') . "\n";

$dbUser = App\Models\User::where('email', 'test2@example.com')->first();
echo "DB password: " . $dbUser->password . "\n";
echo "Check DB normal: " . (Illuminate\Support\Facades\Hash::check('password123', $dbUser->password) ? 'yes' : 'no') . "\n";
$dbUser->forceDelete();
