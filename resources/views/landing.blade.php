<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('clinic.name') }} — Klinik Gigi Keluarga</title>
    <meta name="description" content="Fatie Dental Care: perawatan gigi dan mulut yang nyaman, aman, dan terjangkau untuk seluruh keluarga.">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>
@php
    $wa = 'https://wa.me/' . config('clinic.whatsapp') . '?text=' . urlencode('Halo Fatie Dental Care, saya ingin menjadwalkan konsultasi.');
    $tooth = '<svg viewBox="0 0 24 24"><path d="M12 2c-2 0-3 .8-5 .8C4.5 2.8 3 4.6 3 7.3c0 2.2.9 3.6 1.4 5.4.6 2.2.6 4.6 1.5 7.4.4 1.3 1.3 2 2.2 2 1.3 0 1.6-1.6 1.9-3 .3-1.6.6-3 2-3s1.7 1.4 2 3c.3 1.4.6 3 1.9 3 .9 0 1.8-.7 2.2-2 .9-2.8.9-5.2 1.5-7.4.5-1.8 1.4-3.2 1.4-5.4 0-2.7-1.5-4.5-4-4.5-2 0-3-.8-5-.8z"/></svg>';
@endphp
<body>

{{-- NAVBAR --}}
<header class="nav">
    <div class="wrap">
        <a href="#beranda" class="logo">
            <img src="{{ asset('images/logo-fatie.png') }}" alt="Logo Fatie Dental Care" class="logo-img">
            <span>Fatie Dental<small>Care</small></span>
        </a>
        <nav class="nav-links">
            <a href="#beranda">Beranda</a>
            <a href="#tentang">Tentang</a>
            <a href="#layanan">Layanan</a>
            <a href="#alur">Alur Pelayanan</a>
            <a href="#kontak">Kontak</a>
            <a href="{{ route('register.create') }}">Daftar Online</a>
        </nav>
        <div class="nav-actions">
            <a href="{{ route('login') }}" class="btn btn-outline">Login Staf</a>
            <a href="{{ route('register.create') }}" class="btn btn-primary">Daftar Online</a>
        </div>
    </div>
</header>

{{-- HERO --}}
<section class="hero" id="beranda">
    <div class="wrap">
        <div>
            <div class="eyebrow">Klinik Gigi Keluarga</div>
            <h1>Senyum Sehat, <em>Hidup Lebih Bahagia</em></h1>
            <p>Fatie Dental Care hadir memberikan perawatan gigi dan mulut yang nyaman, aman, dan terjangkau untuk Anda dan seluruh keluarga.</p>
            <div class="hero-btns">
                <a href="{{ route('register.create') }}" class="btn btn-primary">Daftar Online Sekarang →</a>
                <a href="{{ $wa }}" target="_blank" rel="noopener" class="btn btn-outline">Tanya via WhatsApp</a>
            </div>
        </div>
        <div class="hero-art">
            <div class="hero-circle">{!! $tooth !!}</div>
            <div class="chip chip-1"><i>✓</i><div><b>Alat Steril</b><span>Standar kebersihan ketat</span></div></div>
            <div class="chip chip-2"><i>♥</i><div><b>Dokter Ramah</b><span>Nyaman untuk anak</span></div></div>
        </div>
    </div>
    <div class="wrap">
        <div class="stats" style="width:100%">
            <div class="stat"><strong>5+</strong><span>Tahun melayani pasien</span></div>
            <div class="stat"><strong>1.000+</strong><span>Pasien telah ditangani</span></div>
            <div class="stat"><strong>6</strong><span>Jenis layanan perawatan</span></div>
        </div>
    </div>
</section>

