# 🔐 AUTHENTIFICATION ET RÔLES - Documentation Complète

## Vue d'ensemble

Le système d'authentification de Gestion Académique implémente 3 rôles distincts avec permissions différentes:

| Rôle | Accès | Restrictions |
|------|-------|--------------|
| **Admin** | Voir/Modifier tout | Aucune |
| **Enseignant** | Voir ses matières et ses étudiants | Limité à ses matières uniquement |
| **Étudiant** | Voir ses notes et ses matières | Limité à ses propres données |

---

## 📋 Architecture

### 1. Modèle Data

#### Users Table (colonne 'role' ajoutée)
```sql
- id
- name
- email (unique)
- password
- role (enum: 'admin', 'enseignant', 'etudiant')
- email_verified_at
- remember_token
- timestamps
```

#### Relations Créées
```
Users 1→1 Enseignants (via user_id)
Users 1→1 Étudiants (via user_id)
```

### 2. Middleware

**Location:** `app/Http/Middleware/CheckRole.php`

```php
// Vérifie si l'utilisateur a l'un des rôles requis
middleware('role:admin,enseignant')
```

**Registration dans bootstrap/app.php:**
```php
$middleware->alias([
    'role' => \App\Http\Middleware\CheckRole::class,
]);
```

### 3. Routes Protégées

```php
// Auth routes (non authentifiés)
GET /register
POST /register
GET /login
POST /login

// Protected routes (auth + role check)
GET /dashboard (authenticated)
GET /mes-notes (role:etudiant)
GET /mes-matieres (role:enseignant)

// CRUD (role:admin only)
GET /etudiants
POST /etudiants
...
```

---

## 🔑 Comptes de Test

### 1. Admin
```
Email: admin@example.com
Mot de passe: password
Rôle: admin
Accès: Tous les modules
```

### 2. Enseignant
```
Email: enseignant1@example.com
Mot de passe: password
Rôle: enseignant
Accès: Dashboard, Mes Matières, Classement
```

### 3. Étudiant
```
Email: etudiant1@example.com
Mot de passe: password
Rôle: etudiant
Accès: Dashboard, Mes Notes, Classement, PDF
```

---

## 🚀 Installation & Configuration

### 1. Créer les comptes de test
```bash
php artisan db:seed --class=AuthSeeder
```

### 2. Lancel l'application
```bash
php artisan serve
```

### 3. Tester les logins
- Aller à `http://localhost:8000/login`
- Utiliser les credentials ci-dessus

---

## 📁 Fichiers Modifiés/Créés

### Controllers Modifiés
- `app/Http/Controllers/EtudiantController.php` → ajout `mesNotes()`
- `app/Http/Controllers/EnseignantController.php` → ajout `mesMatieres()`

### Controllers Créés
- `app/Http/Controllers/Auth/RegisteredUserController.php`
- `app/Http/Controllers/Auth/AuthenticatedSessionController.php`

### Middleware Créé
- `app/Http/Middleware/CheckRole.php`

### Models Modifiés
- `app/Models/User.php` → ajout relations, helper methods
- `app/Models/Enseignant.php` → ajout user_id et relation
- `app/Models/Etudiant.php` → ajout user_id et relation

### Migrations Créées
- `2026_03_02_220000_add_role_to_users_table.php`
- `2026_03_02_220100_add_user_id_to_enseignants_etudiants.php`

### Views Créées/Modifiées
- `resources/views/auth/login.blade.php` (nouvelle)
- `resources/views/auth/register.blade.php` (nouvelle)
- `resources/views/etudiants/mes-notes.blade.php` (nouvelle)
- `resources/views/enseignants/mes-matieres.blade.php` (nouvelle)
- `resources/views/layouts/app.blade.php` (modifié avec nav auth)

### Routes Modifiées
- `routes/web.php` → ajout auth routes + role-based groups

---

## 🎯 Fonctionnalités par Rôle

### 👤 Administrateur

**Permissions:**
- Voir tous les étudiants, classes, matières, enseignants
- Créer/Modifier/Supprimer étudiants, classes, matières, enseignants
- Voir le tableau de bord complet avec statistiques
- Voir le classement général

**Routes Accessibles:**
```
GET/POST /etudiants
GET/POST /classes
GET/POST /matieres
GET/POST /enseignants
GET /dashboard
GET /classement
```

### 👨‍🏫 Enseignant

**Permissions:**
- Voir uniquement ses matières assignées
- Voir les étudiants inscrits dans ses matières
- Consulter les notes qu'il a entrées
- Voir le tableau de bord
- Voir le classement

**Routes Accessibles:**
```
GET /mes-matieres (show their subjects and students)
GET /dashboard
GET /classement
```

**Restrictions:**
- ❌ Pas d'accès au CRUD complet
- ❌ Voir uniquement les matières assignées
- ❌ Pas d'accès aux données d'autres enseignants

### 👨‍🎓 Étudiant

**Permissions:**
- Voir ses propres notes et matières
- Consulter sa moyenne et son statut d'admission
- Télécharger son relevé de notes (PDF)
- Voir le classement général
- Voir le tableau de bord

**Routes Accessibles:**
```
GET /mes-notes (show their grades)
GET /etudiant/{id}/releve (download PDF transcript)
GET /dashboard
GET /classement
```

**Restrictions:**
- ❌ Pas d'accès à CRUD
- ❌ Voir uniquement ses propres données
- ❌ Pas d'accès aux données d'autres étudiants

---

## 🔐 Sécurité

