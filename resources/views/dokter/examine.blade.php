@extends('layouts.app')
@section('title', 'Detail Rekam Medis Pasien')

@section('content')
<div class="toolbar">
    <a href="{{ route('dokter.index', ['date' => $reg->visit_date->toDateString()]) }}" class="btn btn-outline btn-sm">← Kembali ke Antrean</a>
    <a href="{{ route('records.print', $patient) }}" target="_blank" class="btn btn-outline btn-sm">Cetak Riwayat</a>
</div>

@include('records.partials.patient-cards')

<div class="cols">
    <section class="panel">
        <div class="panel-head"><h2>Riwayat Kunjungan Sebelumnya</h2><span>{{ $history->count() }} kunjungan</span></div>
        @include('records.partials.visit-table', ['visits' => $history, 'emptyText' => 'Ini kunjungan pertama pasien.'])
    </section>

    <section class="panel">
        <div class="panel-head">
            <h2>Pemeriksaan {{ $reg->visit_date->isToday() ? 'Hari Ini' : '' }}</h2>
            <span>{{ $reg->visit_date->translatedFormat('d M Y') }} · {{ $reg->time_label }}</span>
        </div>
        <div class="panel-body">
            <div class="field">
                <label>Keluhan Pasien</label>
                <p class="text-block">{{ $reg->complaint }}</p>
            </div>
            <div class="field">
                <label>Diagnosa Awal (Naive Bayes)</label>
                <p>@include('partials.prediction', ['reg' => $reg])</p>
            </div>

            <form method="POST" action="{{ route('dokter.examine.store', $reg) }}" novalidate>
                @csrf
                <div class="field">
                    <label for="final_action">Tindakan Final Dokter</label>
                    <select id="final_action" name="final_action" required>
                        <option value="">— Pilih tindakan —</option>
                        @foreach ($diagnoses as $d)
                            <option value="{{ $d }}" @selected(old('final_action', $reg->medicalRecord->final_action ?? $reg->predicted_diagnosis) === $d)>{{ $d }}</option>
                        @endforeach
                    </select>
                    @error('final_action') <div class="error">{{ $message }}</div> @enderror
                </div>
                <div class="field">
                    <label for="doctor_notes">Catatan Dokter</label>
                    <textarea id="doctor_notes" name="doctor_notes" placeholder="Tulis hasil pemeriksaan...">{{ old('doctor_notes', $reg->medicalRecord->doctor_notes ?? '') }}</textarea>
                    @error('doctor_notes') <div class="error">{{ $message }}</div> @enderror
                </div>
                <button type="submit" class="btn btn-primary btn-block">{{ $reg->isDone() ? 'Perbarui Rekam Medis' : 'Simpan Rekam Medis & Selesai Periksa' }}</button>
                @if ($reg->isDone())
                    <p class="hint">Sudah diperiksa oleh {{ $reg->medicalRecord?->doctor?->name ?? '—' }} pada {{ $reg->medicalRecord?->updated_at?->translatedFormat('d M Y H:i') }}.</p>
                @endif
            </form>
        </div>
    </section>
</div>
@endsection
