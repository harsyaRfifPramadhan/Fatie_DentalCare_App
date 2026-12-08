@extends('layouts.admin')
@section('title', 'Data Pasien')

@section('content')
<div class="toolbar">
    <form method="GET" action="{{ route('admin.patients.index') }}">
        <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama / nomor telepon">
        <button class="btn btn-outline btn-sm" type="submit">Cari</button>
    </form>
    <a href="{{ route('admin.registrations.create') }}" class="btn btn-primary btn-sm">+ Pendaftaran Baru</a>
</div>

<section class="panel">
    @if ($patients->isEmpty())
        <div class="empty">Belum ada data pasien.</div>
    @else
        <table class="tbl">
            <thead><tr><th>Nama</th><th>Telepon</th><th>Kunjungan</th><th>Terdaftar</th><th></th></tr></thead>
            <tbody>
                @foreach ($patients as $p)
                    <tr>
                        <td><b>{{ $p->name }}</b></td>
                        <td>{{ $p->phone }}</td>
                        <td>{{ $p->registrations_count }}</td>
                        <td class="muted">{{ $p->created_at->translatedFormat('d M Y') }}</td>
                        <td>
                            <div class="actions">
                                <a class="btn btn-soft btn-sm" href="{{ route('records.history', $p) }}">Riwayat</a>
                                <a class="btn btn-outline btn-sm" href="{{ route('admin.patients.edit', $p) }}">Ubah</a>
                                <form method="POST" action="{{ route('admin.patients.destroy', $p) }}" onsubmit="return confirm('Hapus pasien ini beserta seluruh riwayat pendaftarannya?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        @if ($patients->hasPages())
            <div class="pager">{{ $patients->links() }}</div>
        @endif
    @endif
</section>
@endsection
