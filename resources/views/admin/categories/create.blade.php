@extends('layouts.main')

@section('title', 'Tambah Kategori')

@section('content')
    <h1 class="h3 mb-3">Tambah Kategori</h1>
    <div class="card shadow-sm"><div class="card-body">
        <form method="POST" action="{{ route('admin.categories.store') }}">
            @csrf
            @include('admin.categories._form', ['category' => null])
        </form>
    </div></div>
@endsection
