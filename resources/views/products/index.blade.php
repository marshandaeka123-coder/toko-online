@extends('layouts.main')

@section('title', 'Daftar Produk')

@section('content')
    <h1 class="h3 mb-3">Daftar Produk</h1>

    <form method="GET" action="{{ route('products.index') }}" class="row g-2 mb-4">
        <div class="col-md-5">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari produk...">
        </div>
        <div class="col-md-4">
            <select name="category" class="form-select">
                <option value="">Semua Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-grid"><button class="btn btn-primary">Cari</button></div>
    </form>

    <div class="row g-3">
        @forelse($products as $product)
            <div class="col-6 col-md-3">
                <div class="card h-100 shadow-sm">
                    <div class="card-body d-flex flex-column">
                        <span class="badge text-bg-secondary align-self-start mb-2">{{ $product->category?->name ?? 'Tanpa kategori' }}</span>
                        <h5 class="card-title h6"><a class="text-decoration-none" href="{{ route('products.show', $product) }}">{{ $product->name }}</a></h5>
                        <p class="fw-bold text-primary mt-auto mb-1">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        <small class="text-muted">Stok: {{ $product->stock }}</small>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12"><div class="alert alert-info">Belum ada produk tersedia.</div></div>
        @endforelse
    </div>

    <div class="mt-4">{{ $products->links() }}</div>
@endsection
