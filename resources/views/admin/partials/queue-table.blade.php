@if ($rows->isEmpty())
    <div class="empty">Belum ada pendaftaran.</div>
@else
    <table class="tbl">
        <thead>
            <tr>
                <th>Jam</th>
                <th>Nama Pasien</th>
                <th>Diagnosa Awal</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rows as $r)
                <tr>
                    <td>{{ $r->time_label }}</td>
                    <td><b>{{ $r->patient->name }}</b></td>
                    <td>
                        <span class="badge">{{ $r->predicted_diagnosis ?? '—' }}</span>
                        @if ($r->confidence !== null)<span class="pct">{{ round($r->confidence) }}%</span>@endif
                    </td>
                    <td>
                        <span class="badge {{ $r->status === 'selesai' ? '' : 'badge-wait' }}">{{ $r->status === 'selesai' ? 'Selesai' : 'Menunggu' }}</span>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif
