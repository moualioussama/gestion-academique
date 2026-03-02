@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Gestion des Étudiants</h1>
        <a href="{{ route('etudiants.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">
            + Nouvel Étudiant
        </a>
    </div>

    @if (session('success'))
        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    <!-- Formulaire de recherche et filtrage -->
    <div class="mb-6 bg-white p-6 rounded-lg shadow">
        <form method="GET" action="{{ route('etudiants.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <input type="text" name="search" placeholder="Rechercher par nom ou prénom" 
                       value="{{ request('search') }}" class="w-full px-4 py-2 border rounded">
            </div>
            <div>
                <select name="classe_id" class="w-full px-4 py-2 border rounded">
                    <option value="">Toutes les classes</option>
                    @foreach($classes as $classe)
                        <option value="{{ $classe->id }}" {{ request('classe_id') == $classe->id ? 'selected' : '' }}>
                            {{ $classe->nom }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">
                    Filtrer
                </button>
                <a href="{{ route('etudiants.index') }}" class="flex-1 bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded text-center">
                    Réinitialiser
                </a>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-6 py-3 text-left">
                        <a href="{{ route('etudiants.index', array_merge(request()->query(), ['sort' => 'nom'])) }}" class="text-blue-500 hover:underline">
                            Nom
                        </a>
                    </th>
                    <th class="px-6 py-3 text-left">
                        <a href="{{ route('etudiants.index', array_merge(request()->query(), ['sort' => 'prenom'])) }}" class="text-blue-500 hover:underline">
                            Prénom
                        </a>
                    </th>
                    <th class="px-6 py-3 text-left">Email</th>
                    <th class="px-6 py-3 text-left">Âge</th>
                    <th class="px-6 py-3 text-left">Classe</th>
                    <th class="px-6 py-3 text-left">Moyenne</th>
                    <th class="px-6 py-3 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($etudiants as $etudiant)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">{{ $etudiant->nom }}</td>
                    <td class="px-6 py-4">{{ $etudiant->prenom }}</td>
                    <td class="px-6 py-4">{{ $etudiant->email }}</td>
                    <td class="px-6 py-4">{{ $etudiant->age }}</td>
                    <td class="px-6 py-4">{{ $etudiant->classe->nom ?? 'N/A' }}</td>
                    <td class="px-6 py-4 font-semibold">{{ round($etudiant->moyenne() ?? 0, 2) }}/20</td>
                    <td class="px-6 py-4 text-center">
                        <a href="{{ route('etudiants.show', $etudiant->id) }}" class="text-blue-500 hover:underline">Voir</a>
                        <a href="{{ route('etudiants.edit', $etudiant->id) }}" class="ml-3 text-yellow-500 hover:underline">Éditer</a>
                        <form action="{{ route('etudiants.destroy', $etudiant->id) }}" method="POST" style="display:inline">
                            @csrf 
                            @method('DELETE')
                            <button type="submit" class="ml-3 text-red-500 hover:underline" onclick="return confirm('Êtes-vous sûr ?')">Supprimer</button>
                        </form>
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

    <!-- Pagination -->
    <div class="mt-6">
        {{ $etudiants->appends(request()->query())->links() }}
    </div>
</div>
@endsection
