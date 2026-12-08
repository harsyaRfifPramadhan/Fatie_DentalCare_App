@extends('layouts.admin')
@section('title', 'Pendaftaran Pasien Baru')

@section('content')
<section class="panel" style="max-width:560px">
    <div class="panel-head"><h2>Form Pendaftaran</h2></div>
    <div class="panel-body">
        @include('admin.partials.registration-form')
    </div>
</section>
@endsection
