@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">{{ $enseignant->nom }}</h1>
        <div class="flex gap-2">
            <a href="{{ route('enseignants.edit', $enseignant->id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded">
                Éditer
            </a>
            <a href="{{ route('enseignants.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">
                Retour
            </a>
        </div>
    </div>

    <div class="grid grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-gray-600 text-sm">Email</p>
            <p class="font-semibold">{{ $enseignant->email }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-gray-600 text-sm">Spécialité</p>
            <p class="font-semibold">{{ $enseignant->specialite }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-gray-600 text-sm">Matières Enseignées</p>
            <p class="text-2xl font-bold">{{ $enseignant->matieres->count() }}</p>
        </div>
    </div>

    <div class="grid grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-bold mb-4">Matières</h2>
            @if($enseignant->matieres->count() > 0)
                <ul class="space-y-2">
                    @foreach($enseignant->matieres as $matiere)
                        <li class="flex justify-between items-center border-b pb-2">
                            <span>{{ $matiere->nom }}</span>
                            <span class="text-sm text-gray-600">({{ $matiere->etudiants->count() }} étudiants)</span>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-gray-500">Aucune matière assignée.</p>
            @endif
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-bold mb-4">Statistiques</h2>
            <div class="space-y-3">
                @php
                    $totalEtudiants = $enseignant->matieres->flatMap->etudiants->count();
                @endphp
                <div>
                    <p class="text-gray-600">Étudiants Total</p>
                    <p class="text-2xl font-bold">{{ $totalEtudiants }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
