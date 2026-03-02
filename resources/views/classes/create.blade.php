@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-2xl">
    <h1 class="text-3xl font-bold mb-6">
        @isset($classe)
            Modifier la classe
        @else
            Créer une nouvelle classe
        @endisset
    </h1>

    <div class="bg-white rounded-lg shadow p-6">
        <form method="POST" action="@isset($classe){{ route('classes.update', $classe->id) }}@else{{ route('classes.store') }}@endisset">
            @csrf
            @isset($classe)
                @method('PUT')
            @endisset

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Nom</label>
                <input type="text" name="nom" value="{{ old('nom', $classe->nom ?? '') }}" 
                       class="w-full px-4 py-2 border rounded @error('nom') border-red-500 @enderror">
                @error('nom')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Niveau</label>
                <input type="text" name="niveau" value="{{ old('niveau', $classe->niveau ?? '') }}" 
                       placeholder="Ex: 1ère année, L2, etc." class="w-full px-4 py-2 border rounded @error('niveau') border-red-500 @enderror">
                @error('niveau')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-4">
                <button type="submit" class="flex-1 bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">
                    @isset($classe)
                        Mettre à jour
                    @else
                        Créer
                    @endisset
                </button>
                <a href="{{ route('classes.index') }}" class="flex-1 bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded text-center">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
