<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion Académique</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        html, body {
            height: auto;
            min-height: 100vh;
        }
    </style>
</head>
<body class="bg-gray-100">
    <!-- Navigation -->
    <nav class="bg-white shadow sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-bold text-blue-600">
                    <a href="/">Gestion Académique</a>
                </h1>
                <ul class="flex space-x-6 items-center">
                    @auth
                        <li><a href="{{ route('dashboard') }}" class="text-gray-700 hover:text-blue-600">Tableau de Bord</a></li>
                        
                        @if(auth()->user()->isAdmin())
                            <li><a href="{{ route('etudiants.index') }}" class="text-gray-700 hover:text-blue-600">Étudiants</a></li>
                            <li><a href="{{ route('classes.index') }}" class="text-gray-700 hover:text-blue-600">Classes</a></li>
                            <li><a href="{{ route('matieres.index') }}" class="text-gray-700 hover:text-blue-600">Matières</a></li>
                            <li><a href="{{ route('enseignants.index') }}" class="text-gray-700 hover:text-blue-600">Enseignants</a></li>
                        @endif
                        
                        @if(auth()->user()->isEnseignant())
                            <li><a href="{{ route('mes-matieres') }}" class="text-gray-700 hover:text-blue-600">Mes Matières</a></li>
                        @endif

                        @if(auth()->user()->isEtudiant())
                            <li><a href="{{ route('mes-notes') }}" class="text-gray-700 hover:text-blue-600">Mes Notes</a></li>
                        @endif

                        <li><a href="{{ route('classement') }}" class="text-gray-700 hover:text-blue-600">Classement</a></li>
                        
                        <li class="flex items-center space-x-2">
                            <span class="text-sm text-gray-600">{{ auth()->user()->name }}</span>
                            <form action="{{ route('logout') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="text-red-600 hover:text-red-800">Déconnexion</button>
                            </form>
                        </li>
                    @else
                        <li><a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600">Connexion</a></li>
                        <li><a href="{{ route('register') }}" class="text-gray-700 hover:text-blue-600">Inscription</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="py-8">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white text-center py-4 mt-12">
        <p>&copy; 2026 Gestion Académique. Tous droits réservés.</p>
    </footer>
</body>
</html>
