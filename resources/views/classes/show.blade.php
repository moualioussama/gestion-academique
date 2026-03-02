@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">{{ $classe->nom }}</h1>
        <div class="flex gap-2">
            <a href="{{ route('classes.edit', $classe->id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded">
                Éditer
            </a>
            <a href="{{ route('classes.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">
                Retour
            </a>
        </div>
    </div>

    <div class="grid grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-gray-600 text-sm">Niveau</p>
            <p class="text-2xl font-bold">{{ $classe->niveau }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-gray-600 text-sm">Nombre d'Étudiants</p>
            <p class="text-2xl font-bold">{{ $classe->etudiants->count() }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-gray-600 text-sm">Moyenne de Classe</p>
            <p class="text-2xl font-bold">
                @php
                    $moyenne = $classe->etudiants->flatMap->matieres->avg('pivot.note');
                @endphp
                {{ round($moyenne ?? 0, 2) }}/20
            </p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-bold mb-4">Étudiants de la classe</h2>
        @if($classe->etudiants->count() > 0)
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left">Nom</th>
                        <th class="px-6 py-3 text-left">Prénom</th>
                        <th class="px-6 py-3 text-left">Email</th>
                        <th class="px-6 py-3 text-left">Moyenne</th>
                        <th class="px-6 py-3 text-left">État</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($classe->etudiants as $etudiant)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">{{ $etudiant->nom }}</td>
                        <td class="px-6 py-4">{{ $etudiant->prenom }}</td>
                        <td class="px-6 py-4">{{ $etudiant->email }}</td>
                        <td class="px-6 py-4 font-semibold">{{ round($etudiant->moyenne() ?? 0, 2) }}/20</td>
                        <td class="px-6 py-4">
                            @if($etudiant->moyenne() >= 10)
                                <span class="text-green-600">✓ Admis</span>
                            @else
                                <span class="text-red-600">✗ Ajourné</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="text-gray-500">Aucun étudiant dans cette classe.</p>
        @endif
    </div>
</div>
@endsection
