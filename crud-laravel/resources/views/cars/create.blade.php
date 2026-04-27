@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto">
    <h1 class="text-3xl font-black text-yellow-400 uppercase tracking-widest mb-8">Nou Cotxe</h1>
    <form method="POST" action="{{ route('cars.store') }}" class="bg-gray-900 border border-gray-700 rounded-xl p-8 space-y-5">
        @csrf

        <div>
            <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Model *</label>
            <input type="text" name="model" value="{{ old('model') }}" class="w-full bg-gray-800 border border-gray-600 rounded px-3 py-2 text-white focus:border-yellow-500 focus:outline-none" required>
            @error('model') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Potència (CV) *</label>
                <input type="number" name="power" value="{{ old('power') }}" class="w-full bg-gray-800 border border-gray-600 rounded px-3 py-2 text-white focus:border-yellow-500 focus:outline-none" required>
                @error('power') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Any *</label>
                <input type="number" name="year" value="{{ old('year') }}" class="w-full bg-gray-800 border border-gray-600 rounded px-3 py-2 text-white focus:border-yellow-500 focus:outline-none" required>
                @error('year') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Preu (€) *</label>
            <input type="number" step="0.01" name="price" value="{{ old('price') }}" class="w-full bg-gray-800 border border-gray-600 rounded px-3 py-2 text-white focus:border-yellow-500 focus:outline-none" required>
            @error('price') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-xs uppercase tracking-wider text-gray-400 mb-1">Marca *</label>
            <select name="brand_id" class="w-full bg-gray-800 border border-gray-600 rounded px-3 py-2 text-white focus:border-yellow-500 focus:outline-none" required>
                <option value="">-- Selecciona marca --</option>
                @foreach($brands as $brand)
                    <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                @endforeach
            </select>
            @error('brand_id') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-xs uppercase tracking-wider text-gray-400 mb-2">Tags</label>
            <div class="flex flex-wrap gap-3">
                @foreach($tags as $tag)
                    <label class="flex items-center gap-2 text-sm cursor-pointer">
                        <input type="checkbox" name="tags[]" value="{{ $tag->id }}" {{ in_array($tag->id, old('tags', [])) ? 'checked' : '' }} class="accent-yellow-500">
                        {{ $tag->name }}
                    </label>
                @endforeach
            </div>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="bg-yellow-500 text-black font-black px-6 py-2 rounded hover:bg-yellow-400 transition">Crear</button>
            <a href="{{ route('cars.index') }}" class="text-gray-400 hover:text-white px-4 py-2 transition">Cancel·lar</a>
        </div>
    </form>
</div>
@endsection