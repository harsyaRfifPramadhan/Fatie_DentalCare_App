@extends('layouts.admin')
@section('title', 'Pendaftaran Pasien')

@section('content')
<div class="toolbar">
    <form method="GET" action="{{ route('admin.registrations.index') }}">
        <input type="date" name="date" value="{{ $date }}">
        <button class="btn btn-outline btn-sm" type="submit">Tampilkan</button>
    </form>
    <a href="{{ route('admin.registrations.create') }}" class="btn btn-primary btn-sm">+ Pendaftaran Baru</a>
</div>

<section class="panel">
    <div class="panel-head">
        <h2>Daftar Pendaftaran</h2>
        <span>{{ \Illuminate\Support\Carbon::parse($date)->translatedFormat('d M Y') }}</span>
    </div>

    @if ($registrations->isEmpty())
        <div class="empty">Tidak ada pendaftaran pada tanggal ini.</div>
    @else
        <table class="tbl">
            <thead>
                <tr><th>Jam</th><th>Nama Pasien</th><th>Keluhan</th><th>Diagnosa Awal (Naive Bayes)</th><th>Status</th></tr>
            </thead>
            <tbody>
                @foreach ($registrations as $r)
                    <tr>
                        <td>{{ $r->time_label }}</td>
                        <td><b>{{ $r->patient->name }}</b><div class="muted">{{ $r->patient->phone }}</div></td>
                        <td style="max-width:280px">{{ $r->complaint }}</td>
                        <td>
                            <span class="badge">{{ $r->predicted_diagnosis ?? '—' }}</span>
                            @if ($r->confidence !== null)<span class="pct">{{ number_format($r->confidence, 1) }}%</span>@endif
                        </td>
                        <td><span class="badge {{ $r->status === 'selesai' ? '' : 'badge-wait' }}">{{ $r->status === 'selesai' ? 'Selesai' : 'Menunggu' }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</section>
@endsection
