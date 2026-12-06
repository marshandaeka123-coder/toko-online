@extends('layouts.main')

@section('title', 'Beranda - Toko Online')

@section('content')
    <div class="p-5 mb-4 bg-white rounded-3 shadow-sm text-center">
        <h1 class="display-5 fw-bold">Selamat Datang di Toko Online</h1>
        <p class="lead text-muted">Temukan produk terbaik di toko kami.</p>
        <a class="btn btn-primary btn-lg" href="{{ route('products.index') }}">Lihat Produk</a>
    </div>
@endsection
