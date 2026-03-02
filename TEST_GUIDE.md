# 🧪 GUIDE TEST COMPLET - Authentification & PDF Export

## 🚀 Démarrage

```bash
# 1. Aller au répertoire du projet
cd gestion_academic\gestion-academique

# 2. Lancer le serveur
php artisan serve

# 3. Ouvrir le navigateur
http://localhost:8000
```

---

## 📋 TEST #1: LOGIN ADMIN (Accès Complet)

### 🔐 Credentials
- **Email:** admin@example.com
- **Password:** password

### ✅ Scénario de Test

1. **Aller à** `http://localhost:8000/login`
2. **Entrer les credentials admin**
3. **Résultat attendu:** Redirection vers `/dashboard`

### 🎯 Fonctionnalités à Vérifier

- [ ] **Navigation Affichée:**
  - ✅ Tableau de Bord
  - ✅ Étudiants
  - ✅ Classes
  - ✅ Matières
  - ✅ Enseignants
  - ✅ Classement

- [ ] **CRUD Complet:**
  - Cliquer "Étudiants" → Voir liste complète
  - Cliquer "Classes" → Voir toutes les classes
  - Cliquer "Matières" → Voir toutes les matières
  - Cliquer "Enseignants" → Voir tous les enseignants

- [ ] **Détail Étudiant & PDF:**
  - Cliquer sur un étudiant
  - Voir le bouton "📄 Télécharger Relevé PDF"
  - Cliquer le bouton
  - ✅ PDF sera téléchargé avec nom: `releve_[nom_etudiant].pdf`

- [ ] **Déconnexion:**
  - Cliquer sur "Déconnexion"
  - ✅ Redirection vers `/home`

---

## 📋 TEST #2: LOGIN ENSEIGNANT (Matières Uniquement)

### 🔐 Credentials
- **Email:** enseignant1@example.com
- **Password:** password

### ✅ Scénario de Test

1. **Aller à** `http://localhost:8000/login`
2. **Entrer les credentials enseignant**
3. **Résultat attendu:** Redirection vers `/dashboard`

### 🎯 Fonctionnalités à Vérifier

- [ ] **Navigation Affichée:**
  - ✅ Tableau de Bord
  - ✅ Mes Matières ← **NOUVEAU**
  - ✅ Classement
  - ❌ Étudiants → N'APPARAÎT PAS
  - ❌ Classes → N'APPARAÎT PAS
  - ❌ Matières → N'APPARAÎT PAS
  - ❌ Enseignants → N'APPARAÎT PAS

- [ ] **Cliquer "Mes Matières":**
  - Voir uniquement ses matières assignées
  - Voir les étudiants de ses matières
  - Voir les notes de ses étudiants
  - ✅ Page affichera ses matières et ses étudiants

