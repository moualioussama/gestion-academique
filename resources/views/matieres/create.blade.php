@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-2xl">
    <h1 class="text-3xl font-bold mb-6">
        @isset($matiere)
            Modifier la matière
        @else
            Créer une nouvelle matière
        @endisset
    </h1>

    <div class="bg-white rounded-lg shadow p-6">
        <form method="POST" action="@isset($matiere){{ route('matieres.update', $matiere->id) }}@else{{ route('matieres.store') }}@endisset">
            @csrf
            @isset($matiere)
                @method('PUT')
            @endisset

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Nom</label>
                <input type="text" name="nom" value="{{ old('nom', $matiere->nom ?? '') }}" 
                       class="w-full px-4 py-2 border rounded @error('nom') border-red-500 @enderror">
                @error('nom')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Coefficient</label>
                <input type="number" name="coefficient" value="{{ old('coefficient', $matiere->coefficient ?? '') }}" 
                       min="1" class="w-full px-4 py-2 border rounded @error('coefficient') border-red-500 @enderror">
                @error('coefficient')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6 border-t pt-6">
                <label class="block text-gray-700 font-bold mb-3">Enseignants</label>
                <div class="space-y-2">
                    @foreach($enseignants as $enseignant)
                        @php
                            $checked = isset($matiere) && $matiere->enseignants->contains($enseignant->id);
                        @endphp
                        <div>
                            <input type="checkbox" name="enseignants[]" value="{{ $enseignant->id }}" 
                                   @if($checked) checked @endif id="enseignant_{{ $enseignant->id }}">
                            <label for="enseignant_{{ $enseignant->id }}" class="ml-2">
                                {{ $enseignant->nom }} ({{ $enseignant->email }})
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="flex gap-4">
                <button type="submit" class="flex-1 bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">
                    @isset($matiere)
                        Mettre à jour
                    @else
                        Créer
                    @endisset
                </button>
                <a href="{{ route('matieres.index') }}" class="flex-1 bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded text-center">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
