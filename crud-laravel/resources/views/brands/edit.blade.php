@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto">
    <h1 class="text-3xl font-black text-yellow-400 uppercase tracking-widest mb-8">Editar Marca</h1>
    <form method="POST" action="{{ route('brands.update', $brand) }}" class="bg-gray-900 border border-gray-700 rounded-xl p-8 space-y-5">
        @csrf @method('PUT')
        <div>
            <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Nom de la marca *</label>
            <input type="text" name="name" value="{{ old('name', $brand->name) }}" class="w-full bg-gray-800 border border-gray-600 rounded px-3 py-2 text-white focus:border-yellow-500 focus:outline-none" required>
            @error('name') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="bg-yellow-500 text-black font-black px-6 py-2 rounded hover:bg-yellow-400 transition">Actualitzar</button>
            <a href="{{ route('brands.index') }}" class="text-gray-400 hover:text-white px-4 py-2 transition">Cancel·lar</a>
        </div>
    </form>
</div>
@endsection