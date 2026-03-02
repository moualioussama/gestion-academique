<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Classe;
use App\Models\Etudiant;
use App\Models\Matiere;
use App\Models\Enseignant;

class AuthSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => bcrypt('password'),
                'role' => 'admin',
            ]
        );

        // Create student users
        $studentUser1 = User::firstOrCreate(
            ['email' => 'etudiant1@example.com'],
            [
                'name' => 'Jean Dupont',
                'password' => bcrypt('password'),
                'role' => 'etudiant',
            ]
        );

        $studentUser2 = User::firstOrCreate(
            ['email' => 'etudiant2@example.com'],
            [
                'name' => 'Marie Martin',
                'password' => bcrypt('password'),
                'role' => 'etudiant',
            ]
        );

        // Create teacher users
        $teacherUser1 = User::firstOrCreate(
            ['email' => 'enseignant1@example.com'],
            [
                'name' => 'Dr. Martin',
                'password' => bcrypt('password'),
                'role' => 'enseignant',
            ]
        );

        $teacherUser2 = User::firstOrCreate(
            ['email' => 'enseignant2@example.com'],
            [
                'name' => 'Mme Rousseau',
                'password' => bcrypt('password'),
                'role' => 'enseignant',
            ]
        );

        // Link students to user accounts
        if ($classe = Classe::first()) {
            Etudiant::where('email', 'jean.dupont@example.com')
                ->update(['user_id' => $studentUser1->id]);

            Etudiant::where('email', 'marie.martin@example.com')
                ->update(['user_id' => $studentUser2->id]);
        }

        // Link teachers to user accounts
        Enseignant::where('email', 'martin.dupont@example.com')
            ->update(['user_id' => $teacherUser1->id]);

        Enseignant::where('email', 'rousseau.anne@example.com')
            ->update(['user_id' => $teacherUser2->id]);
    }
}
