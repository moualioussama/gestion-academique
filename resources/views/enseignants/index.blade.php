@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Gestion des Enseignants</h1>
        <a href="{{ route('enseignants.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">
            + Nouvel Enseignant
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
                    <th class="px-6 py-3 text-left">Email</th>
                    <th class="px-6 py-3 text-left">Spécialité</th>
                    <th class="px-6 py-3 text-left">Matières</th>
                    <th class="px-6 py-3 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($enseignants as $enseignant)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 font-semibold">{{ $enseignant->nom }}</td>
                    <td class="px-6 py-4">{{ $enseignant->email }}</td>
                    <td class="px-6 py-4">{{ $enseignant->specialite }}</td>
                    <td class="px-6 py-4">{{ $enseignant->matieres_count }}</td>
                    <td class="px-6 py-4 text-center">
                        <a href="{{ route('enseignants.show', $enseignant->id) }}" class="text-blue-500 hover:underline">Voir</a>
                        <a href="{{ route('enseignants.edit', $enseignant->id) }}" class="ml-3 text-yellow-500 hover:underline">Éditer</a>
                        <form action="{{ route('enseignants.destroy', $enseignant->id) }}" method="POST" style="display:inline">
                            @csrf 
                            @method('DELETE')
                            <button type="submit" class="ml-3 text-red-500 hover:underline" onclick="return confirm('Êtes-vous sûr ?')">Supprimer</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                        Aucun enseignant trouvé.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $enseignants->links() }}
    </div>
</div>
@endsection
