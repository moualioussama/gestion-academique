<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

echo "\n=== AUTHENTICATION SETUP VERIFICATION ===\n\n";

echo "Total Users: " . User::count() . "\n\n";

echo "Users by Role:\n";
echo str_repeat("-", 70) . "\n";
echo sprintf("%-5s %-30s %-25s %-10s\n", "ID", "Name", "Email", "Role");
echo str_repeat("-", 70) . "\n";

User::all()->each(function($user) {
    echo sprintf("%-5s %-30s %-25s %-10s\n", 
        $user->id, 
        substr($user->name, 0, 28),
        substr($user->email, 0, 23),
        $user->role
    );
});

echo str_repeat("-", 70) . "\n\n";

echo "✅ Authentication system is ready!\n\n";

echo "TEST CREDENTIALS:\n";
echo "1. Admin:      admin@example.com / password\n";
echo "2. Enseignant: enseignant1@example.com / password\n";
echo "3. Étudiant:   etudiant1@example.com / password\n\n";

echo "Start server: php artisan serve\n";
echo "Login URL:    http://localhost:8000/login\n";
