@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<div class="kpis">
    <div class="kpi"><small>Total Pasien</small><strong>{{ number_format($totalPatients, 0, ',', '.') }}</strong></div>
    <div class="kpi"><small>Antrean Hari Ini</small><strong>{{ $queue->count() }}</strong></div>
    <div class="kpi"><small>Selesai Diperiksa</small><strong>{{ $queueDone }}<em>/ {{ $queue->count() }}</em></strong></div>
    <div class="kpi"><small>Data Training</small><strong>{{ $trainingCount }}<em>data</em></strong></div>
</div>

<div class="cols">
    <section class="panel">
        <div class="panel-head">
            <h2>Antrean Hari Ini</h2>
            <span>{{ now()->translatedFormat('d M Y') }}</span>
        </div>
        @include('admin.partials.queue-table', ['rows' => $queue])
    </section>

    <section class="panel">
        <div class="panel-head"><h2>Pendaftaran Cepat</h2></div>
        <div class="panel-body">
            @include('admin.partials.registration-form')
        </div>
    </section>
</div>
@endsection
