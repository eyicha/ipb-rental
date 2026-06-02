<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = new App\Models\User();
$user->password = Illuminate\Support\Facades\Hash::make('password123');

echo "Assigned: " . $user->password . "\n";
echo "Check normal: " . (Illuminate\Support\Facades\Hash::check('password123', $user->password) ? 'yes' : 'no') . "\n";

// now try to save and check
$user->name = 'test';
$user->email = 'test@example.com';
$user->save();

$dbUser = App\Models\User::where('email', 'test@example.com')->first();
echo "DB password: " . $dbUser->password . "\n";
echo "Check DB normal: " . (Illuminate\Support\Facades\Hash::check('password123', $dbUser->password) ? 'yes' : 'no') . "\n";
$dbUser->forceDelete();
