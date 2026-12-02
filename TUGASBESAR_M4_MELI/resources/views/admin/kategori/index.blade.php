@extends('layouts.app')

@section('title', 'IT Support & Helpdesk')

@section('content')
    <section class="panel">
        <div class="panel-heading">
            <div>
                <h2>{{ $kategoriEdit ? "Edit Kategori" : "Tambah Kategori" }}</h2>
                <p class="panel-description">
                    {{ $kategoriEdit ? "Perbarui informasi kategori masalah IT." : "Masukkan informasi kategori masalah IT yang baru." }}
                </p>
            </div>
        </div>

        <form action="{{ route('admin.kategori.store') }}" method="post">
            @csrf
            <!-- Hidden ID untuk edit -->
            <input type="hidden" name="id" value="{{ $kategoriEdit ? $kategoriEdit->id : 0 }}">

            <div class="form-group">
                <label for="nama">Nama Kategori</label>
                <input type="text" id="nama" name="nama" maxlength="100" placeholder="Contoh: Hardware" value="{{ old('nama', $kategoriEdit ? $kategoriEdit->nama_kategori : '') }}" required>
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" maxlength="255" placeholder="Jelaskan jenis masalah IT" required>{{ old('deskripsi', $kategoriEdit ? $kategoriEdit->deskripsi : '') }}</textarea>
            </div>

            <div class="form-group">
                <label for="prioritas">Target Waktu Penanganan</label>
                <select id="prioritas" name="prioritas" required>
                    <option value="">-- Pilih Target Waktu --</option>
                    @foreach(['6 Jam', '24 Jam', '48 Jam'] as $prioritas)
                    <option value="{{ $prioritas }}" {{ old('prioritas', $kategoriEdit ? $kategoriEdit->prioritas : '') === $prioritas ? 'selected' : '' }}>
                    {{ $prioritas }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    {{ $kategoriEdit ? "Simpan Perubahan" : "Tambah Kategori" }}
                </button>
                @if($kategoriEdit)
                    <a href="{{ route('admin.kategori.index') }}" class="btn btn-secondary">Batal</a>
                @endif
            </div>
        </form>
    </section>

    <section class="panel">
        <div class="panel-heading">
            <div>
                <h2>Daftar Kategori</h2>
                <p class="panel-description">Lihat dan kelola kategori masalah IT.</p>
            </div>
        </div>

        <form action="{{ route('admin.kategori.index') }}" method="get" class="search-form">
            <input type="text" name="cari" placeholder="Cari nama kategori..." value="{{ $cari }}">
            <button type="submit" class="btn btn-primary">Cari</button>
            @if($cari !== "")
                <a href="{{ route('admin.kategori.index') }}" class="btn btn-secondary">Hapus Pencarian</a>
            @endif
        </form>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th>Target Waktu Penanganan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($daftarKategori as $i => $kategori)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td><strong>{{ $kategori->nama_kategori }}</strong></td>
                            <td>{{ $kategori->deskripsi }}</td>
                            <td>
                                <span class="priority priority-{{ strtolower(str_replace(' ', '-', $kategori->prioritas)) }}">
                                    {{ $kategori->prioritas }}
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('admin.kategori.index', ['edit' => $kategori->id]) }}" class="btn btn-edit">Edit</a>
                                    
                                    <form action="{{ route('admin.kategori.destroy', $kategori->id) }}" method="post" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                        @csrf
                                        <button type="submit" class="btn btn-delete">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty">Tidak ada kategori yang ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection