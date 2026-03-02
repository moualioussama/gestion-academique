@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="bg-white rounded-lg shadow p-6">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Mes Notes</h1>

        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <!-- Student Info -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div class="bg-blue-50 p-4 rounded">
                <h2 class="text-lg font-semibold text-gray-900">Informations Personnelles</h2>
                <p class="text-gray-700 mt-2"><strong>Nom:</strong> {{ $etudiant->nom }} {{ $etudiant->prenom }}</p>
                <p class="text-gray-700"><strong>Email:</strong> {{ $etudiant->email }}</p>
                <p class="text-gray-700"><strong>Classe:</strong> {{ $etudiant->classe->nom }}</p>
            </div>

            <div class="bg-purple-50 p-4 rounded">
                <h2 class="text-lg font-semibold text-gray-900">Résumé Académique</h2>
                @php
                    $moyenne = $etudiant->moyenne();
                    $admis = $moyenne >= 10;
                    $mention = '';
                    if ($moyenne >= 16) {
                        $mention = 'Très Bien';
                    } elseif ($moyenne >= 14) {
                        $mention = 'Bien';
                    } elseif ($moyenne >= 12) {
                        $mention = 'Assez Bien';
                    } elseif ($moyenne >= 10) {
                        $mention = 'Passable';
                    }
                @endphp
                <p class="text-gray-700 mt-2"><strong>Moyenne:</strong> 
                    <span class="text-2xl font-bold {{ $admis ? 'text-green-600' : 'text-red-600' }}">
                        {{ number_format($moyenne ?? 0, 2) }}/20
                    </span>
                </p>
                <p class="text-gray-700"><strong>Statut:</strong> 
                    <span class="px-3 py-1 rounded text-white {{ $admis ? 'bg-green-600' : 'bg-red-600' }}">
                        {{ $admis ? 'Admis' : 'Ajourné' }}
                    </span>
                </p>
                @if($mention)
                    <p class="text-gray-700 mt-2"><strong>Mention:</strong> {{ $mention }}</p>
                @endif
            </div>
        </div>

        <!-- Grades Table -->
        <div class="mt-8">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Détail des Notes</h2>
            @if($etudiant->matieres->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full border-collapse border border-gray-300">
                        <thead class="bg-gray-200">
                            <tr>
                                <th class="border border-gray-300 px-4 py-2 text-left">Matière</th>
                                <th class="border border-gray-300 px-4 py-2 text-center">Coefficient</th>
                                <th class="border border-gray-300 px-4 py-2 text-center">Note</th>
                                <th class="border border-gray-300 px-4 py-2 text-center">Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($etudiant->matieres as $matiere)
                                @php
                                    $note = $matiere->pivot->note;
                                    $admisMatiere = $note >= 10;
                                @endphp
                                <tr class="hover:bg-gray-50">
                                    <td class="border border-gray-300 px-4 py-2">{{ $matiere->nom }}</td>
                                    <td class="border border-gray-300 px-4 py-2 text-center">{{ $matiere->coefficient }}</td>
                                    <td class="border border-gray-300 px-4 py-2 text-center font-semibold">
                                        <span class="{{ $admisMatiere ? 'text-green-600' : 'text-red-600' }}">
                                            {{ $note ?? '-' }}/20
                                        </span>
                                    </td>
                                    <td class="border border-gray-300 px-4 py-2 text-center">
                                        <span class="px-2 py-1 rounded text-xs text-white {{ $admisMatiere ? 'bg-green-600' : 'bg-red-600' }}">
                                            {{ $admisMatiere ? 'Admis' : 'Ajourné' }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Action Buttons -->
                <div class="mt-6 flex gap-4">
                    <a href="{{ route('releve.pdf', $etudiant->id) }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        📄 Télécharger Relevé PDF
                    </a>
                    <a href="{{ route('dashboard') }}" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
                        ← Retour
                    </a>
                </div>
            @else
                <p class="text-gray-600">Aucune matière assignée pour le moment.</p>
            @endif
        </div>
    </div>
</div>
@endsection
