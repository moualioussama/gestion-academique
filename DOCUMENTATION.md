# Gestion Académique - Application Laravel Complète

Une application Laravel complète pour gérer une école ou une université, incluant la gestion des étudiants, classes, matières, enseignants, calcul des moyennes, et bien plus.

## Features Implémentées

### 1. Modèles et Relations
- ✅ **Classe** (One-to-Many avec Étudiant)
- ✅ **Étudiant** (Many-to-Many avec Matière)
- ✅ **Matière** (Many-to-Many avec Étudiant et Enseignant)
- ✅ **Enseignant** (Many-to-Many avec Matière)
- ✅ Soft Deletes sur tous les modèles
- ✅ Relations Eloquent complètes

### 2. CRUD Complets
- ✅ EtudiantController avec recherche multi-critères, tri dynamique, pagination
- ✅ ClasseController avec statistiques
- ✅ MatiereController avec gestion des enseignants
- ✅ EnseignantController avec assignation de matières

### 3. Vues et Interface
- ✅ Vues blade complètes pour tous les CRUD
- ✅ Formulaires avec validation côté cliente et serveur
- ✅ Design responsive avec Tailwind CSS
- ✅ Système de recherche et filtrage
- ✅ Pagination intégrée

### 4. Calculs et Statistiques
- ✅ Méthode `moyenne()` pour calculer les moyennes des étudiants
- ✅ Scope `admis()` pour filtrer les étudiants admis (moyenne ≥ 10)
- ✅ Statistiques par classe et matière

### 5. API REST JSON
- ✅ Api/EtudiantController
- ✅ Api/ClasseController
- ✅ Api/MatiereController
- ✅ Api/EnseignantController
- ✅ Routes API complètes

### 6. Tableau de Bord
- ✅ Dashboard avec statistiques globales
- ✅ Affichage du meilleur étudiant
- ✅ Meilleure classe
- ✅ Moyenne générale

### 7. Classement et Ranking
- ✅ Page de classement complet des étudiants
- ✅ Badges de mentions (Très bien, Bien, Assez bien, etc.)
- ✅ Affichage des statuts (Admis/Ajourné)

### 8. Export PDF
- ✅ Génération de relevés de notes en PDF
- ✅ Intégration barryvdh/laravel-dompdf
- ✅ PDF téléchargeable pour chaque étudiant

### 9. Base de Données
- ✅ Migrations pour toutes les tables
- ✅ Pivot table `etudiant_matiere` (avec colonne note)
- ✅ Pivot table `enseignement_matiere`
- ✅ Soft deletes implémentés

### 10. Seeders
- ✅ DatabaseSeeder avec données d'exemple
- ✅ 3 classes, 5 matières, 5 enseignants, 15 étudiants

## Structure du Projet

```
app/
├── Http/
│   └── Controllers/
│       ├── EtudiantController.php
│       ├── ClasseController.php
│       ├── MatiereController.php
│       ├── EnseignantController.php
│       ├── DashboardController.php
│       ├── ClassementController.php
│       ├── ReleveController.php
│       └── Api/
│           ├── EtudiantController.php
│           ├── ClasseController.php
│           ├── MatiereController.php
│           └── EnseignantController.php
└── Models/
    ├── Classe.php
    ├── Etudiant.php
    ├── Matiere.php
    └── Enseignant.php

resources/views/
├── layouts/app.blade.php
├── etudiants/
│   ├── index.blade.php
│   ├── create.blade.php
│   ├── edit.blade.php
│   └── show.blade.php
├── classes/
│   ├── index.blade.php
│   ├── create.blade.php
│   ├── edit.blade.php
│   └── show.blade.php
├── matieres/
│   ├── index.blade.php
│   ├── create.blade.php
│   ├── edit.blade.php
│   └── show.blade.php
├── enseignants/
│   ├── index.blade.php
│   ├── create.blade.php
│   ├── edit.blade.php
│   └── show.blade.php
├── dashboard.blade.php
├── classement.blade.php
└── pdf/releve.blade.php

routes/
├── web.php
└── api.php

database/migrations/
├── create_classes_table.php
├── create_etudiants_table.php
├── create_matieres_table.php
├── create_enseignants_table.php
├── create_etudiant_matiere_table.php
└── create_enseignement_matiere_table.php
```

