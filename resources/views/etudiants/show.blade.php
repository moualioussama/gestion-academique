@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-3xl">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">{{ $etudiant->prenom }} {{ $etudiant->nom }}</h1>
        <div class="flex gap-2">
            <a href="{{ route('etudiants.edit', $etudiant->id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded">
                Éditer
            </a>
            <a href="{{ route('etudiants.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">
                Retour
            </a>
        </div>
    </div>

    <div class="grid grid-cols-2 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-bold mb-4">Informations Personnelles</h2>
            <div class="space-y-3">
                <div>
                    <p class="text-gray-600">Email</p>
                    <p class="font-semibold">{{ $etudiant->email }}</p>
                </div>
                <div>
                    <p class="text-gray-600">Âge</p>
                    <p class="font-semibold">{{ $etudiant->age }} ans</p>
                </div>
                <div>
                    <p class="text-gray-600">Classe</p>
                    <p class="font-semibold">{{ $etudiant->classe->nom ?? 'N/A' }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-bold mb-4">Résultats</h2>
            <div class="space-y-3">
                <div>
                    <p class="text-gray-600">Moyenne Générale</p>
                    <p class="font-semibold text-2xl">{{ round($etudiant->moyenne() ?? 0, 2) }}/20</p>
                </div>
                <div>
                    <p class="text-gray-600">État</p>
                    @if($etudiant->moyenne() >= 10)
                        <p class="font-semibold text-green-600">✓ Admis</p>
                    @else
                        <p class="font-semibold text-red-600">✗ Ajourné</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-bold mb-4">Relevé de Notes</h2>
        @if($etudiant->matieres->count() > 0)
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left font-semibold">Matière</th>
                        <th class="px-6 py-3 text-left font-semibold">Coefficient</th>
                        <th class="px-6 py-3 text-left font-semibold">Note</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($etudiant->matieres as $matiere)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">{{ $matiere->nom }}</td>
                        <td class="px-6 py-4">{{ $matiere->coefficient }}</td>
                        <td class="px-6 py-4 font-semibold">
                            @if($matiere->pivot->note !== null)
                                {{ round($matiere->pivot->note, 2) }}/20
                            @else
                                —
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="mt-6">
                <a href="{{ route('releve.pdf', $etudiant->id) }}" class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded">
                    📄 Télécharger le relevé de notes
                </a>
            </div>
        @else
            <p class="text-gray-500">Aucune matière assignée.</p>
        @endif
    </div>
</div>
@endsection
