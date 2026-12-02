@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">Edit Kategori</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('kategori.update', $kategori->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Nama Kategori</label>
                            <input type="text" name="nama" class="form-control" value="{{ old('nama', $kategori->nama_kategori) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="4" required>{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Prioritas</label>
                            <select name="prioritas" class="form-select" required>
                                <option value="High" {{ old('prioritas', $kategori->prioritas) == 'High' ? 'selected' : '' }}>High</option>
                                <option value="Medium" {{ old('prioritas', $kategori->prioritas) == 'Medium' ? 'selected' : '' }}>Medium</option>
                                <option value="Low" {{ old('prioritas', $kategori->prioritas) == 'Low' ? 'selected' : '' }}>Low</option>
                            </select>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                            <a href="{{ route('kategori.index') }}" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection