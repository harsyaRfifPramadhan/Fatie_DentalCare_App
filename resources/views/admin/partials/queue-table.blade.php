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
                    <td><b>{{ $r->patient->name }}</b> @include('partials.source', ['reg' => $r])</td>
                    <td>
                        @include('partials.prediction', ['reg' => $r])
                    </td>
                    <td>
                        @include('partials.status', ['status' => $r->status])
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif
