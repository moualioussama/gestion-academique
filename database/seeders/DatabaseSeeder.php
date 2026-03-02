<?php

namespace Database\Seeders;

use App\Models\Classe;
use App\Models\Etudiant;
use App\Models\Matiere;
use App\Models\Enseignant;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user if it doesn't exist
        User::firstOrCreate([
            'email' => 'admin@example.com',
        ], [
            'name' => 'Admin User',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Create classes if they don't exist
        $classes = [
            Classe::firstOrCreate(['nom' => '1ère Année'], ['niveau' => 'L1']),
            Classe::firstOrCreate(['nom' => '2e Année'], ['niveau' => 'L2']),
            Classe::firstOrCreate(['nom' => '3e Année'], ['niveau' => 'L3']),
        ];

        // Create subjects with coefficients
        $matieres = [
            Matiere::firstOrCreate(['nom' => 'Mathématiques'], ['coefficient' => 4]),
            Matiere::firstOrCreate(['nom' => 'Physique'], ['coefficient' => 3]),
            Matiere::firstOrCreate(['nom' => 'Chimie'], ['coefficient' => 3]),
            Matiere::firstOrCreate(['nom' => 'Informatique'], ['coefficient' => 2]),
            Matiere::firstOrCreate(['nom' => 'Philosophie'], ['coefficient' => 2]),
        ];

        // Create teachers with linked User accounts
        $enseignantUsers = [
            ['email' => 'enseignant1@example.com', 'name' => 'Dr. Martin', 'specialite' => 'Mathématiques'],
            ['email' => 'enseignant2@example.com', 'name' => 'Mme Rousseau', 'specialite' => 'Physique'],
        ];

        $enseignants = [];
        foreach ($enseignantUsers as $data) {
            // Create or get User
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                ['name' => $data['name'], 'password' => bcrypt('password'), 'role' => 'enseignant']
            );

            // Create or get Enseignant linked to User
            $enseignant = Enseignant::firstOrCreate(
                ['email' => $data['email']],
                ['nom' => $data['name'], 'specialite' => $data['specialite'], 'user_id' => $user->id]
            );
            
            // Update user_id if not set
            if (!$enseignant->user_id) {
                $enseignant->update(['user_id' => $user->id]);
            }

            $enseignants[] = $enseignant;
        }

        // Assign teachers to subjects
        $matieres[0]->enseignants()->sync([$enseignants[0]->id]);
        $matieres[1]->enseignants()->sync([$enseignants[1]->id]);
        $matieres[2]->enseignants()->sync([$enseignants[0]->id]);
        $matieres[3]->enseignants()->sync([$enseignants[1]->id]);
        $matieres[4]->enseignants()->sync([$enseignants[0]->id]);

        // Create students with linked User accounts
        $studentUsers = [
            ['email' => 'etudiant1@example.com', 'name' => 'Jean Dupont', 'classe_id' => $classes[0]->id],
            ['email' => 'etudiant2@example.com', 'name' => 'Marie Martin', 'classe_id' => $classes[0]->id],
        ];

        foreach ($studentUsers as $data) {
            // Create or get User
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                ['name' => $data['name'], 'password' => bcrypt('password'), 'role' => 'etudiant']
            );

            // Create or get Etudiant linked to User
            $etudiant = Etudiant::firstOrCreate(
                ['email' => $data['email']],
                [
                    'nom' => $data['name'],
                    'prenom' => 'Étudiant',
                    'age' => rand(18, 25),
                    'classe_id' => $data['classe_id'],
                    'user_id' => $user->id
                ]
            );

            // Update user_id if not set
            if (!$etudiant->user_id) {
                $etudiant->update(['user_id' => $user->id]);
            }

            // Assign all subjects to student with random grades
            $pivotData = [];
            foreach ($matieres as $matiere) {
                $pivotData[$matiere->id] = ['note' => rand(10, 20)];
            }
            $etudiant->matieres()->sync($pivotData);
        }
    }
}