{{-- LAYANAN --}}
<section id="layanan">
    <div class="wrap">
        <div class="section-head">
            <div>
                <div class="eyebrow">Layanan</div>
                <h2 class="title">Perawatan Gigi Terbaik<br>untuk Anda</h2>
            </div>
            <a href="{{ $wa }}" target="_blank" rel="noopener" class="btn btn-outline">Konsultasi Gratis</a>
        </div>
        @php
            $services = [
                ['Konsultasi & Pemeriksaan', 'Pemeriksaan menyeluruh kondisi gigi dan mulut serta rencana perawatan yang tepat.', '<circle cx="12" cy="12" r="9"/><path d="M12 8v8M8 12h8"/>'],
                ['Penambalan Gigi', 'Menutup gigi berlubang untuk mencegah kerusakan lanjut dan rasa ngilu.', '<path d="M4 20l4-1 11-11-3-3L5 16l-1 4z"/>'],
                ['Pencabutan Gigi', 'Pencabutan gigi rusak atau patah secara aman untuk mencegah infeksi.', '<path d="M12 4v12M7 11l5 5 5-5M5 20h14"/>'],
                ['Scaling (Pembersihan Karang)', 'Membersihkan karang gigi untuk menjaga kesehatan gusi dan mengatasi bau mulut.', '<path d="M4 12h16M8 8l-4 4 4 4M16 8l4 4-4 4"/>'],
                ['Perawatan Saluran Akar', 'Mempertahankan gigi yang terinfeksi hingga saraf tanpa harus dicabut.', '<path d="M12 3l2.6 5.6 6.1.7-4.5 4.2 1.2 6L12 16.5 6.6 19.5l1.2-6L3.3 9.3l6.1-.7L12 3z"/>'],
                ['Perawatan Gigi Anak', 'Pendekatan ramah agar anak nyaman dan tidak takut ke dokter gigi.', '<circle cx="12" cy="8" r="4"/><path d="M4 21c1-4 4-6 8-6s7 2 8 6"/>'],
            ];
        @endphp
        <div class="grid-3">
            @foreach ($services as [$name, $desc, $icon])
                <div class="card">
                    <div class="ico"><svg viewBox="0 0 24 24">{!! $icon !!}</svg></div>
                    <h3>{{ $name }}</h3>
                    <p>{{ $desc }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- TENTANG --}}
<section class="about" id="tentang">
    <div class="wrap">
        <div class="about-art">{!! $tooth !!}</div>
        <div>
            <div class="eyebrow">Tentang Kami</div>
            <h2 class="title">Menghadirkan Senyum Terbaik untuk Keluarga Anda</h2>
            <p>Fatie Dental Care adalah klinik pelayanan kesehatan gigi dan mulut yang melayani konsultasi, penambalan, pencabutan, hingga pembersihan karang gigi (scaling).</p>
            <p>Kini pendaftaran dan rekam medis pasien tercatat secara digital, sehingga riwayat perawatan Anda tersimpan aman dan dokter dapat mempersiapkan tindakan lebih cepat dan tepat.</p>
            <ul class="checks">
                <li>Rekam medis digital yang aman dan terpusat</li>
                <li>Dokter gigi berpengalaman dan ramah</li>
                <li>Peralatan selalu disterilkan</li>
            </ul>
            <a href="#alur" class="btn btn-primary">Pelajari Lebih Lanjut</a>
        </div>
    </div>
</section>

{{-- ALASAN --}}
<section>
    <div class="wrap">
        <div class="eyebrow">Mengapa Kami</div>
        <h2 class="title" style="max-width:420px;margin-bottom:30px">Alasan Memilih Fatie Dental Care</h2>
        <div class="grid-4">
            @foreach ([
                ['01', 'Tempat Nyaman', 'Ruang tunggu bersih dan staf yang siap melayani dengan ramah.'],
                ['02', 'Tim Profesional', 'Ditangani dokter gigi berpengalaman untuk berbagai kasus.'],
                ['03', 'Pelayanan Cepat', 'Pendaftaran digital membuat antrean lebih tertata dan singkat.'],
                ['04', 'Riwayat Tersimpan', 'Riwayat keluhan dan tindakan Anda tersimpan untuk kunjungan berikutnya.'],
            ] as [$n, $t, $d])
                <div class="card"><div class="num">{{ $n }}</div><h3>{{ $t }}</h3><p>{{ $d }}</p></div>
            @endforeach
        </div>
    </div>
</section>

