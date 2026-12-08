@extends('register.layout')
@section('title', 'Pendaftaran Online')

@section('content')
@php($cfg = config('clinic.online'))
<div class="rg-head">
    <div class="eyebrow">Pendaftaran Online</div>
    <h1>Daftar Kunjungan ke <em>Fatie Dental Care</em></h1>
    <p>Isi formulir di bawah untuk mengambil antrean. Admin klinik akan menghubungi Anda via WhatsApp untuk konfirmasi jadwal.</p>
</div>

<div class="rg-grid">
    <form method="POST" action="{{ route('register.store') }}" class="rg-card" id="regForm" novalidate>
        @csrf
        @error('form') <div class="alert alert-error">{{ $message }}</div> @enderror
        @if ($errors->any() && ! $errors->has('form'))
            <div class="alert alert-error">Mohon periksa kembali isian yang ditandai.</div>
        @endif

        {{-- Honeypot: tidak terlihat oleh manusia, biasanya diisi oleh bot --}}
        <div class="hp" aria-hidden="true">
            <label for="website">Website</label>
            <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
        </div>

        <h2>1. Data Pasien</h2>
        <div class="field">
            <label for="name">Nama Lengkap Pasien</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" maxlength="100" placeholder="Sesuai KTP / identitas" autocomplete="name" required>
            @error('name') <div class="error">{{ $message }}</div> @enderror
        </div>
        <div class="field">
            <label for="phone">Nomor HP / WhatsApp Aktif</label>
            <input id="phone" name="phone" type="tel" inputmode="tel" value="{{ old('phone') }}" maxlength="20" placeholder="0812-3456-7890" autocomplete="tel" required>
            <div class="note">Dipakai admin untuk konfirmasi jadwal. Satu nomor maksimal {{ $cfg['max_pending_per_phone'] }} antrean aktif.</div>
            @error('phone') <div class="error">{{ $message }}</div> @enderror
        </div>

        <h2>2. Jadwal Kunjungan</h2>
        <div class="field">
            <label for="visit_date">Tanggal Kedatangan</label>
            <input id="visit_date" name="visit_date" type="date" value="{{ old('visit_date', $date->toDateString()) }}" min="{{ $minDate }}" max="{{ $maxDate }}" required>
            <div class="note">{{ config('clinic.hours') }} · maksimal {{ $cfg['max_days_ahead'] }} hari ke depan.</div>
            @error('visit_date') <div class="error">{{ $message }}</div> @enderror
        </div>
        <div class="field">
            <label>Jam Perawatan</label>
            <div class="slots" id="slots" data-url="{{ route('register.slots') }}" data-old="{{ old('visit_time') }}">
                @forelse ($slots as $s)
                    <label class="slot {{ $s['available'] ? '' : 'off' }}">
                        <input type="radio" name="visit_time" value="{{ $s['time'] }}" @disabled(! $s['available']) @checked(old('visit_time') === $s['time'])>
                        <span>{{ $s['time'] }}<small>{{ $s['available'] ? 'sisa ' . $s['left'] : ($s['past'] ? 'lewat' : 'penuh') }}</small></span>
                    </label>
                @empty
                    <p class="note">Klinik tutup pada tanggal ini. Silakan pilih tanggal lain.</p>
                @endforelse
            </div>
            @error('visit_time') <div class="error">{{ $message }}</div> @enderror
        </div>

        <h2>3. Keluhan</h2>
        <div class="field">
            <label for="complaint">Ceritakan Keluhan Gigi Anda</label>
            <textarea id="complaint" name="complaint" maxlength="500" placeholder="Contoh: gigi geraham kiri berlubang dan ngilu saat minum dingin sejak seminggu" required>{{ old('complaint') }}</textarea>
            <div class="note"><span id="cc">0</span>/500 karakter. Sistem akan membantu mengelompokkan keluhan Anda untuk persiapan dokter.</div>
            @error('complaint') <div class="error">{{ $message }}</div> @enderror
        </div>

        <h2>4. Verifikasi</h2>
        <div class="field-row">
            <div class="field">
                <label for="captcha">Berapa hasil {{ $captcha }} ?</label>
                <input id="captcha" name="captcha" type="number" inputmode="numeric" autocomplete="off" required>
                @error('captcha') <div class="error">{{ $message }}</div> @enderror
            </div>
        </div>
        <label class="agree">
            <input type="checkbox" name="agree" value="1" @checked(old('agree'))>
            <span>Saya menyatakan data di atas benar dan bersedia dihubungi via WhatsApp. Pendaftaran yang tidak dapat dikonfirmasi akan dibatalkan.</span>
        </label>
        @error('agree') <div class="error">{{ $message }}</div> @enderror

        <button type="submit" class="btn btn-primary btn-block" id="btnSubmit">Kirim Pendaftaran</button>
    </form>

    <aside class="rg-side">
        <div class="rg-card soft">
            <h3>Alur Pendaftaran</h3>
            <ol class="rg-steps">
                <li><b>Isi formulir</b> dan pilih jam yang masih tersedia.</li>
                <li><b>Simpan kode booking</b> yang muncul setelah mendaftar.</li>
                <li><b>Admin mengonfirmasi</b> jadwal Anda via WhatsApp.</li>
                <li><b>Datang 10 menit lebih awal</b> dan sebutkan kode booking.</li>
            </ol>
        </div>
        <div class="rg-card soft">
            <h3>Ketentuan</h3>
            <ul class="rg-list">
                <li>Satu nomor HP satu antrean per hari.</li>
                <li>Setiap jam hanya menerima {{ $cfg['slot_capacity'] }} pasien.</li>
                <li>Pendaftaran tanpa konfirmasi dapat dibatalkan admin.</li>
                <li>Keadaan darurat? Langsung hubungi klinik.</li>
            </ul>
            <p class="note">Jam operasional: {{ config('clinic.hours') }}</p>
        </div>
    </aside>
</div>
@endsection

@push('scripts')
<script>
(() => {
    const dateEl = document.getElementById('visit_date'), box = document.getElementById('slots');
    const cc = document.getElementById('cc'), ta = document.getElementById('complaint');
    const upd = () => cc.textContent = ta.value.length; ta.addEventListener('input', upd); upd();

    async function loadSlots() {
        box.innerHTML = '<p class="note">Memuat jam tersedia…</p>';
        try {
            const r = await fetch(box.dataset.url + '?date=' + encodeURIComponent(dateEl.value), { headers: { 'Accept': 'application/json' } });
            const j = await r.json();
            if (!j.open || !j.slots.length) { box.innerHTML = '<p class="note">Klinik tutup / tanggal di luar jangkauan. Silakan pilih tanggal lain.</p>'; return; }
            box.innerHTML = j.slots.map(s => `<label class="slot ${s.available ? '' : 'off'}">
                <input type="radio" name="visit_time" value="${s.time}" ${s.available ? '' : 'disabled'} ${s.time === box.dataset.old ? 'checked' : ''}>
                <span>${s.time}<small>${s.available ? 'sisa ' + s.left : (s.past ? 'lewat' : 'penuh')}</small></span></label>`).join('');
        } catch (e) { box.innerHTML = '<p class="note">Gagal memuat jam. Periksa koneksi lalu pilih tanggal lagi.</p>'; }
    }
    dateEl.addEventListener('change', () => { box.dataset.old = ''; loadSlots(); });

    // cegah klik ganda (double submit)
    document.getElementById('regForm').addEventListener('submit', () => {
        const b = document.getElementById('btnSubmit'); b.disabled = true; b.textContent = 'Mengirim…';
    });
})();
</script>
@endpush
