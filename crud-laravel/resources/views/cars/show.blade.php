@extends('layouts.app')

@section('content')
<div style="max-width:700px; margin:0 auto;">
    <a href="{{ route('cars.index') }}" style="color:#facc15; text-decoration:none; font-size:0.875rem; display:inline-block; margin-bottom:1.5rem;">← Tornar</a>

    <div style="background:#111827; border:1px solid #374151; border-radius:1rem; padding:2.5rem;">
        
        <div style="display:flex; justify-content:space-between; align-items:start; margin-bottom:1.5rem;">
            <div>
                <h1 style="font-size:2.5rem; font-weight:900; color:#fff; margin:0 0 0.25rem 0;">{{ $car->model }}</h1>
                <span style="color:#9ca3af; font-size:0.875rem;">{{ $car->brand->name ?? '—' }}</span>
            </div>
            <span style="color:#facc15; font-weight:900; font-size:2rem;">{{ number_format($car->price, 0, ',', '.') }} €</span>
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.5rem; margin-bottom:1.5rem; background:#1f2937; border-radius:0.75rem; padding:1.5rem;">
            <div>
                <p style="color:#6b7280; font-size:0.7rem; text-transform:uppercase; letter-spacing:0.1em; margin:0 0 0.25rem 0;">Marca</p>
                <p style="color:#fff; font-weight:700; font-size:1.1rem; margin:0;">{{ $car->brand->name ?? '—' }}</p>
            </div>
            <div>
                <p style="color:#6b7280; font-size:0.7rem; text-transform:uppercase; letter-spacing:0.1em; margin:0 0 0.25rem 0;">Any</p>
                <p style="color:#fff; font-weight:700; font-size:1.1rem; margin:0;">{{ $car->year }}</p>
            </div>
            <div>
                <p style="color:#6b7280; font-size:0.7rem; text-transform:uppercase; letter-spacing:0.1em; margin:0 0 0.25rem 0;">Potència</p>
                <p style="color:#fff; font-weight:700; font-size:1.1rem; margin:0;">⚡ {{ $car->power }} CV</p>
            </div>
            <div>
                <p style="color:#6b7280; font-size:0.7rem; text-transform:uppercase; letter-spacing:0.1em; margin:0 0 0.25rem 0;">Propietari</p>
                <p style="color:#fff; font-weight:700; font-size:1.1rem; margin:0;">👤 {{ $car->user->name ?? '—' }}</p>
            </div>
        </div>

        @if($car->tags->count())
        <div style="margin-bottom:1.5rem;">
            <p style="color:#6b7280; font-size:0.7rem; text-transform:uppercase; letter-spacing:0.1em; margin:0 0 0.75rem 0;">Tags</p>
            <div style="display:flex; flex-wrap:wrap; gap:0.5rem;">
                @foreach($car->tags as $tag)
                <span style="background:#854d0e; color:#fef08a; font-size:0.875rem; font-weight:700; padding:0.3rem 0.9rem; border-radius:9999px;">{{ $tag->name }}</span>
                @endforeach
            </div>
        </div>
        @endif

        @auth
        @can('update', $car)
        <div style="display:flex; gap:0.75rem; border-top:1px solid #374151; padding-top:1.5rem;">
            <a href="{{ route('cars.edit', $car) }}" style="background:#065f46; color:#6ee7b7; padding:0.6rem 1.5rem; border-radius:0.5rem; text-decoration:none; font-weight:700;">✏️ Editar</a>
            @can('delete', $car)
            <form method="POST" action="{{ route('cars.destroy', $car) }}" onsubmit="return confirm('Segur que vols eliminar aquest cotxe?')">
                @csrf @method('DELETE')
                <button style="background:#7f1d1d; color:#fca5a5; padding:0.6rem 1.5rem; border-radius:0.5rem; border:none; cursor:pointer; font-weight:700;">🗑 Eliminar</button>
            </form>
            @endcan
        </div>
        @endcan
        @endauth
    </div>
</div>
@endsection
