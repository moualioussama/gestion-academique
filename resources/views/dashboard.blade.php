@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-4xl font-bold mb-8">Tableau de Bord</h1>

    <!-- Statistics Grid -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-600 text-sm">Total Étudiants</p>
                    <p class="text-3xl font-bold text-blue-600">{{ $totalEtudiants }}</p>
                </div>
                <div class="text-4xl text-blue-200">👥</div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-600 text-sm">Total Classes</p>
                    <p class="text-3xl font-bold text-green-600">{{ $totalClasses }}</p>
                </div>
                <div class="text-4xl text-green-200">📚</div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-600 text-sm">Total Matières</p>
                    <p class="text-3xl font-bold text-purple-600">{{ $totalMatieres }}</p>
                </div>
                <div class="text-4xl text-purple-200">📖</div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-600 text-sm">Total Enseignants</p>
                    <p class="text-3xl font-bold text-orange-600">{{ $totalEnseignants }}</p>
                </div>
                <div class="text-4xl text-orange-200">🎓</div>
            </div>
        </div>
    </div>

    <!-- Key Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-bold mb-2">Moyenne Générale</h2>
            <div class="text-4xl font-bold text-blue-600">
                {{ round($moyenneGenerale ?? 0, 2) }}/20
            </div>
            <p class="text-gray-600 text-sm mt-2">De l'établissement</p>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-bold mb-2">Étudiants Admis</h2>
            <div class="text-4xl font-bold text-green-600">
                {{ $etudientsAdmis }}
            </div>
            <p class="text-gray-600 text-sm mt-2">(≥ 10/20)</p>
        </div>

        @if($meilleureClasse)
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-bold mb-2">Meilleure Classe</h2>
            <div class="font-bold">{{ $meilleureClasse->nom }}</div>
            <div class="text-2xl font-bold text-purple-600 mt-1">
                {{ round($meilleureClasse->moyenne ?? 0, 2) }}/20
            </div>
            <p class="text-gray-600 text-sm mt-2">Moyenne de classe</p>
        </div>
        @endif
    </div>

    <!-- Best Student -->
    @if($meilleureEtudiant)
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-bold mb-4">🌟 Meilleur Étudiant</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <p class="text-gray-600">Nom</p>
                <p class="text-2xl font-bold">{{ $meilleureEtudiant->prenom }} {{ $meilleureEtudiant->nom }}</p>
                <p class="text-gray-600 mt-2">Email: {{ $meilleureEtudiant->email }}</p>
                <p class="text-gray-600">Classe: {{ $meilleureEtudiant->classe->nom ?? 'N/A' }}</p>
            </div>
            <div class="flex flex-col justify-center">
                <p class="text-gray-600">Moyenne</p>
                <p class="text-5xl font-bold text-yellow-500">{{ round($meilleureEtudiant->moyenne, 2) }}/20</p>
                <p class="text-gray-600 mt-2 text-sm">Mention: <strong>{{ $meilleureEtudiant->moyenne >= 14 ? 'Très bien' : ($meilleureEtudiant->moyenne >= 12 ? 'Bien' : 'Assez bien') }}</strong></p>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
