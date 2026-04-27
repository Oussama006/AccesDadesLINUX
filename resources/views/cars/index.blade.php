@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-8">
    <h1 class="text-3xl font-black text-yellow-400 uppercase tracking-widest">Cotxes</h1>
    @auth
        <a href="{{ route('cars.create') }}" class="bg-yellow-500 text-black px-4 py-2 rounded font-bold hover:bg-yellow-400 transition">
            + Nou cotxe
        </a>
    @endauth
</div>

@guest
    <div class="mb-6 bg-yellow-900 border border-yellow-500 text-yellow-200 px-4 py-3 rounded">
        Estàs veient una llista limitada. <a href="{{ route('login') }}" class="underline font-bold">Inicia sessió</a> per veure tots els cotxes.
    </div>
@endguest

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($cars as $car)
        <div class="bg-gray-900 border border-gray-700 rounded-xl p-5 hover:border-yellow-500 transition">
            <div class="flex items-start justify-between mb-2">
                <h2 class="text-xl font-bold text-white">{{ $car->model }}</h2>
                <span class="text-yellow-400 font-black text-lg">{{ number_format($car->price, 0, ',', '.') }} €</span>
            </div>
            <p class="text-gray-400 text-sm mb-1">{{ $car->brand->name ?? '—' }} · {{ $car->year }} · {{ $car->power }} CV</p>
            <div class="flex flex-wrap gap-1 mb-4 mt-2">
                @foreach($car->tags as $tag)
                    <span class="bg-yellow-500 text-black text-xs font-bold px-2 py-0.5 rounded-full">{{ $tag->name }}</span>
                @endforeach
            </div>
            <div class="flex gap-2 text-sm">
                <a href="{{ route('cars.show', $car) }}" class="text-blue-400 hover:underline">Veure</a>
                @auth
                    @can('update', $car)
                        <a href="{{ route('cars.edit', $car) }}" class="text-green-400 hover:underline">Editar</a>
                    @endcan
                    @can('delete', $car)
                        <form method="POST" action="{{ route('cars.destroy', $car) }}" onsubmit="return confirm('Segur?')">
                            @csrf @method('DELETE')
                            <button class="text-red-400 hover:underline">Eliminar</button>
                        </form>
                    @endcan
                @endauth
            </div>
        </div>
    @empty
        <p class="text-gray-500 col-span-3">No hi ha cotxes.</p>
    @endforelse
</div>
@endsection
