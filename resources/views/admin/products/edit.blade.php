@extends('layouts.main')

@section('title', 'Edit Produk')

@section('content')
    <h1 class="h3 mb-3">Edit Produk</h1>
    <div class="card shadow-sm"><div class="card-body">
        <form method="POST" action="{{ route('admin.products.update', $product) }}">
            @csrf
            @method('PUT')
            @include('admin.products._form')
        </form>
    </div></div>
@endsection
