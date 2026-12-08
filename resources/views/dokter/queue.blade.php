@extends('layouts.app')
@section('title', 'Antrean Pasien')

@section('content')
<div class="kpis">
    <div class="kpi"><small>Pasien Hari Ini</small><strong>{{ $queue->count() }}</strong></div>
    <div class="kpi"><small>Menunggu</small><strong>{{ $waitingCount }}</strong></div>
    <div class="kpi"><small>Selesai</small><strong>{{ $doneCount }}</strong></div>
    <div class="kpi"><small>Pasien Berikutnya</small>
        <strong class="kpi-text">{{ $next ? \Illuminate\Support\Str::words($next->patient->name, 2, '') . ' · ' . $next->time_label : '—' }}</strong></div>
</div>

<div class="toolbar">
    <form method="GET" action="{{ route('dokter.index') }}">
        <input type="date" name="date" value="{{ $date }}">
        <button class="btn btn-outline btn-sm" type="submit">Tampilkan</button>
    </form>
    @if ($date !== now()->toDateString())
        <a href="{{ route('dokter.index') }}" class="btn btn-outline btn-sm">Kembali ke hari ini</a>
    @endif
</div>

<section class="panel">
    <div class="panel-head">
        <h2>Rekomendasi Diagnosa Awal (Naive Bayes)</h2>
        <span>{{ \Illuminate\Support\Carbon::parse($date)->translatedFormat('d M Y') }}</span>
    </div>
    @if ($queue->isEmpty())
        <div class="empty">Belum ada pasien terdaftar pada tanggal ini.</div>
    @else
        <table class="tbl">
            <thead><tr><th>No</th><th>Jam</th><th>Nama Pasien</th><th>Keluhan</th><th>Diagnosa Awal</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @foreach ($queue as $i => $r)
                    <tr class="{{ $next && $next->id === $r->id ? 'row-next' : '' }}">
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $r->time_label }}</td>
                        <td><b>{{ $r->patient->name }}</b></td>
                        <td style="max-width:300px">{{ $r->complaint }}</td>
                        <td>@include('partials.prediction', ['reg' => $r])</td>
                        <td>@include('partials.status', ['status' => $r->status])</td>
                        <td><a href="{{ route('dokter.examine', $r) }}" class="btn btn-soft btn-sm">{{ $r->isDone() ? 'Lihat' : 'Periksa' }}</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</section>
@endsection
