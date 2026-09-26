@extends('layouts.app')

@section('content')

<h1>Detail Anggota</h1>

<table>
    <tr>
        <th>ID</th>
        <td>{{ $member['id'] }}</td>
    </tr>

    <tr>
        <th>Nama</th>
        <td>{{ $member['nama'] }}</td>
    </tr>

    <tr>
        <th>NIM</th>
        <td>{{ $member['nim'] }}</td>
    </tr>

    <tr>
        <th>Email</th>
        <td>{{ $member['email'] }}</td>
    </tr>

    <tr>
        <th>Nomor Telepon</th>
        <td>{{ $member['nomor_telepon'] }}</td>
    </tr>

    <tr>
        <th>Alamat</th>
        <td>{{ $member['alamat'] }}</td>
    </tr>

    <tr>
        <th>Status</th>
        <td>{{ $member['status'] }}</td>
    </tr>
</table>

<br>

<a href="{{ route('members.index') }}">Kembali</a>

<a href="{{ route('members.edit', $member['id']) }}">Edit</a>

@endsection