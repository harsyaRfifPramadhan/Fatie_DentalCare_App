@extends('layouts.app')
@section('title', 'Rekam Medis')

@section('content')
<div class="toolbar">
    <form method="GET" action="{{ route('records.index') }}">
        <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama / telepon pasien">
        <input type="date" name="from" value="{{ $from }}" title="Dari tanggal">
        <input type="date" name="to" value="{{ $to }}" title="Sampai tanggal">
        <button class="btn btn-outline btn-sm" type="submit">Tampilkan</button>
    </form>
</div>

<section class="panel">
    <div class="panel-head"><h2>Data Rekam Medis</h2><span>{{ $records->total() }} catatan</span></div>
    @if ($records->isEmpty())
        <div class="empty">Belum ada rekam medis pada periode ini.</div>
    @else
        <table class="tbl">
            <thead><tr><th>Tanggal</th><th>Pasien</th><th>Keluhan</th><th>Diagnosa Sistem</th><th>Tindakan Final</th><th>Dokter</th><th></th></tr></thead>
            <tbody>
                @foreach ($records as $rm)
                    @php($r = $rm->registration)
                    <tr>
                        <td style="white-space:nowrap">{{ $r->visit_date->translatedFormat('d M Y') }}<div class="muted">{{ $r->time_label }}</div></td>
                        <td><b>{{ $r->patient->name }}</b><div class="muted">{{ $r->patient->phone }}</div></td>
                        <td style="max-width:240px">{{ $r->complaint }}</td>
                        <td>@include('partials.prediction', ['reg' => $r])</td>
                        <td><b>{{ $rm->final_action }}</b>@if ($rm->doctor_notes)<div class="muted">{{ $rm->doctor_notes }}</div>@endif</td>
                        <td class="muted">{{ $rm->doctor?->name ?? '—' }}</td>
                        <td><a class="btn btn-soft btn-sm" href="{{ route('records.history', $r->patient) }}">Riwayat</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        @if ($records->hasPages())<div class="pager">{{ $records->links() }}</div>@endif
    @endif
</section>
@endsection
