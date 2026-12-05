@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<h1>Profil Saya</h1>

<div class="profile-info">
    <p>
        <strong>Nama:</strong>
        {{ auth()->user()->name }}
    </p>

    <p>
        <strong>Email:</strong>
        {{ auth()->user()->email }}
    </p>

    <p>
        <strong>Role:</strong>
        {{ ucfirst(auth()->user()->role) }}
    </p>
</div>

<hr>

<h2>Ganti Password</h2>

@if (session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<form action="{{ route('profile.password.update') }}" method="POST">
    @csrf
    @method('PUT')

    <div>
        <label for="password_lama">Password Lama</label>
        <input
            type="password"
            name="password_lama"
            id="password_lama"
            required>

        @error('password_lama')
        <p class="error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="password_baru">Password Baru</label>
        <input
            type="password"
            name="password_baru"
            id="password_baru"
            required>

        @error('password_baru')
        <p class="error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="password_baru_confirmation">
            Konfirmasi Password Baru
        </label>
        <input
            type="password"
            name="password_baru_confirmation"
            id="password_baru_confirmation"
            required>
    </div>

    <button type="submit" class="btn">
        Perbarui Password
    </button>
</form>

@endsection