{{-- ALUR --}}
<section class="steps" id="alur">
    <div class="wrap">
        <div class="eyebrow">Alur Pelayanan</div>
        <h2 class="title" style="margin-bottom:30px">Mudah, Cepat, dan Tertata</h2>
        <div class="grid-4">
            @foreach ([
                ['Daftar Online / Resepsionis', 'Isi formulir pendaftaran online atau datang ke resepsionis, lalu admin mengonfirmasi jadwal Anda.'],
                ['Keluhan Dianalisis', 'Sistem membantu mengelompokkan keluhan menjadi diagnosa awal.'],
                ['Dokter Bersiap', 'Dokter menyiapkan alat dan estimasi waktu sesuai diagnosa awal.'],
                ['Pemeriksaan & Tindakan', 'Anda diperiksa dan hasilnya tercatat di rekam medis digital.'],
            ] as $i => [$t, $d])
                <div class="card"><div class="step-no">{{ $i + 1 }}</div><h3>{{ $t }}</h3><p>{{ $d }}</p></div>
            @endforeach
        </div>
    </div>
</section>

{{-- TESTIMONI --}}
<section>
    <div class="wrap">
        <div class="eyebrow">Testimoni</div>
        <h2 class="title" style="margin-bottom:30px">Senyum Mereka,<br>Kebahagiaan Kami</h2>
        <div class="grid-3">
            @foreach ([
                ['Rina', 'Pasien penambalan', 'Dokternya sabar dan menjelaskan jelas. Tambal gigi jadi tidak menakutkan lagi.'],
                ['Andi', 'Pasien scaling', 'Scaling cepat dan bersih, bau mulut hilang. Pendaftarannya juga sekarang lebih rapi.'],
                ['Dewi', 'Orang tua pasien', 'Anak saya jadi berani ke dokter gigi. Tempatnya bersih dan staf-nya ramah.'],
            ] as [$n, $r, $q])
                <div class="card">
                    <div class="stars">★★★★★</div>
                    <p>“{{ $q }}”</p>
                    <div class="who"><i>{{ mb_substr($n, 0, 1) }}</i><div><b>{{ $n }}</b><span>{{ $r }}</span></div></div>
                </div>
            @endforeach
        </div>
        <p style="font-size:11px;color:var(--ink-soft);margin-top:12px">* Testimoni contoh — ganti dengan testimoni pasien yang sebenarnya.</p>
    </div>
</section>

{{-- CTA --}}
<section class="cta">
    <div class="wrap">
        <div class="cta-box">
            <div>
                <h2>Siap Memiliki Senyum yang Lebih Sehat?</h2>
                <p>Daftar online sekarang, pilih jam yang tersedia, dan kami konfirmasi via WhatsApp.</p>
            </div>
            <div class="cta-btns">
                <a href="{{ route('register.create') }}" class="btn">Daftar Online</a>
                <a href="{{ $wa }}" target="_blank" rel="noopener" class="btn btn-ghost">Hubungi via WhatsApp</a>
            </div>
        </div>
    </div>
</section>

{{-- FOOTER --}}
<footer id="kontak">
    <div class="wrap">
        <div class="foot-grid">
            <div>
                <div class="logo"><span class="logo-img-wrap"><img src="{{ asset('images/logo-fatie.png') }}" alt="Logo Fatie Dental Care" class="logo-img"></span><span>Fatie Dental</span></div>
                <p>Klinik perawatan gigi dan mulut untuk Anda dan keluarga.</p>
            </div>
            <div>
                <h4>Menu</h4>
                <ul>
                    <li><a href="#beranda">Beranda</a></li>
                    <li><a href="#tentang">Tentang</a></li>
                    <li><a href="#layanan">Layanan</a></li>
                    <li><a href="{{ route('register.create') }}">Daftar Online</a></li>
                    <li><a href="{{ route('login') }}">Login Staf</a></li>
                </ul>
            </div>
            <div>
                <h4>Kontak</h4>
                <ul><li>{{ config('clinic.address') }}</li><li>{{ config('clinic.phone') }}</li></ul>
            </div>
            <div>
                <h4>Jam Operasional</h4>
                <ul><li>{{ config('clinic.hours') }}</li></ul>
            </div>
        </div>
        <div class="foot-bottom">
            <span>© {{ date('Y') }} Fatie Dental Care</span>
            <span>Sistem Manajemen Klinik</span>
        </div>
    </div>
</footer>

</body>
</html>
