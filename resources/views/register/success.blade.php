@extends('register.layout')
@section('title', 'Pendaftaran Berhasil')

@section('content')
@php
    $msg = "Halo Fatie Dental Care, saya {$reg->patient->name} sudah mendaftar online dengan kode {$reg->booking_code} untuk "
        . $reg->visit_date->translatedFormat('l, d F Y') . " pukul {$reg->time_label}. Mohon konfirmasinya.";
    $wa = 'https://wa.me/' . config('clinic.whatsapp') . '?text=' . rawurlencode($msg);
@endphp
<div class="rg-success rg-card">
    <div class="ok-ico">✓</div>
    <h1>Pendaftaran Terkirim!</h1>
    <p>Simpan kode booking berikut dan tunjukkan saat datang ke klinik.</p>
    <div class="code">{{ $reg->booking_code }}</div>

    <table class="rg-summary">
        <tr><td>Nama Pasien</td><td>{{ $reg->patient->name }}</td></tr>
        <tr><td>Nomor HP</td><td>{{ $reg->phone_normalized }}</td></tr>
        <tr><td>Jadwal</td><td>{{ $reg->visit_date->translatedFormat('l, d F Y') }} · {{ $reg->time_label }} WIB</td></tr>
        <tr><td>Keluhan</td><td>{{ $reg->complaint }}</td></tr>
        <tr><td>Status</td><td><span class="badge badge-wait">Menunggu konfirmasi admin</span></td></tr>
    </table>

    <div class="alert alert-success" style="text-align:left">Admin akan menghubungi Anda via WhatsApp untuk konfirmasi. Agar lebih cepat, Anda juga bisa mengirim konfirmasi sekarang.</div>
    <div class="rg-actions">
        <a href="{{ $wa }}" target="_blank" rel="noopener" class="btn btn-primary">Konfirmasi via WhatsApp</a>
        <button type="button" class="btn btn-outline" onclick="window.print()">Cetak / Simpan Bukti</button>
        <a href="{{ route('landing') }}" class="btn btn-outline">Kembali ke Beranda</a>
    </div>
</div>
@endsection
