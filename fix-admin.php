<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

// Fix admin role
User::where('email', 'admin@example.com')->update(['role' => 'admin']);
echo "✅ Admin role updated!\n";

// Verify
echo "\nVerifying users:\n";
User::all(['id','name','email','role'])->each(function($user) {
    echo $user->id . '. ' . $user->name . ' (' . $user->role . ")\n";
});
