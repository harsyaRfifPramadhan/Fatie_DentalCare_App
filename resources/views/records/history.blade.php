@extends('layouts.app')
@section('title', 'Riwayat Pasien')

@section('content')
<div class="toolbar">
    <a href="{{ auth()->user()->role === 'admin' ? route('admin.patients.index') : route('records.patients') }}" class="btn btn-outline btn-sm">← Kembali</a>
    <a href="{{ route('records.print', $patient) }}" target="_blank" class="btn btn-primary btn-sm">Cetak Riwayat</a>
</div>

@include('records.partials.patient-cards')

<section class="panel">
    <div class="panel-head"><h2>Riwayat Kunjungan</h2><span>{{ $doneCount }} selesai diperiksa</span></div>
    @include('records.partials.visit-table', ['visits' => $visits, 'showStatus' => true])
</section>
@endsection
