<div class="kpis">
    <div class="kpi"><small>Nama Pasien</small><strong class="kpi-text">{{ $patient->name }}</strong></div>
    <div class="kpi"><small>Nomor Telepon</small><strong class="kpi-text">{{ $patient->phone }}</strong></div>
    <div class="kpi"><small>Pasien Sejak</small><strong class="kpi-text">{{ \Illuminate\Support\Carbon::parse($firstVisit)->translatedFormat('d M Y') }}</strong></div>
    <div class="kpi"><small>Total Kunjungan</small><strong>{{ $visitCount ?? $visits->count() }}</strong></div>
</div>