## Installation et Utilisation

### 1. Installation
```bash
# Cloner le projet
git clone <repo>
cd gestion-academique

# Installer les dépendances
composer install
npm install

# Configurer l'environnement
cp .env.example .env
php artisan key:generate

# Exécuter les migrations
php artisan migrate

# Seeders les données d'exemple
php artisan db:seed
```

### 2. Routes Web Disponibles

#### Ressources
```
GET    /etudiants              - Liste des étudiants
POST   /etudiants              - Créer un étudiant
GET    /etudiants/create       - Formulaire créer étudiant
GET    /etudiants/{id}         - Détails étudiant
PUT    /etudiants/{id}         - Modifier étudiant
DELETE /etudiants/{id}         - Supprimer étudiant
GET    /etudiants/{id}/edit    - Formulaire modifier étudiant

GET    /classes                - Liste des classes
POST   /classes                - Créer une classe
GET    /classes/create         - Formulaire créer classe
GET    /classes/{id}           - Détails classe
PUT    /classes/{id}           - Modifier classe
DELETE /classes/{id}           - Supprimer classe
GET    /classes/{id}/edit      - Formulaire modifier classe

GET    /matieres               - Liste des matières
POST   /matieres               - Créer une matière
GET    /matieres/create        - Formulaire créer matière
GET    /matieres/{id}          - Détails matière
PUT    /matieres/{id}          - Modifier matière
DELETE /matieres/{id}          - Supprimer matière
GET    /matieres/{id}/edit     - Formulaire modifier matière

GET    /enseignants            - Liste des enseignants
POST   /enseignants            - Créer un enseignant
GET    /enseignants/create     - Formulaire créer enseignant
GET    /enseignants/{id}       - Détails enseignant
PUT    /enseignants/{id}       - Modifier enseignant
DELETE /enseignants/{id}       - Supprimer enseignant
GET    /enseignants/{id}/edit  - Formulaire modifier enseignant

GET    /dashboard              - Tableau de bord
GET    /classement             - Classement des étudiants
GET    /etudiant/{id}/releve   - Télécharger PDF relevé
```

### 3. Routes API Disponibles

```
GET    /api/etudiants          - Liste JSON
POST   /api/etudiants          - Créer
GET    /api/etudiants/{id}     - Détails
PUT    /api/etudiants/{id}     - Modifier
DELETE /api/etudiants/{id}     - Supprimer

GET    /api/classes            - Liste JSON
POST   /api/classes            - Créer
GET    /api/classes/{id}       - Détails
PUT    /api/classes/{id}       - Modifier
DELETE /api/classes/{id}       - Supprimer

GET    /api/matieres           - Liste JSON
POST   /api/matieres           - Créer
GET    /api/matieres/{id}      - Détails
PUT    /api/matieres/{id}      - Modifier
DELETE /api/matieres/{id}      - Supprimer

GET    /api/enseignants        - Liste JSON
POST   /api/enseignants        - Créer
GET    /api/enseignants/{id}   - Détails
PUT    /api/enseignants/{id}   - Modifier
DELETE /api/enseignants/{id}   - Supprimer
```

### 4. Exemples API avec cURL

```bash
# Récupérer tous les étudiants
curl http://localhost:8000/api/etudiants

# Récupérer un étudiant spécifique
curl http://localhost:8000/api/etudiants/1

# Créer un étudiant
curl -X POST http://localhost:8000/api/etudiants \
  -H "Content-Type: application/json" \
  -d '{
    "nom": "Dupont",
    "prenom": "Jean",
    "email": "jean@example.com",
    "age": 20,
    "classe_id": 1
  }'

# Mettre à jour un étudiant
curl -X PUT http://localhost:8000/api/etudiants/1 \
  -H "Content-Type: application/json" \
  -d '{
    "nom": "Dupont",
    "prenom": "Jean-Pierre"
  }'

# Supprimer un étudiant
curl -X DELETE http://localhost:8000/api/etudiants/1
```

## Modèles et Relations

### Classe
```php
$classe->etudiants(); // One-to-Many
```

