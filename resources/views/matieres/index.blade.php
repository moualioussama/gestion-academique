@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Gestion des Matières</h1>
        <a href="{{ route('matieres.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">
            + Nouvelle Matière
        </a>
    </div>

    @if (session('success'))
        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-6 py-3 text-left">Nom</th>
                    <th class="px-6 py-3 text-left">Coefficient</th>
                    <th class="px-6 py-3 text-left">Enseignants</th>
                    <th class="px-6 py-3 text-left">Étudiants</th>
                    <th class="px-6 py-3 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($matieres as $matiere)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 font-semibold">{{ $matiere->nom }}</td>
                    <td class="px-6 py-4">{{ $matiere->coefficient }}</td>
                    <td class="px-6 py-4">{{ $matiere->enseignants_count }}</td>
                    <td class="px-6 py-4">{{ $matiere->etudiants_count }}</td>
                    <td class="px-6 py-4 text-center">
                        <a href="{{ route('matieres.show', $matiere->id) }}" class="text-blue-500 hover:underline">Voir</a>
                        <a href="{{ route('matieres.edit', $matiere->id) }}" class="ml-3 text-yellow-500 hover:underline">Éditer</a>
                        <form action="{{ route('matieres.destroy', $matiere->id) }}" method="POST" style="display:inline">
                            @csrf 
                            @method('DELETE')
                            <button type="submit" class="ml-3 text-red-500 hover:underline" onclick="return confirm('Êtes-vous sûr ?')">Supprimer</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                        Aucune matière trouvée.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $matieres->links() }}
    </div>
</div>
@endsection
