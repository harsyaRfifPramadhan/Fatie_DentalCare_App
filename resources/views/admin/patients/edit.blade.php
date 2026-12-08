@extends('layouts.admin')
@section('title', 'Ubah Data Pasien')

@section('content')
<section class="panel" style="max-width:520px">
    <div class="panel-head"><h2>{{ $patient->name }}</h2></div>
    <div class="panel-body">
        <form method="POST" action="{{ route('admin.patients.update', $patient) }}" novalidate>
            @csrf @method('PUT')

            <div class="field">
                <label for="name">Nama Pasien</label>
                <input id="name" name="name" type="text" value="{{ old('name', $patient->name) }}" required>
                @error('name') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label for="phone">Nomor Telepon</label>
                <input id="phone" name="phone" type="tel" value="{{ old('phone', $patient->phone) }}" required>
                @error('phone') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="actions">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('admin.patients.index') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
</section>
@endsection
