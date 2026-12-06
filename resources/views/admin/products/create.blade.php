@extends('layouts.main')

@section('title', 'Tambah Produk')

@section('content')
    <h1 class="h3 mb-3">Tambah Produk</h1>
    <div class="card shadow-sm"><div class="card-body">
        <form method="POST" action="{{ route('admin.products.store') }}">
            @csrf
            @include('admin.products._form', ['product' => null])
        </form>
    </div></div>
@endsection
