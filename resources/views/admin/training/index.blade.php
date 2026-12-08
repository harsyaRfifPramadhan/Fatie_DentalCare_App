@extends('layouts.admin')
@section('title', 'Data Training Naive Bayes')

@section('content')
<div class="class-chips">
    <a href="{{ route('admin.training.index') }}" class="{{ $filter ? '' : 'on' }}">Semua<b>{{ $total }}</b></a>
    @foreach ($diagnoses as $d)
        <a href="{{ route('admin.training.index', ['diagnosis' => $d]) }}" class="{{ $filter === $d ? 'on' : '' }}">{{ $d }}<b>{{ $perClass[$d] ?? 0 }}</b></a>
    @endforeach
</div>

<div class="cols">
    <section class="panel">
        <div class="panel-head"><h2>Data Latih</h2><span>{{ $items->total() }} data</span></div>
        @if ($items->isEmpty())
            <div class="empty">Belum ada data latih.</div>
        @else
            <table class="tbl">
                <thead><tr><th>Contoh Kalimat Keluhan</th><th>Kategori Diagnosa</th><th></th></tr></thead>
                <tbody>
                    @foreach ($items as $item)
                        <tr>
                            <td>{{ $item->complaint }}</td>
                            <td><span class="badge">{{ $item->diagnosis }}</span></td>
                            <td>
                                <form method="POST" action="{{ route('admin.training.destroy', $item) }}" onsubmit="return confirm('Hapus data latih ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if ($items->hasPages())
                <div class="pager">{{ $items->links() }}</div>
            @endif
        @endif
    </section>

    <section class="panel">
        <div class="panel-head"><h2>Tambah Data</h2></div>
        <div class="panel-body">
            <form method="POST" action="{{ route('admin.training.store') }}" novalidate>
                @csrf
                <div class="field">
                    <label for="complaint">Contoh Kalimat Keluhan</label>
                    <textarea id="complaint" name="complaint" placeholder="Contoh: gigi berlubang ngilu saat minum dingin">{{ old('complaint') }}</textarea>
                    @error('complaint') <div class="error">{{ $message }}</div> @enderror
                </div>
                <div class="field">
                    <label for="diagnosis">Kategori Diagnosa</label>
                    <select id="diagnosis" name="diagnosis">
                        <option value="">— Pilih kategori —</option>
                        @foreach ($diagnoses as $d)
                            <option value="{{ $d }}" @selected(old('diagnosis', $filter) === $d)>{{ $d }}</option>
                        @endforeach
                    </select>
                    @error('diagnosis') <div class="error">{{ $message }}</div> @enderror
                </div>
                <button type="submit" class="btn btn-primary btn-block">Simpan</button>
            </form>
        </div>
    </section>
</div>
@endsection