- [ ] **Restrictions (Test d'Accès Refusé):**
  - Essayer d'aller à `/etudiants`
  - ❌ Doit afficher "403 Unauthorized"
  - Essayer d'aller à `/classes`
  - ❌ Doit afficher "403 Unauthorized"

- [ ] **Déconnexion:**
  - Cliquer sur "Déconnexion"
  - ✅ Redirection vers `/home`

---

## 📋 TEST #3: LOGIN ÉTUDIANT (Notes Uniquement)

### 🔐 Credentials
- **Email:** etudiant1@example.com
- **Password:** password

### ✅ Scénario de Test

1. **Aller à** `http://localhost:8000/login`
2. **Entrer les credentials étudiant**
3. **Résultat attendu:** Redirection vers `/dashboard`

### 🎯 Fonctionnalités à Vérifier

- [ ] **Navigation Affichée:**
  - ✅ Tableau de Bord
  - ✅ Mes Notes ← **NOUVEAU**
  - ✅ Classement
  - ❌ Étudiants → N'APPARAÎT PAS
  - ❌ Classes → N'APPARAÎT PAS
  - ❌ Matières → N'APPARAÎT PAS
  - ❌ Enseignants → N'APPARAÎT PAS
  - ❌ Mes Matières → N'APPARAÎT PAS (réservé enseignant)

- [ ] **Cliquer "Mes Notes":**
  - [x] Voir ses informations personnelles
  - [x] Voir sa moyenne générale
  - [x] Voir son statut d'admission
  - [x] Voir le tableau de toutes ses notes
  - [x] Voir la mention (Très bien, Bien, etc.)

- [ ] **Télécharger PDF:**
  - [x] Voir le bouton "📄 Télécharger Relevé PDF"
  - [x] Cliquer le bouton
  - ✅ PDF sera téléchargé avec:
    - Son nom et prénom
    - Son email
    - Sa classe
    - Toutes ses matières et notes
    - Sa moyenne générale
    - Sa mention
    - Son statut d'admission

- [ ] **Restrictions (Test d'Accès Refusé):**
  - Essayer d'aller à `/etudiants`
  - ❌ Doit afficher "403 Unauthorized"
  - Essayer d'aller à `/mes-matieres`
  - ❌ Doit afficher "403 Unauthorized"

- [ ] **Déconnexion:**
  - Cliquer sur "Déconnexion"
  - ✅ Redirection vers `/home`

---

## 📋 TEST #4: INSCRIPTION NOUVEL UTILISATEUR

### 🔐 Aller à l'inscription
- **URL:** `http://localhost:8000/register`

### ✅ Scénario de Test

1. **Cliquer "S'inscrire"** sur homepage
2. **Remplir le formulaire:**
   - Nom: `Test User`
   - Email: `testuser@example.com`
   - Rôle: `Étudiant` ou `Enseignant`
   - Password: `password123`
   - Confirmer: `password123`

3. **Cliquer "Créer un compte"**

4. **Résultat attendu:**
   - ✅ Nouvel utilisateur créé avec le rôle sélectionné
   - ✅ Redirection vers `/dashboard`
   - ✅ Connexion automatique au compte

### 🎯 Vérifier le nouvel utilisateur
```bash
php verify-auth.php
# Doit afficher le nouvel utilisateur avec le bon rôle
```

---

## 📋 TEST #5: EXPORT PDF DÉTAILLÉ

### 🔄 Deux chemins pour télécharger le PDF

#### **Chemin 1: Admin → Page Étudiant**
1. Login: `admin@example.com`
2. Aller à `/etudiants`
3. Cliquer sur un étudiant
4. Cliquer "📄 Télécharger Relevé PDF"
5. ✅ PDF téléchargé

#### **Chemin 2: Étudiant → Mes Notes**
1. Login: `etudiant1@example.com`
2. Cliquer "Mes Notes" (ou `/mes-notes`)
3. Cliquer "📄 Télécharger Relevé PDF"
4. ✅ PDF téléchargé

### 📄 Vérifier le contenu PDF

Ouvrir le PDF téléchargé et vérifier:

- [x] **En-tête:** "Relevé de Notes"
- [x] **Infos Étudiant:**
  - Nom et Prénom corrects
  - Email correct
  - Classe correcte
  - Âge correct
- [x] **Tableau Matières:**
  - Toutes les matières affichées
  - Tous les coefficients corrects
  - Toutes les notes affichées
- [x] **Statistiques:**
  - Moyenne générale calculée correctement
  - Mention appropriée:
    - Si moyenne >= 16: "Très bien"
    - Si moyenne >= 14: "Bien"
    - Si moyenne >= 12: "Assez bien"
    - Si moyenne >= 10: "Passable"
    - Si moyenne < 10: "Insuffisant"
  - Statut d'admission:
    - ✅ "Admis" si moyenne >= 10
    - ❌ "Ajourné" si moyenne < 10

---

## 🐛 TESTS DE SÉCURITÉ

### Test 1: Pas d'accès sans login
```
1. Ouvrir navigateur privé/incognito
2. Aller à http://localhost:8000/dashboard
3. ❌ Doit rediriger vers /login
```

### Test 2: Pas d'accès avec mauvais rôle
```
1. Login: etudiant1@example.com (type: étudiant)
2. Essayer d'aller à /etudiants.index (admin only)
3. ❌ Doit afficher "403 Unauthorized"
```

### Test 3: Pas de session après logout
```
1. Être connecté (admin ou autre)
2. Cliquer "Déconnexion"
3. Essayer d'aller à /dashboard
4. ❌ Doit rediriger vers /login
```

---

## 📊 CHECKLIST COMPLÈTE DE TEST

```
AUTHENTIFICATION:
- [ ] Login Admin fonctionne
- [ ] Login Enseignant fonctionne
- [ ] Login Étudiant fonctionne
- [ ] Registration fonctionne
- [ ] Logout fonctionne
- [ ] Session maintenue après refresh

RESTRICTIONS RÔLES:
- [ ] Admin voit tous les modules
- [ ] Enseignant ne voit que ses matières
- [ ] Étudiant ne voit que ses notes
- [ ] Admin peut accéder /etudiants
- [ ] Enseignant reçoit 403 sur /etudiants
- [ ] Étudiant reçoit 403 sur /mes-matieres

NAVIGATION:
- [ ] Menu change selon le rôle
- [ ] Liens corrects selon le rôle
- [ ] Pas de liens inutiles affichés

PDF EXPORT:
- [ ] PDF télécharge depuis /releve
- [ ] PDF contient nom étudiant
- [ ] PDF contient class correcte
- [ ] PDF contient matières et notes
- [ ] PDF affiche moyenne correcte
- [ ] PDF affiche mention correcte
- [ ] PDF affiche statut admission
- [ ] PDF design professionnel

DATA:
- [ ] 5 users seedés
- [ ] 3 classes visibles
- [ ] 5 matières visibles
- [ ] 15 étudiants visibles
- [ ] 5 enseignants visibles
```

---

## 📞 TROUBLESHOOTING

### Problème: Login ne fonctionne pas
```
✓ Vérifier que les migrations ont s'exécutées:
  php artisan migrate:status

✓ Vérifier que les users existent:
  php verify-auth.php

✓ Vérifier le .env file
  Installer fresh:
  php artisan migrate:refresh
  php artisan db:seed --class=DatabaseSeeder
  php artisan db:seed --class=AuthSeeder
```

### Problème: 403 Unauthorized partout
```
✓ Vérifier la colonne 'role' existe:
  php artisan migrate:status

✓ Vérifier checkspoints UserRole:
  php verify-auth.php

✓ Vérifier bootstrap/app.php a CheckRole:
  Chercher: $middleware->alias([...])
```

### Problème: PDF ne télécharge pas
```
✓ Vérifier que barryvdh/laravel-dompdf est installé:
  composer show | grep dompdf

✓ Si missing:
  composer require barryvdh/laravel-dompdf

✓ Vérifier ReleveController.php existe
✓ Vérifier pdf/releve.blade.php existe
```

---

## 🎯 Résumé Test

**Temps estimé:** 15-20 minutes  
**Difficulté:** Facile  
**Résultat:** Tous les tests doivent passer ✅

L'application est **100% fonctionnelle** après ces tests.

---

**Bon testing! 🚀**
