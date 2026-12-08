@extends('layouts.admin')
@section('title', 'Pendaftaran Pasien')

@section('content')
<div class="toolbar">
    <form method="GET" action="{{ route('admin.registrations.index') }}">
        <input type="date" name="date" value="{{ $date }}">
        <button class="btn btn-outline btn-sm" type="submit">Tampilkan</button>
        <a href="{{ route('admin.registrations.index', ['pending' => 1]) }}" class="btn btn-sm {{ $pending ? 'btn-primary' : 'btn-outline' }}">
            Online belum dikonfirmasi @if ($pendingCount)<b class="count">{{ $pendingCount }}</b>@endif
        </a>
    </form>
    <a href="{{ route('admin.registrations.create') }}" class="btn btn-primary btn-sm">+ Pendaftaran Baru</a>
</div>

<section class="panel">
    <div class="panel-head">
        <h2>{{ $pending ? 'Pendaftaran Online Menunggu Konfirmasi' : 'Daftar Pendaftaran' }}</h2>
        <span>{{ $pending ? 'semua tanggal mendatang' : \Illuminate\Support\Carbon::parse($date)->translatedFormat('d M Y') }}</span>
    </div>

    @if ($registrations->isEmpty())
        <div class="empty">{{ $pending ? 'Tidak ada pendaftaran online yang menunggu konfirmasi.' : 'Tidak ada pendaftaran pada tanggal ini.' }}</div>
    @else
        <table class="tbl">
            <thead>
                <tr><th>{{ $pending ? 'Jadwal' : 'Jam' }}</th><th>Nama Pasien</th><th>Keluhan</th><th>Diagnosa Awal (Naive Bayes)</th><th>Tindakan Final</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @foreach ($registrations as $r)
                    <tr>
                        <td style="white-space:nowrap">
                            @if ($pending)<b>{{ $r->visit_date->translatedFormat('d M Y') }}</b><br>@endif{{ $r->time_label }}
                        </td>
                        <td>
                            <b>{{ $r->patient->name }}</b> @include('partials.source', ['reg' => $r])
                            <div class="muted">{{ $r->patient->phone }}@if ($r->booking_code) · {{ $r->booking_code }}@endif</div>
                        </td>
                        <td style="max-width:260px">{{ $r->complaint }}</td>
                        <td>@include('partials.prediction', ['reg' => $r])</td>
                        <td>{!! $r->medicalRecord ? '<b>' . e($r->medicalRecord->final_action) . '</b>' : '<span class="muted">—</span>' !!}</td>
                        <td>@include('partials.status', ['status' => $r->status])</td>
                        <td>
                            <div class="actions">
                                @if (! $r->isVerified())
                                    <a href="{{ $r->patient_whatsapp_url }}" target="_blank" rel="noopener" class="btn btn-outline btn-sm" title="Hubungi pasien via WhatsApp">WA</a>
                                    <form method="POST" action="{{ route('admin.registrations.confirm', $r) }}">
                                        @csrf
                                        <button class="btn btn-primary btn-sm" type="submit">Konfirmasi</button>
                                    </form>
                                @endif
                                @unless ($r->isDone())
                                    <form method="POST" action="{{ route('admin.registrations.destroy', $r) }}" onsubmit="return confirm('Batalkan/hapus pendaftaran {{ $r->patient->name }}?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger btn-sm" type="submit">{{ $r->isVerified() ? 'Batal' : 'Tolak' }}</button>
                                    </form>
                                @endunless
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</section>
@endsection
