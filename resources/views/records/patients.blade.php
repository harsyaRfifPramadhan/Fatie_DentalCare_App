@extends('layouts.app')
@section('title', 'Riwayat Pasien')

@section('content')
<div class="toolbar">
    <form method="GET" action="{{ route('records.patients') }}">
        <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama / nomor telepon">
        <button class="btn btn-outline btn-sm" type="submit">Cari</button>
    </form>
</div>

<section class="panel">
    @if ($patients->isEmpty())
        <div class="empty">Pasien tidak ditemukan.</div>
    @else
        <table class="tbl">
            <thead><tr><th>Nama</th><th>Telepon</th><th>Kunjungan</th><th>Kunjungan Terakhir</th><th></th></tr></thead>
            <tbody>
                @foreach ($patients as $p)
                    <tr>
                        <td><b>{{ $p->name }}</b></td>
                        <td>{{ $p->phone }}</td>
                        <td>{{ $p->registrations_count }}</td>
                        <td class="muted">{{ $p->registrations_max_visit_date ? \Illuminate\Support\Carbon::parse($p->registrations_max_visit_date)->translatedFormat('d M Y') : '—' }}</td>
                        <td><a class="btn btn-soft btn-sm" href="{{ route('records.history', $p) }}">Lihat Riwayat</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        @if ($patients->hasPages())<div class="pager">{{ $patients->links() }}</div>@endif
    @endif
</section>
@endsection
