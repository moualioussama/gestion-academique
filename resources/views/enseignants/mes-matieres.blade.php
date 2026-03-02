@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="bg-white rounded-lg shadow p-6">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Mes Matières</h1>

        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <!-- Teacher Info -->
        <div class="bg-blue-50 p-4 rounded mb-8">
            <h2 class="text-lg font-semibold text-gray-900">Informations</h2>
            <p class="text-gray-700 mt-2"><strong>Nom:</strong> {{ $enseignant->nom }}</p>
            <p class="text-gray-700"><strong>Email:</strong> {{ $enseignant->email }}</p>
            <p class="text-gray-700"><strong>Spécialité:</strong> {{ $enseignant->specialite }}</p>
        </div>

        <!-- Subjects -->
        @if($enseignant->matieres->count() > 0)
            @foreach($enseignant->matieres as $matiere)
                <div class="bg-white border-l-4 border-blue-600 p-6 mb-6 rounded shadow">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900">{{ $matiere->nom }}</h3>
                            <p class="text-gray-600">Coefficient: <strong>{{ $matiere->coefficient }}</strong></p>
                        </div>
                        <a href="{{ route('matieres.show', $matiere->id) }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                            Voir Details
                        </a>
                    </div>

                    <!-- Students in this Subject -->
                    @if($matiere->etudiants->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full border-collapse border border-gray-300 mt-4">
                                <thead class="bg-gray-200">
                                    <tr>
                                        <th class="border border-gray-300 px-4 py-2 text-left">Étudiant</th>
                                        <th class="border border-gray-300 px-4 py-2 text-left">Classe</th>
                                        <th class="border border-gray-300 px-4 py-2 text-center">Note</th>
                                        <th class="border border-gray-300 px-4 py-2 text-center">Statut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($matiere->etudiants as $etudiant)
                                        @php
                                            $note = $etudiant->pivot->note;
                                            $admis = $note >= 10;
                                        @endphp
                                        <tr class="hover:bg-gray-50">
                                            <td class="border border-gray-300 px-4 py-2">
                                                <a href="{{ route('etudiants.show', $etudiant->id) }}" class="text-blue-600 hover:underline">
                                                    {{ $etudiant->nom }} {{ $etudiant->prenom }}
                                                </a>
                                            </td>
                                            <td class="border border-gray-300 px-4 py-2">{{ $etudiant->classe->nom }}</td>
                                            <td class="border border-gray-300 px-4 py-2 text-center font-semibold">
                                                <span class="{{ $admis ? 'text-green-600' : 'text-red-600' }}">
                                                    {{ $note ?? '-' }}/20
                                                </span>
                                            </td>
                                            <td class="border border-gray-300 px-4 py-2 text-center">
                                                <span class="px-2 py-1 rounded text-xs text-white {{ $admis ? 'bg-green-600' : 'bg-red-600' }}">
                                                    {{ $admis ? 'Admis' : 'Ajourné' }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-gray-600 mt-2">Aucun étudiant pour cette matière pour le moment.</p>
                    @endif
                </div>
            @endforeach
        @else
            <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded">
                Aucune matière assignée pour le moment.
            </div>
        @endif

        <!-- Back Button -->
        <div class="mt-8">
            <a href="{{ route('dashboard') }}" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
                ← Retour Tableau de Bord
            </a>
        </div>
    </div>
</div>
@endsection
