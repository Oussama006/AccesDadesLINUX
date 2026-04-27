@extends('layouts.app')

@section('content')
<div style="max-width:600px; margin:0 auto;">
    <h1 style="font-size:2rem; font-weight:900; color:#facc15; letter-spacing:0.1em; text-transform:uppercase; margin-bottom:2rem;">👤 Perfil</h1>

    @if(session('status') === 'profile-updated')
    <div style="background:#14532d; border:1px solid #16a34a; color:#bbf7d0; padding:0.75rem 1rem; border-radius:0.5rem; margin-bottom:1.5rem;">
        Perfil actualitzat correctament!
    </div>
    @endif

    <div style="background:#111827; border:1px solid #374151; border-radius:1rem; padding:2rem; margin-bottom:1.5rem;">
        <h2 style="color:#d1d5db; font-size:1rem; font-weight:700; margin-bottom:1.5rem; text-transform:uppercase; letter-spacing:0.05em;">Informació del compte</h2>
        <form method="POST" action="{{ route('profile.update') }}">
            @csrf @method('PATCH')
            <div style="margin-bottom:1.25rem;">
                <label style="display:block; color:#9ca3af; font-size:0.75rem; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:0.5rem;">Nom</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" style="width:100%; background:#1f2937; border:1px solid #374151; border-radius:0.5rem; padding:0.6rem 0.9rem; color:#fff; font-size:1rem; box-sizing:border-box;" required>
                @error('name')<p style="color:#f87171; font-size:0.8rem; margin-top:0.25rem;">{{ $message }}</p>@enderror
            </div>
            <div style="margin-bottom:1.5rem;">
                <label style="display:block; color:#9ca3af; font-size:0.75rem; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:0.5rem;">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" style="width:100%; background:#1f2937; border:1px solid #374151; border-radius:0.5rem; padding:0.6rem 0.9rem; color:#fff; font-size:1rem; box-sizing:border-box;" required>
                @error('email')<p style="color:#f87171; font-size:0.8rem; margin-top:0.25rem;">{{ $message }}</p>@enderror
            </div>
            <button type="submit" style="background:#eab308; color:#000; padding:0.6rem 1.5rem; border-radius:0.5rem; border:none; font-weight:700; cursor:pointer; font-size:1rem;">Guardar canvis</button>
        </form>
    </div>

    <div style="background:#111827; border:1px solid #374151; border-radius:1rem; padding:2rem;">
        <h2 style="color:#d1d5db; font-size:1rem; font-weight:700; margin-bottom:1.5rem; text-transform:uppercase; letter-spacing:0.05em;">Canviar contrasenya</h2>
        <form method="POST" action="{{ route('password.update') }}">
            @csrf @method('PUT')
            <div style="margin-bottom:1.25rem;">
                <label style="display:block; color:#9ca3af; font-size:0.75rem; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:0.5rem;">Contrasenya actual</label>
                <input type="password" name="current_password" style="width:100%; background:#1f2937; border:1px solid #374151; border-radius:0.5rem; padding:0.6rem 0.9rem; color:#fff; font-size:1rem; box-sizing:border-box;">
                @error('current_password')<p style="color:#f87171; font-size:0.8rem; margin-top:0.25rem;">{{ $message }}</p>@enderror
            </div>
            <div style="margin-bottom:1.25rem;">
                <label style="display:block; color:#9ca3af; font-size:0.75rem; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:0.5rem;">Nova contrasenya</label>
                <input type="password" name="password" style="width:100%; background:#1f2937; border:1px solid #374151; border-radius:0.5rem; padding:0.6rem 0.9rem; color:#fff; font-size:1rem; box-sizing:border-box;">
                @error('password')<p style="color:#f87171; font-size:0.8rem; margin-top:0.25rem;">{{ $message }}</p>@enderror
            </div>
            <div style="margin-bottom:1.5rem;">
                <label style="display:block; color:#9ca3af; font-size:0.75rem; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:0.5rem;">Confirmar nova contrasenya</label>
                <input type="password" name="password_confirmation" style="width:100%; background:#1f2937; border:1px solid #374151; border-radius:0.5rem; padding:0.6rem 0.9rem; color:#fff; font-size:1rem; box-sizing:border-box;">
            </div>
            <button type="submit" style="background:#374151; color:#d1d5db; padding:0.6rem 1.5rem; border-radius:0.5rem; border:none; font-weight:700; cursor:pointer; font-size:1rem;">Canviar contrasenya</button>
        </form>
    </div>
</div>
@endsection
