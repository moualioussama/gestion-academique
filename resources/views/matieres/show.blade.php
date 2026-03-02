@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">{{ $matiere->nom }}</h1>
        <div class="flex gap-2">
            <a href="{{ route('matieres.edit', $matiere->id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded">
                Éditer
            </a>
            <a href="{{ route('matieres.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">
                Retour
            </a>
        </div>
    </div>

    <div class="grid grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-gray-600 text-sm">Coefficient</p>
            <p class="text-2xl font-bold">{{ $matiere->coefficient }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-gray-600 text-sm">Enseignants</p>
            <p class="text-2xl font-bold">{{ $matiere->enseignants->count() }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-gray-600 text-sm">Étudiants Inscrits</p>
            <p class="text-2xl font-bold">{{ $nbEtudiants }}</p>
        </div>
    </div>

    <div class="grid grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-bold mb-4">Enseignants</h2>
            @if($matiere->enseignants->count() > 0)
                <ul class="space-y-2">
                    @foreach($matiere->enseignants as $enseignant)
                        <li class="flex justify-between items-center border-b pb-2">
                            <span>{{ $enseignant->nom }}</span>
                            <span class="text-sm text-gray-600">{{ $enseignant->email }}</span>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-gray-500">Aucun enseignant assigné.</p>
            @endif
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-bold mb-4">Étudiants</h2>
            @if($matiere->etudiants->count() > 0)
                <ul class="space-y-2">
                    @foreach($matiere->etudiants->take(10) as $etudiant)
                        <li class="flex justify-between items-center border-b pb-2">
                            <span>{{ $etudiant->prenom }} {{ $etudiant->nom }}</span>
                            <span class="text-sm text-gray-600">{{ round($etudiant->pivot->note ?? 0, 2) }}/20</span>
                        </li>
                    @endforeach
                    @if($matiere->etudiants->count() > 10)
                        <p class="text-sm text-gray-600">... et {{ $matiere->etudiants->count() - 10 }} autres</p>
                    @endif
                </ul>
            @else
                <p class="text-gray-500">Aucun étudiant inscrit.</p>
            @endif
        </div>
    </div>
</div>
@endsection
