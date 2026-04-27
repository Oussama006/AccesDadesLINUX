@extends('layouts.app')

@section('content')
<div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:2rem;">
    <h1 style="font-size:2rem; font-weight:900; color:#facc15; letter-spacing:0.1em; text-transform:uppercase;">🏎 Cotxes</h1>
    @auth
    <a href="{{ route('cars.create') }}" style="background:#eab308; color:#000; padding:0.5rem 1.25rem; border-radius:0.5rem; font-weight:700; text-decoration:none;">+ Nou cotxe</a>
    @endauth
</div>

@guest
<div style="background:#422006; border:1px solid #a16207; color:#fef08a; padding:0.75rem 1rem; border-radius:0.5rem; margin-bottom:1.5rem;">
    Estàs veient una llista limitada. <a href="{{ route('login') }}" style="color:#facc15; font-weight:700;">Inicia sessió</a> per veure tots els cotxes.
</div>
@endguest

<div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(300px, 1fr)); gap:1.5rem;">
    @forelse($cars as $car)
    <div style="background:#111827; border:1px solid #374151; border-radius:1rem; padding:1.5rem; transition:border-color 0.2s;" onmouseover="this.style.borderColor='#eab308'" onmouseout="this.style.borderColor='#374151'">
        <div style="display:flex; justify-content:space-between; align-items:start; margin-bottom:0.5rem;">
            <h2 style="font-size:1.25rem; font-weight:700; color:#fff;">{{ $car->model }}</h2>
            <span style="color:#facc15; font-weight:900; font-size:1.1rem;">{{ number_format($car->price, 0, ',', '.') }} €</span>
        </div>
        <p style="color:#9ca3af; font-size:0.875rem; margin-bottom:0.75rem;">
            🏷 {{ $car->brand->name ?? '—' }} &nbsp;·&nbsp; 📅 {{ $car->year }} &nbsp;·&nbsp; ⚡ {{ $car->power }} CV
        </p>
        <div style="display:flex; flex-wrap:wrap; gap:0.4rem; margin-bottom:1rem;">
            @foreach($car->tags as $tag)
            <span style="background:#854d0e; color:#fef08a; font-size:0.75rem; font-weight:700; padding:0.2rem 0.6rem; border-radius:9999px;">{{ $tag->name }}</span>
            @endforeach
        </div>
        <div style="display:flex; gap:0.75rem; font-size:0.875rem; border-top:1px solid #1f2937; padding-top:0.75rem;">
            <a href="{{ route('cars.show', $car) }}" style="color:#60a5fa; text-decoration:none; font-weight:600;">👁 Veure</a>
            @auth
                @can('update', $car)
                <a href="{{ route('cars.edit', $car) }}" style="color:#34d399; text-decoration:none; font-weight:600;">✏️ Editar</a>
                @endcan
                @can('delete', $car)
                <form method="POST" action="{{ route('cars.destroy', $car) }}" style="margin:0;" onsubmit="return confirm('Segur?')">
                    @csrf @method('DELETE')
                    <button style="background:none; border:none; color:#f87171; cursor:pointer; font-weight:600; padding:0; font-size:0.875rem;">🗑 Eliminar</button>
                </form>
                @endcan
            @endauth
        </div>
    </div>
    @empty
    <p style="color:#6b7280; grid-column:1/-1; text-align:center; padding:3rem;">No hi ha cotxes.</p>
    @endforelse
</div>
@endsection
