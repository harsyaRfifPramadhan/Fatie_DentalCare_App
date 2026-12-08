@extends('layouts.app')
@section('title', 'Laporan Medis')

@section('content')
@php($q = ['from' => $from, 'to' => $to, 'status' => $status])
<div class="toolbar">
    <form method="GET" action="{{ route('admin.reports.index') }}">
        <input type="date" name="from" value="{{ $from }}" title="Dari tanggal">
        <input type="date" name="to" value="{{ $to }}" title="Sampai tanggal">
        <select name="status">
            <option value="">Semua status</option>
            <option value="selesai" @selected($status === 'selesai')>Selesai</option>
            <option value="menunggu" @selected($status === 'menunggu')>Menunggu</option>
        </select>
        <button class="btn btn-outline btn-sm" type="submit">Tampilkan</button>
    </form>
    <div class="actions">
        <a href="{{ route('admin.reports.export', $q) }}" class="btn btn-outline btn-sm">Ekspor Excel (CSV)</a>
        <a href="{{ route('admin.reports.print', $q) }}" target="_blank" class="btn btn-primary btn-sm">Cetak Laporan</a>
    </div>
</div>

<div class="kpis">
    <div class="kpi"><small>Total Kunjungan</small><strong>{{ $total }}</strong></div>
    <div class="kpi"><small>Pasien Unik</small><strong>{{ $patientCount }}</strong></div>
    <div class="kpi"><small>Selesai Diperiksa</small><strong>{{ $doneCount }}<em>/ {{ $total }}</em></strong></div>
    <div class="kpi"><small>Kesesuaian Naive Bayes</small><strong>{{ $accuracy === null ? '—' : number_format($accuracy, 1, ',', '.') . '%' }}</strong>
        <em class="hint">{{ $match }} dari {{ $doneCount }} diagnosa awal = tindakan final</em></div>
</div>

<div class="cols">
    <section class="panel">
        <div class="panel-head"><h2>Detail Kunjungan</h2><span>{{ \Illuminate\Support\Carbon::parse($from)->translatedFormat('d M Y') }} – {{ \Illuminate\Support\Carbon::parse($to)->translatedFormat('d M Y') }}</span></div>
        @if ($rows->isEmpty())
            <div class="empty">Tidak ada kunjungan pada periode ini.</div>
        @else
            <table class="tbl">
                <thead><tr><th>Tanggal</th><th>Pasien</th><th>Diagnosa Awal</th><th>Tindakan Final</th><th>Status</th></tr></thead>
                <tbody>
                    @foreach ($rows as $r)
                        <tr>
                            <td style="white-space:nowrap">{{ $r->visit_date->translatedFormat('d M Y') }}<div class="muted">{{ $r->time_label }}</div></td>
                            <td><b>{{ $r->patient->name }}</b><div class="muted">{{ \Illuminate\Support\Str::limit($r->complaint, 60) }}</div></td>
                            <td>@include('partials.prediction', ['reg' => $r])</td>
                            <td>
                                @if ($r->medicalRecord)
                                    <b>{{ $r->medicalRecord->final_action }}</b>
                                    @unless ($r->medicalRecord->is_match)<div class="muted" style="color:var(--red)">berbeda dari prediksi</div>@endunless
                                @else <span class="muted">—</span> @endif
                            </td>
                            <td>@include('partials.status', ['status' => $r->status])</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </section>

    <section class="panel">
        <div class="panel-head"><h2>Rekap per Kategori</h2></div>
        <table class="tbl">
            <thead><tr><th>Kategori</th><th>Prediksi NB</th><th>Tindakan Final</th></tr></thead>
            <tbody>
                @foreach ($perDiagnosis as $d => $c)
                    <tr><td>{{ $d }}</td><td>{{ $c['predicted'] }}</td><td>{{ $c['final'] }}</td></tr>
                @endforeach
            </tbody>
        </table>
        <div class="panel-body"><p class="hint" style="margin:0">Kesesuaian = persentase kunjungan yang tindakan final dokternya sama dengan diagnosa awal Naive Bayes. Dapat dipakai sebagai gambaran akurasi sistem pada data nyata.</p></div>
    </section>
</div>
@endsection
