@extends('layouts.app')

@section('title', 'Dasbor')

@section('content')
    <div class="page-head">
        <div>
            <h1>Selamat datang, {{ auth()->user()->nama }}</h1>
            <p class="sub">Ringkasan aktivitas pengaduan fasilitas kampus.</p>
        </div>
    </div>

    <x-empty-state pesan="Dasbor statistik akan tampil di sini." />
@endsection
