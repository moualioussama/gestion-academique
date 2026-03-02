@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-2xl">
    <h1 class="text-3xl font-bold mb-6">
        @isset($enseignant)
            Modifier l'enseignant
        @else
            Créer un nouvel enseignant
        @endisset
    </h1>

    <div class="bg-white rounded-lg shadow p-6">
        <form method="POST" action="@isset($enseignant){{ route('enseignants.update', $enseignant->id) }}@else{{ route('enseignants.store') }}@endisset">
            @csrf
            @isset($enseignant)
                @method('PUT')
            @endisset

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Nom</label>
                <input type="text" name="nom" value="{{ old('nom', $enseignant->nom ?? '') }}" 
                       class="w-full px-4 py-2 border rounded @error('nom') border-red-500 @enderror">
                @error('nom')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email', $enseignant->email ?? '') }}" 
                       class="w-full px-4 py-2 border rounded @error('email') border-red-500 @enderror">
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Spécialité</label>
                <input type="text" name="specialite" value="{{ old('specialite', $enseignant->specialite ?? '') }}" 
                       class="w-full px-4 py-2 border rounded @error('specialite') border-red-500 @enderror">
                @error('specialite')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6 border-t pt-6">
                <label class="block text-gray-700 font-bold mb-3">Matières enseignées</label>
                <div class="space-y-2">
                    @foreach($matieres as $matiere)
                        @php
                            $checked = isset($enseignant) && $enseignant->matieres->contains($matiere->id);
                        @endphp
                        <div>
                            <input type="checkbox" name="matieres[]" value="{{ $matiere->id }}" 
                                   @if($checked) checked @endif id="matiere_{{ $matiere->id }}">
                            <label for="matiere_{{ $matiere->id }}" class="ml-2">
                                {{ $matiere->nom }} (coeff. {{ $matiere->coefficient }})
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="flex gap-4">
                <button type="submit" class="flex-1 bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">
                    @isset($enseignant)
                        Mettre à jour
                    @else
                        Créer
                    @endisset
                </button>
                <a href="{{ route('enseignants.index') }}" class="flex-1 bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded text-center">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
