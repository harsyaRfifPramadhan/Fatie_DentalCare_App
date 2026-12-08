@extends('layouts.print')
@section('title', 'Laporan Medis')

@section('content')
<h2>Laporan Medis Pasien</h2>
<p class="sub">Periode {{ \Illuminate\Support\Carbon::parse($from)->translatedFormat('d F Y') }} s.d. {{ \Illuminate\Support\Carbon::parse($to)->translatedFormat('d F Y') }}@if ($status) · Status: {{ ucfirst($status) }}@endif</p>

<table class="info">
    <tr><td style="width:170px">Total kunjungan</td><td>: {{ $total }} ({{ $patientCount }} pasien)</td><td style="width:200px">Selesai / menunggu</td><td>: {{ $doneCount }} / {{ $waitingCount }}</td></tr>
    <tr><td>Kesesuaian Naive Bayes</td><td>: {{ $accuracy === null ? '—' : number_format($accuracy, 2, ',', '.') . '%' }} ({{ $match }}/{{ $doneCount }})</td><td></td><td></td></tr>
</table>

<table>
    <thead><tr><th>No</th><th>Tanggal</th><th>Nama Pasien</th><th>Keluhan</th><th>Diagnosa Awal (NB)</th><th>Tindakan Final</th><th>Catatan Dokter</th><th>Status</th></tr></thead>
    <tbody>
        @forelse ($rows as $i => $r)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td style="white-space:nowrap">{{ $r->visit_date->format('d/m/Y') }} {{ $r->time_label }}</td>
                <td>{{ $r->patient->name }}<div class="muted">{{ $r->patient->phone }}</div></td>
                <td>{{ $r->complaint }}</td>
                <td>{{ $r->predicted_diagnosis ?? '—' }}@if ($r->confidence !== null) ({{ number_format($r->confidence, 1, ',', '.') }}%)@endif</td>
                <td>{{ $r->medicalRecord->final_action ?? '—' }}</td>
                <td>{{ $r->medicalRecord->doctor_notes ?? '' }}</td>
                <td>{{ $r->isDone() ? 'Selesai' : 'Menunggu' }}</td>
            </tr>
        @empty
            <tr><td colspan="8" style="text-align:center">Tidak ada data.</td></tr>
        @endforelse
    </tbody>
</table>

<table style="width:60%">
    <thead><tr><th>Kategori</th><th>Jumlah Prediksi NB</th><th>Jumlah Tindakan Final</th></tr></thead>
    <tbody>@foreach ($perDiagnosis as $d => $c)<tr><td>{{ $d }}</td><td>{{ $c['predicted'] }}</td><td>{{ $c['final'] }}</td></tr>@endforeach</tbody>
</table>

<div class="sign">Depok, {{ now()->translatedFormat('d F Y') }}<br>Admin Klinik<div class="space"></div><b>{{ $printedBy }}</b></div>
@endsection
