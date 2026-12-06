@extends('layouts.main')

@section('title', $product->name)

@section('content')
    <div class="card shadow-sm">
        <div class="card-body">
            <span class="badge text-bg-secondary mb-2">{{ $product->category?->name ?? 'Tanpa kategori' }}</span>
            <h1 class="h3">{{ $product->name }}</h1>
            <p class="text-muted">{{ $product->description }}</p>
            <p class="fs-4 fw-bold text-primary">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
            <p><strong>Stok:</strong> {{ $product->stock }} unit</p>
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">&larr; Kembali</a>
        </div>
    </div>
@endsection
