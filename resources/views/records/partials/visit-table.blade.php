@if ($visits->isEmpty())
    <div class="empty">{{ $emptyText ?? 'Belum ada kunjungan.' }}</div>
@else
    <table class="tbl">
        <thead><tr><th>Tanggal</th><th>Keluhan</th><th>Diagnosa Sistem</th><th>Tindakan Final</th>@isset($showStatus)<th>Status</th>@endisset</tr></thead>
        <tbody>
            @foreach ($visits as $v)
                <tr>
                    <td style="white-space:nowrap">{{ $v->visit_date->translatedFormat('d M Y') }}<div class="muted">{{ $v->time_label }}</div></td>
                    <td style="max-width:260px">{{ $v->complaint }}</td>
                    <td>@include('partials.prediction', ['reg' => $v])</td>
                    <td>
                        @if ($v->medicalRecord)
                            <b>{{ $v->medicalRecord->final_action }}</b>
                            @if ($v->medicalRecord->doctor_notes)<div class="muted">{{ $v->medicalRecord->doctor_notes }}</div>@endif
                        @else
                            <span class="muted">—</span>
                        @endif
                    </td>
                    @isset($showStatus)<td>@include('partials.status', ['status' => $v->status])</td>@endisset
                </tr>
            @endforeach
        </tbody>
    </table>
@endif
