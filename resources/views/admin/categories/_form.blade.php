<div class="mb-3">
    <label for="name" class="form-label">Nama kategori</label>
    <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $category?->name) }}">
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<button type="submit" class="btn btn-primary">Simpan</button>
<a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Batal</a>
