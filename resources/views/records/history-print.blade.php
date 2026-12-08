@extends('layouts.print')
@section('title', 'Riwayat Rekam Medis ' . $patient->name)

@section('content')
<h2>Riwayat Rekam Medis Pasien</h2>
<table class="info">
    <tr><td style="width:130px">Nama Pasien</td><td>: <b>{{ $patient->name }}</b></td><td style="width:130px">Pasien Sejak</td><td>: {{ \Illuminate\Support\Carbon::parse($firstVisit)->translatedFormat('d F Y') }}</td></tr>
    <tr><td>Nomor Telepon</td><td>: {{ $patient->phone }}</td><td>Total Kunjungan</td><td>: {{ $visits->count() }} ({{ $doneCount }} selesai diperiksa)</td></tr>
</table>
<table>
    <thead><tr><th>No</th><th>Tanggal</th><th>Keluhan</th><th>Diagnosa Awal (Naive Bayes)</th><th>Tindakan Final</th><th>Catatan Dokter</th><th>Dokter</th></tr></thead>
    <tbody>
        @forelse ($visits as $i => $v)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td style="white-space:nowrap">{{ $v->visit_date->translatedFormat('d M Y') }} {{ $v->time_label }}</td>
                <td>{{ $v->complaint }}</td>
                <td>{{ $v->predicted_diagnosis ?? '—' }}@if ($v->confidence !== null) ({{ number_format($v->confidence, 1, ',', '.') }}%)@endif</td>
                <td>{{ $v->medicalRecord->final_action ?? 'Belum diperiksa' }}</td>
                <td>{{ $v->medicalRecord->doctor_notes ?? '' }}</td>
                <td>{{ $v->medicalRecord?->doctor?->name ?? '' }}</td>
            </tr>
        @empty
            <tr><td colspan="7" style="text-align:center">Belum ada kunjungan.</td></tr>
        @endforelse
    </tbody>
</table>
<div class="sign">Depok, {{ now()->translatedFormat('d F Y') }}<br>Dokter Penanggung Jawab<div class="space"></div>( ............................................ )</div>
@endsection
