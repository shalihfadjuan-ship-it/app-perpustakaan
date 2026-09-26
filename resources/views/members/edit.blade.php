@extends('layouts.app')

@section('content')

<h1>Edit Anggota</h1>

<form action="{{ route('members.update', $member['id']) }}" method="POST">

    @csrf
    @method('PUT')

    <div>
        <label for="nama">Nama</label>

        <input type="text"
               id="nama"
               name="nama"
               value="{{ old('nama', $member['nama']) }}">

        @error('nama')
            <div>{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label for="nim">NIM</label>

        <input type="text"
               id="nim"
               name="nim"
               value="{{ old('nim', $member['nim']) }}">

        @error('nim')
            <div>{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label for="email">Email</label>

        <input type="email"
               id="email"
               name="email"
               value="{{ old('email', $member['email']) }}">

        @error('email')
            <div>{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label for="nomor_telepon">Nomor Telepon</label>

        <input type="text"
               id="nomor_telepon"
               name="nomor_telepon"
               value="{{ old('nomor_telepon', $member['nomor_telepon']) }}">

        @error('nomor_telepon')
            <div>{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label for="alamat">Alamat</label>

        <textarea id="alamat"
                  name="alamat">{{ old('alamat', $member['alamat']) }}</textarea>

        @error('alamat')
            <div>{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label for="status">Status</label>

        <select id="status" name="status">

            <option value="aktif"
                @selected(old('status', $member['status']) === 'aktif')>
                Aktif
            </option>

            <option value="nonaktif"
                @selected(old('status', $member['status']) === 'nonaktif')>
                Nonaktif
            </option>

        </select>

        @error('status')
            <div>{{ $message }}</div>
        @enderror
    </div>

    <button type="submit">Update</button>

    <a href="{{ route('members.index') }}">Batal</a>

</form>

@endsection