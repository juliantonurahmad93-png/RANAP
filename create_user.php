<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$user = \App\Models\User::where('email', 'admin@pusdig.com')->first();
if (!$user) {
    $user = new \App\Models\User();
    $user->email = 'admin@pusdig.com';
}
$user->name = 'Admin Pusdig';
$user->password = bcrypt('password');
$user->save();

echo "Account created/updated: admin@pusdig.com / password\n";
