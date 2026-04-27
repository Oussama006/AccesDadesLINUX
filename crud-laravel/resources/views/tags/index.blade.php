@extends('layouts.app')

@section('content')
<div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:2rem;">
    <h1 style="font-size:2rem; font-weight:900; color:#facc15; letter-spacing:0.1em; text-transform:uppercase;">Tags</h1>
    <a href="{{ route('tags.create') }}" style="background:#eab308; color:#000; padding:0.5rem 1.25rem; border-radius:0.5rem; font-weight:700; text-decoration:none;">+ Nou Tag</a>
</div>

<div style="background:#111827; border:1px solid #374151; border-radius:1rem; overflow:hidden;">
    <table style="width:100%; border-collapse:collapse; font-size:0.95rem;">
        <thead style="background:#1f2937;">
            <tr>
                <th style="padding:1rem 1.5rem; text-align:left; color:#9ca3af; font-size:0.75rem; text-transform:uppercase; letter-spacing:0.1em;">#</th>
                <th style="padding:1rem 1.5rem; text-align:left; color:#9ca3af; font-size:0.75rem; text-transform:uppercase; letter-spacing:0.1em;">Nom</th>
                <th style="padding:1rem 1.5rem; text-align:center; color:#9ca3af; font-size:0.75rem; text-transform:uppercase; letter-spacing:0.1em;">Cotxes</th>
                <th style="padding:1rem 1.5rem; text-align:right; color:#9ca3af; font-size:0.75rem; text-transform:uppercase; letter-spacing:0.1em;">Accions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tags as $tag)
            <tr style="border-top:1px solid #1f2937;">
                <td style="padding:1rem 1.5rem; color:#6b7280;">{{ $tag->id }}</td>
                <td style="padding:1rem 1.5rem;">
                    <span style="background:#854d0e; color:#fef08a; padding:0.3rem 0.9rem; border-radius:9999px; font-weight:700; font-size:0.875rem;">{{ $tag->name }}</span>
                </td>
                <td style="padding:1rem 1.5rem; text-align:center;">
                    <span style="background:#1f2937; border:1px solid #374151; color:#facc15; padding:0.25rem 0.75rem; border-radius:9999px; font-weight:700; font-size:0.875rem;">{{ $tag->cars_count }} cotxes</span>
                </td>
                <td style="padding:1rem 1.5rem; text-align:right;">
                    <a href="{{ route('tags.edit', $tag) }}" style="background:#065f46; color:#6ee7b7; padding:0.4rem 1rem; border-radius:0.375rem; text-decoration:none; font-weight:600; margin-right:0.5rem; font-size:0.875rem;">✏️ Editar</a>
                    <form method="POST" action="{{ route('tags.destroy', $tag) }}" style="display:inline;" onsubmit="return confirm('Eliminar tag?')">
                        @csrf @method('DELETE')
                        <button style="background:#7f1d1d; color:#fca5a5; padding:0.4rem 1rem; border-radius:0.375rem; border:none; cursor:pointer; font-weight:600; font-size:0.875rem;">🗑 Eliminar</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="4" style="padding:3rem; text-align:center; color:#6b7280;">No hi ha tags.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
