
@extends('layouts.app')

@section('title', 'Daftar Kategori')

@section('content')

    <!-- Form Tambah Kategori -->
    <section class="panel">
        <div class="panel-heading">
            <div>
                <h2>Tambah Kategori</h2>
                <p class="panel-description">
                    Ada kendala IT? Sampaikan masalah yang kamu alami agar tim IT dapat membantu menemukan solusinya.
                </p>
            </div>
        </div>

        <form action="{{ route('user.kategori.store') }}" method="post">
            @csrf

            <div class="form-group">
                <label for="nama">Nama Kategori</label>
                <input type="text" id="nama" name="nama" maxlength="100"
                    placeholder="Contoh: Hardware"
                    value="{{ old('nama') }}" required>
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" maxlength="255"
                    placeholder="Jelaskan jenis masalah IT"
                    required>{{ old('deskripsi') }}</textarea>
            </div>

            <div class="form-group">
                <label for="prioritas">Target Waktu Penanganan</label>
                <select id="prioritas" name="prioritas" required>
                    <option value="">-- Pilih Target Waktu --</option>
                    @foreach(['6 Jam', '24 Jam', '48 Jam'] as $prioritas)
                        <option value="{{ $prioritas }}"
                            {{ old('prioritas') === $prioritas ? 'selected' : '' }}>
                            {{ $prioritas }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    Tambah Kategori
                </button>
            </div>
        </form>
    </section>

    <!-- Daftar Kategori -->
    <section class="panel">
        <div class="panel-heading">
            <div>
                <h2>Daftar Kategori Masalah IT</h2>
                <p class="panel-description">
                    Lihat informasi kategori masalah IT yang tersedia.
                </p>
            </div>
        </div>

        <!-- Form Pencarian -->
        <form action="{{ route('user.kategori.index') }}" method="get" class="search-form">
            <input
                type="text"
                name="cari"
                placeholder="Cari nama kategori..."
                value="{{ $cari }}"
            >

            <button type="submit" class="btn btn-primary">Cari</button>

            @if($cari !== "")
                <a href="{{ route('user.kategori.index') }}" class="btn btn-secondary">
                    Hapus Pencarian
                </a>
            @endif
        </form>

        <!-- Tabel Daftar Kategori -->
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th>Target Waktu Penanganan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($daftarKategori as $i => $kategori)
                        <tr>
                            <td>{{ $i + 1 }}</td>

                            <td>
                                <strong>{{ $kategori->nama_kategori }}</strong>
                            </td>

                            <td>{{ $kategori->deskripsi }}</td>

                            <td>
                                <span class="priority priority-{{ strtolower(str_replace(' ', '-', $kategori->prioritas)) }}">
                                    {{ $kategori->prioritas }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty">
                                Tidak ada kategori yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

@endsection
