@extends('layouts.app')

@section('title', 'Edit Laporan')

@section('content')

<div class="page-heading">
    <h1>Edit Laporan Masalah</h1>
    <p>Perbarui informasi laporan masalah yang dipilih.</p>
</div>

<section class="panel">

    <div class="panel-heading">
        <div>
            <h2>Form Edit Laporan</h2>
            <p class="panel-description">
                Ubah kategori, judul, atau deskripsi laporan.
            </p>
        </div>
    </div>

    <form action="{{ route('admin.laporan.update', $laporan->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- INFORMASI TAMBAHAN --}}
        <div class="form-group">
            <label>Kontak Pengguna</label>
            <input
                type="text"
                value="{{ $laporan->kontak_user ?? 'Belum tersedia' }}"
                readonly
            >
        </div>

        <div class="form-group">
            <label>ID Teknisi</label>
            <input
                type="text"
                value="{{ $laporan->teknisi_id ?? 'Belum ditugaskan' }}"
                readonly
            >
        </div>

        {{-- KATEGORI MASALAH --}}
        <div class="form-group">
            <label for="kategori_masalah_id">Kategori Masalah</label>

            <select name="kategori_masalah_id" id="kategori_masalah_id" required>
                <option value="">Pilih Kategori</option>

                @foreach ($kategori as $item)
                    <option value="{{ $item->id }}"
                        {{ old('kategori_masalah_id', $laporan->kategori_masalah_id) == $item->id ? 'selected' : '' }}>
                        {{ $item->nama_kategori }}
                    </option>
                @endforeach
            </select>

            @error('kategori_masalah_id')
                <small class="error-message">{{ $message }}</small>
            @enderror
        </div>

        {{-- JUDUL MASALAH --}}
        <div class="form-group">
            <label for="judul">Judul Masalah</label>

            <input
                type="text"
                name="judul"
                id="judul"
                value="{{ old('judul', $laporan->judul) }}"
                maxlength="150"
                required
            >

            @error('judul')
                <small class="error-message">{{ $message }}</small>
            @enderror
        </div>

        {{-- DESKRIPSI MASALAH --}}
        <div class="form-group">
            <label for="deskripsi">Deskripsi Masalah</label>

            <textarea
                name="deskripsi"
                id="deskripsi"
                rows="5"
                required
            >{{ old('deskripsi', $laporan->deskripsi) }}</textarea>

            @error('deskripsi')
                <small class="error-message">{{ $message }}</small>
            @enderror
        </div>

        {{-- TOMBOL AKSI --}}
        <div class="form-actions">
            <a href="{{ route('admin.laporan.index') }}" class="btn btn-secondary">
                Batal
            </a>

            <button type="submit" class="btn btn-primary">
                Simpan Perubahan
            </button>
        </div>

    </form>

</section>

@endsection
