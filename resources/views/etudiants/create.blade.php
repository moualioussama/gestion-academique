@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-2xl">
    <h1 class="text-3xl font-bold mb-6">
        @isset($etudiant)
            Modifier l'étudiant
        @else
            Créer un nouvel étudiant
        @endisset
    </h1>

    <div class="bg-white rounded-lg shadow p-6">
        <form method="POST" action="@isset($etudiant){{ route('etudiants.update', $etudiant->id) }}@else{{ route('etudiants.store') }}@endisset">
            @csrf
            @isset($etudiant)
                @method('PUT')
            @endisset

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Nom</label>
                <input type="text" name="nom" value="{{ old('nom', $etudiant->nom ?? '') }}" 
                       class="w-full px-4 py-2 border rounded @error('nom') border-red-500 @enderror">
                @error('nom')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Prénom</label>
                <input type="text" name="prenom" value="{{ old('prenom', $etudiant->prenom ?? '') }}" 
                       class="w-full px-4 py-2 border rounded @error('prenom') border-red-500 @enderror">
                @error('prenom')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email', $etudiant->email ?? '') }}" 
                       class="w-full px-4 py-2 border rounded @error('email') border-red-500 @enderror">
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Âge</label>
                <input type="number" name="age" value="{{ old('age', $etudiant->age ?? '') }}" 
                       class="w-full px-4 py-2 border rounded @error('age') border-red-500 @enderror">
                @error('age')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Classe</label>
                <select name="classe_id" class="w-full px-4 py-2 border rounded @error('classe_id') border-red-500 @enderror">
                    <option value="">Sélectionner une classe</option>
                    @foreach($classes as $classe)
                        <option value="{{ $classe->id }}" 
                                @if(old('classe_id', $etudiant->classe_id ?? '') == $classe->id) selected @endif>
                            {{ $classe->nom }}
                        </option>
                    @endforeach
                </select>
                @error('classe_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6 border-t pt-6">
                <h2 class="text-xl font-bold mb-4">Matières et Notes</h2>
                <div class="space-y-3">
                    @foreach($matieres as $matiere)
                        @php
                            $pivot = isset($etudiant) ? $etudiant->matieres->find($matiere->id) : null;
                            $checked = $pivot ? true : false;
                            $note = old('note_' . $matiere->id, $pivot->pivot->note ?? '');
                        @endphp
                        <div class="border p-4 rounded">
                            <div class="flex items-center">
                                <input type="checkbox" name="matieres[]" value="{{ $matiere->id }}" 
                                       @if($checked) checked @endif class="mr-3">
                                <label class="flex-1 font-semibold">
                                    {{ $matiere->nom }} (coeff. {{ $matiere->coefficient }})
                                </label>
                                <input type="number" step="0.01" name="note_{{ $matiere->id }}" 
                                       value="{{ $note }}" placeholder="Note" 
                                       class="px-3 py-1 border rounded w-24">
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="flex gap-4">
                <button type="submit" class="flex-1 bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">
                    @isset($etudiant)
                        Mettre à jour
                    @else
                        Créer
                    @endisset
                </button>
                <a href="{{ route('etudiants.index') }}" class="flex-1 bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded text-center">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