### Helper Methods sur User Model

```php
$user->isAdmin()       // bool
$user->isEnseignant()  // bool
$user->isEtudiant()    // bool
```

### Vérification en Blade

```blade
@if(auth()->user()->isAdmin())
    // Affiche seulement pour admin
@endif

@if(auth()->user()->isEnseignant())
    // Affiche seulement pour enseignant
@endif
```

### Vérification en Controller

```php
public function index() {
    if (!auth()->check()) {
        return redirect()->route('login');
    }
    
    if (auth()->user()->isEnseignant()) {
        // Logique enseignant
    }
}
```

---

## 📊 Flux d'Authentification

```
1. Utilisateur non authentifié
   └─> Redirigé vers /login

2. Inscription via /register
   ├─ Choix du rôle (étudiant ou enseignant)
   ├─ Admin uniquement créé via migration
   └─> Redirection vers /dashboard

3. Connexion via /login
   ├─ Email + Password validation
   ├─ Session créée
   └─> Redirection vers /dashboard

4. Navigation basée sur le rôle
   ├─ Admin: voir tous les modules
   ├─ Enseignant: mes-matieres seulement
   └─ Étudiant: mes-notes seulement

5. Déconnexion
   └─> /logout (POST) → Redirection vers home
```

---

## 🧪 Test des Restrictions de Rôle

### Admin - Accès Complet
```bash
# Se connecter
GET /login
POST /login (admin@example.com / password)

# Vérifier accès complet
GET /etudiants       ✅ OK
GET /classes        ✅ OK
GET /matieres       ✅ OK
GET /enseignants    ✅ OK
GET /dashboard      ✅ OK
GET /classement     ✅ OK
```

### Enseignant - Accès Limité
```bash
# Se connecter
POST /login (enseignant1@example.com / password)

# Routes Accessibles
GET /dashboard           ✅ OK
GET /mes-matieres        ✅ OK (ses matières seulement)
GET /classement          ✅ OK

# Routes Restreintes
GET /etudiants.index     ❌ 403 Forbidden
GET /classes             ❌ 403 Forbidden
```

### Étudiant - Accès Très Limité
```bash
# Se connecter
POST /login (etudiant1@example.com / password)

# Routes Accessibles
GET /dashboard           ✅ OK
GET /mes-notes           ✅ OK (ses notes seulement)
GET /classement          ✅ OK
GET /releve/{id}         ✅ OK (PDF ses notes)

# Routes Restreintes
GET /etudiants.index     ❌ 403 Forbidden
GET /classes             ❌ 403 Forbidden
GET /mes-matieres        ❌ 403 Forbidden
```

---

## 📄 Export PDF - Complètement Implémenté ✅

### Fonctionnalités PDF

**URL:** `/etudiant/{id}/releve`

**Contenu du PDF:**
- ✅ Nom de l'étudiant
- ✅ Classe
- ✅ Liste complète des matières + notes
- ✅ Moyenne générale
- ✅ Mention (Très bien, Bien, Assez bien, Passable)
- ✅ Statut d'admission (Admis/Ajourné)

**Exemple de Mention:**
```
Moyenne >= 16  → Très bien
Moyenne >= 14  → Bien
Moyenne >= 12  → Assez bien
Moyenne >= 10  → Passable
Moyenne < 10   → Insuffisant
```

**Accessibilité:**
- Étudiants: Téléchargent leur propre PDF depuis /mes-notes
- Admin: Accès depuis la page détail de l'étudiant
- Enseignant: ❌ Pas d'accès (restreint)

---

## 🐛 Débogage

### Vérifier le rôle de l'utilisateur connecté
```php
// Dans un controller
dump(auth()->user()->role);
dump(auth()->user()->isAdmin());
dump(auth()->user()->enseignant);
dump(auth()->user()->etudiant);
```

### Vérifier les routes

```bash
php artisan route:list | grep -E "(login|register|mes-notes|mes-matieres)"
```

### Vérifier les migrations

```bash
php artisan migrate:status
```

---

## ⚙️ Configuration Avancée

### Ajouter Admin Manuellement
```bash
php artisan tinker

# Créer admin
$user = User::create([
    'name' => 'New Admin',
    'email' => 'newadmin@example.com',
    'password' => Hash::make('password'),
    'role' => 'admin'
]);
```

### Créer Enseignant avec Matières
```php
$user = User::create([
    'name' => 'Dr. Nouveau',
    'email' => 'nouveau@example.com',
    'password' => Hash::make('password'),
    'role' => 'enseignant'
]);

$enseignant = Enseignant::create([
    'user_id' => $user->id,
    'nom' => 'Dr. Nouveau',
    'email' => 'nouveau@example.com',
    'specialite' => 'Mathématiques'
]);

// Assigner les matières
$enseignant->matieres()->sync([1, 2, 3]);
```

---

## 📈 Futures Améliorations

- [ ] Two-Factor Authentication (2FA)
- [ ] OAuth social login (Google, Facebook)
- [ ] Password reset functionality
- [ ] Account activity logging
- [ ] Advanced permission system (Laravel Policy)
- [ ] Role-based API permissions
- [ ] Email verification on registration

---

## 📞 Support

Pour des questions ou problèmes:
1. Vérifier que les migrations ont s'exécutées: `php artisan migrate:status`
2. Vérifier les rôles des utilisateurs: `php artisan tinker`
3. Consulter les logs: `storage/logs/laravel.log`

---

**Last Updated:** 2026-03-02
**Status:** ✅ Production Ready
