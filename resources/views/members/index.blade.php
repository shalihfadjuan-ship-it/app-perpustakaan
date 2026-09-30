@extends('layouts.app')

@section('title', 'Daftar Anggota')

@section('content')

<h1>Daftar Anggota</h1>
<p>
    <a href="{{ route('members.create') }}">+ Tambah Anggota</a>
</p>
{{-- Form pencarian --}}
<form action="{{ route('members.index') }}" method="GET">

    <input
        type="text"
        name="search"
        placeholder="Cari nama anggota..."
        value="{{ request('search') }}">
    <button type="submit">Cari</button>
    @if(request('search'))
    <a href="{{ route('members.index') }}">Reset</a>
    @endif

</form>
<br>
<table border="1" cellpadding="8" cellspacing="0">

    <thead>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>NIM</th>
            <th>Email</th>
            <th>No. Telepon</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($members as $member)
        <tr>
            <td>{{ $member['id'] }}</td>
            <td>{{ $member['nama'] }}</td>
            <td>{{ $member['nim'] }}</td>
            <td>{{ $member['email'] }}</td>
            <td>{{ $member['nomor_telepon'] }}</td>
            <td>{{ ucfirst($member['status']) }}</td>
            <td>
                {{-- Tombol Detail --}}
                <a href="{{ route('members.show', $member['id']) }}">
                    Detail
                </a>

                |

                {{-- Tombol Edit --}}
                <a href="{{ route('members.edit', $member['id']) }}">
                    Edit
                </a>

                |

                {{-- Tombol Hapus --}}
                <form
                    action="{{ route('members.destroy', $member['id']) }}"
                    method="POST"
                    style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7">
                Belum ada data anggota.
            </td>
        </tr>
        @endforelse
    </tbody>
</table>
<br>

{{-- Pagination --}}
{{ $members->appends(request()->query())->links() }}

@endsection