### Étudiant
```php
$etudiant->classe();           // Belongs-To Classe
$etudiant->matieres();         // Many-to-Many Matière (with pivot->note)
$etudiant->moyenne();          // Moyenne générale
$etudiant->scopeAdmis();       // Scope pour filtrer admis
```

### Matière
```php
$matiere->etudiants();         // Many-to-Many Étudiant (with pivot->note)
$matiere->enseignants();       // Many-to-Many Enseignant
```

### Enseignant
```php
$enseignant->matieres();       // Many-to-Many Matière
```

## Fonctionnalités Clés

### 1. Recherche Multi-critères
```
- Recherche par nom/prénom
- Filtrer par classe
- Tri dynamique
- Pagination (5 résultats par page)
```

### 2. Calcul des Moyennes
```php
// Moyenne simple
$moyenne = $etudiant->moyenne();

// Moyenne pondérée par coefficient
$moyennePonderee = $etudiant->matieres()
    ->with('pivot')
    ->get()
    ->sum(fn($m) => $m->pivot->note * $m->coefficient) 
    / $etudiant->matieres->sum('coefficient');
```

### 3. Scopes
```php
// Récupérer les étudiants admis
Etudiant::admis()->get();

// Avec count
Classe::withCount('etudiants')->get();
Matiere::withCount('etudiants', 'enseignants')->get();
```

### 4. Soft Deletes
```php
// Soft delete (conservation de données)
$etudiant->delete();

// Restaurer
Etudiant::withTrashed()->find($id)->restore();

// Forcer la suppression
$etudiant->forceDelete();
```

## Extensions Futures Possibles

### Authentification et Rôles (Partie 9)
```bash
composer require laravel/breeze --dev
php artisan breeze:install blade
```

### Base de données additionnelle
- Ajouter `user_id` aux modèles Étudiant et Enseignant
- Créer middleware de rôles
- Implémenter contrôle d'accès par rôle

### Graphiques (Partie 11)
- Installer Chart.js
- Créer des graphiques de performances
- Statistiques visuelles sur le dashboard

### Tests
- Tests unitaires pour les modèles
- Tests fonctionnels pour les contrôleurs
- Tests d'API REST

## Dépendances Installées

```json
{
  "barryvdh/laravel-dompdf": "^3.1",
  "laravel/framework": "^11.0",
  "laravel/tinker": "^2.9"
}
```

## Commandes Utiles

```bash
# Démarrer le serveur
php artisan serve

# Exécuter les tests
php artisan test

# Migrer la base de données
php artisan migrate

# Refaire les migrations
php artisan migrate:fresh
php artisan migrate:fresh --seed

# Générer un modèle avec migration
php artisan make:model Nom -m

# Générer un contrôleur avec ressources
php artisan make:controller NomController --resource

# Créer un seeder
php artisan make:seeder NomSeeder

# Exécuter les seeders
php artisan db:seed
php artisan db:seed --class=NomSeeder
```

## Points de Contact

### Tableau de Bord
- URL: `http://localhost:8000/dashboard`
- Affiche: Total d'étudiants, classes, matières, enseignants
- Affiche: Meilleur étudiant, meilleure classe, moyennes

### Classement
- URL: `http://localhost:8000/classement`
- Liste tous les étudiants triés par moyenne
- Affiche les mentions et statuts

### Relevé de Notes
- URL: `http://localhost:8000/etudiant/{id}/releve`
- Télécharge un PDF avec le relevé complet

## Notes Importantes

1. **Migrations**: Toutes les migrations créent les colonnes `timestamps` et `softDeletes` (sauf users et cache)

2. **Validation**: Chaque formulaire a une validation complète côté serveur

3. **Pagination**: Les listes sont paginées (5 par page pour étudiants, 10 pour autres)

4. **Soft Deletes**: Les données supprimées ne sont pas perdues, elles peuvent être restaurées

5. **Relations Eager Loading**: Les requêtes utilisent `with()` pour éviter les problèmes N+1

## Licence

Ce projet est fourni à des fins éducatives.

## Support

Pour toute question ou problème, veuillez consulter la documentation Laravel officielle: https://laravel.com/docs
