@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6">Classement Général des Étudiants</h1>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gradient-to-r from-blue-500 to-purple-600 text-white">
                <tr>
                    <th class="px-6 py-4 text-left font-semibold">Rang</th>
                    <th class="px-6 py-4 text-left font-semibold">Nom</th>
                    <th class="px-6 py-4 text-left font-semibold">Prénom</th>
                    <th class="px-6 py-4 text-left font-semibold">Classe</th>
                    <th class="px-6 py-4 text-center font-semibold">Moyenne</th>
                    <th class="px-6 py-4 text-center font-semibold">Mention</th>
                    <th class="px-6 py-4 text-center font-semibold">État</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($etudiants as $index => $e)
                <tr class="hover:bg-gray-50 @if($index == 0) bg-yellow-50 @endif">
                    <td class="px-6 py-4">
                        @if($index == 0)
                            <span class="text-2xl">🥇</span>
                        @elseif($index == 1)
                            <span class="text-2xl">🥈</span>
                        @elseif($index == 2)
                            <span class="text-2xl">🥉</span>
                        @else
                            {{ $index + 1 }}
                        @endif
                    </td>
                    <td class="px-6 py-4 font-semibold">{{ $e->nom }}</td>
                    <td class="px-6 py-4">{{ $e->prenom }}</td>
                    <td class="px-6 py-4">{{ $e->classe->nom ?? 'N/A' }}</td>
                    <td class="px-6 py-4 text-center">
                        <span class="font-bold text-lg">{{ round($e->moyenne ?? 0, 2) }}/20</span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        @if($e->moyenne >= 16)
                            <span class="text-sm font-semibold text-yellow-600">Très bien</span>
                        @elseif($e->moyenne >= 14)
                            <span class="text-sm font-semibold text-blue-600">Bien</span>
                        @elseif($e->moyenne >= 12)
                            <span class="text-sm font-semibold text-green-600">Assez bien</span>
                        @elseif($e->moyenne >= 10)
                            <span class="text-sm font-semibold text-gray-600">Passable</span>
                        @else
                            <span class="text-sm font-semibold text-red-600">Insuffisant</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-center">
                        @if($index == 0)
                            <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-sm font-semibold">Major</span>
                        @elseif($e->moyenne >= 10)
                            <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-semibold">✓ Admis</span>
                        @else
                            <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-sm font-semibold">✗ Ajourné</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                        Aucun étudiant trouvé.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Statistics Footer -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-bold mb-2">Total Étudiants</h3>
            <p class="text-3xl font-bold text-blue-600">{{ $etudiants->count() }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-bold mb-2">Étudiants Admis</h3>
            <p class="text-3xl font-bold text-green-600">{{ $etudiants->filter(fn($e) => $e->moyenne >= 10)->count() }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-bold mb-2">Étudiants en Rattrapage</h3>
            <p class="text-3xl font-bold text-red-600">{{ $etudiants->filter(fn($e) => $e->moyenne < 10)->count() }}</p>
        </div>
    </div>
</div>
@endsection
