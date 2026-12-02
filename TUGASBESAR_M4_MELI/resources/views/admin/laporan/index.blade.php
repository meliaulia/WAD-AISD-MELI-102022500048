@extends('layouts.app')

@section('title', 'Laporan Masalah')

@section('content')

    <div class="report-page">

        {{-- RINGKASAN LAPORAN --}}
        <div class="summary-grid">

            <div class="summary-card">
                <span>Total Laporan</span>
                <h2>{{ $totalLaporan }}</h2>
                <p>Seluruh laporan masuk</p>
            </div>

            <div class="summary-card">
                <span>Menunggu</span>
                <h2>{{ $menunggu }}</h2>
                <p>Belum ditangani</p>
            </div>

            <div class="summary-card">
                <span>Sedang Diproses</span>
                <h2>{{ $diproses }}</h2>
                <p>Dalam penanganan</p>
            </div>

            <div class="summary-card">
                <span>Selesai</span>
                <h2>{{ $selesai }}</h2>
                <p>Telah diselesaikan</p>
            </div>

        </div>

        {{-- PENGANTAR --}}
        <div class="report-intro">
            <h2>Daftar Laporan Masalah</h2>
            <p>Pantau laporan yang masuk dan perbarui status penanganannya.</p>
        </div>

        {{-- FILTER DAN PENCARIAN --}}
        <section class="panel report-panel">

            <form action="{{ route('admin.laporan.index') }}"
                method="GET"
                class="report-filter-form">

                <div class="filter-grid">

                    <div class="form-group">
                        <label for="tanggal_mulai">Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai"
                            id="tanggal_mulai"
                            value="{{ request('tanggal_mulai') }}">
                    </div>

                    <div class="form-group">
                        <label for="tanggal_selesai">Tanggal Selesai</label>
                        <input type="date" name="tanggal_selesai"
                            id="tanggal_selesai"
                            value="{{ request('tanggal_selesai') }}">
                    </div>

                    <div class="form-group">
                        <label for="status">Status Laporan</label>
                        <select name="status" id="status">
                            <option value="">Semua Status</option>
                            <option value="Menunggu" {{ request('status') == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                            <option value="Sedang Diproses" {{ request('status') == 'Sedang Diproses' ? 'selected' : '' }}>Sedang Diproses</option>
                            <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>

                    <div class="filter-actions">
                        <button type="submit" class="btn btn-primary">Tampilkan</button>
                        <a href="{{ route('admin.laporan.index') }}" class="btn btn-secondary">Reset</a>
                    </div>

                </div>

                <div class="report-search">
                    <label for="search">Cari Laporan</label>
                    <div class="search-input-group">
                        <input type="text" name="search" id="search"
                            placeholder="Cari nama pelapor atau judul masalah..."
                            value="{{ request('search') }}">
                        <button type="submit" class="btn btn-primary">Cari</button>
                    </div>
                </div>

            </form>

        </section>

        {{-- TABEL LAPORAN --}}
        <section class="panel report-panel">

            <div class="panel-heading">
                <h2>Data Laporan Masuk</h2>
                <p class="panel-description">
                    Daftar laporan masalah yang dikirim oleh pengguna.
                </p>
            </div>

            <div class="table-wrapper report-table-wrapper">
                <table class="report-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>No. Tiket</th>
                            <th>Nama Pelapor</th>
                            <th>Judul Masalah</th>
                            <th>Kategori</th>
                            <th>Tanggal Submit</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($laporan as $item)
                            <tr>
                                <td>{{ $loop->iteration + $laporan->firstItem() - 1 }}</td>

                                <td>
                                    <strong>LPR-{{ str_pad($item->id, 3, '0', STR_PAD_LEFT) }}</strong>
                                </td>

                                <td>{{ $item->user->name ?? 'Pengguna' }}</td>
                                <td>{{ $item->judul }}</td>
                                <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                                <td>{{ $item->created_at->format('d/m/Y') }}</td>

                                {{-- STATUS LAPORAN --}}
                                <td>
                                    <form action="{{ route('admin.laporan.updateStatus', $item->id) }}"
                                        method="POST" class="status-update-form">

                                        @csrf
                                        @method('PUT')

                                        <select name="status" required>
                                            <option value="Menunggu" {{ $item->status == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                                            <option value="Sedang Diproses" {{ $item->status == 'Sedang Diproses' ? 'selected' : '' }}>Sedang Diproses</option>
                                            <option value="Selesai" {{ $item->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                        </select>

                                        <button type="submit" class="btn btn-primary">Simpan</button>
                                    </form>
                                </td>

                                {{-- AKSI LAPORAN --}}
                                <td>
                                    <div class="action-buttons">

                                        {{-- LIHAT DETAIL --}}
                                        <details class="detail-dropdown">
                                            <summary class="btn btn-edit">
                                                Lihat Detail
                                            </summary>

                                            <div class="detail-content">
                                                <h3>Detail Laporan</h3>

                                                <p>
                                                    <strong>Nomor Tiket:</strong>
                                                    LPR-{{ str_pad($item->id, 3, '0', STR_PAD_LEFT) }}
                                                </p>

                                                <p>
                                                    <strong>Nama Pelapor:</strong>
                                                    {{ $item->user->name ?? 'Pengguna' }}
                                                </p>

                                                <p>
                                                    <strong>Kategori:</strong>
                                                    {{ $item->kategori->nama_kategori ?? '-' }}
                                                </p>

                                                <p>
                                                    <strong>Judul Masalah:</strong>
                                                    {{ $item->judul }}
                                                </p>

                                                <p>
                                                    <strong>Deskripsi:</strong>
                                                    {{ $item->deskripsi }}
                                                </p>

                                                <p>
                                                    <strong>Kontak Pengguna:</strong>
                                                    {{ $item->kontak_user ?? '-' }}
                                                </p>

                                                <p>
                                                    <strong>ID Teknisi:</strong>
                                                    {{ $item->teknisi_id ?? 'Belum ditugaskan' }}
                                                </p>

                                                <p>
                                                    <strong>Tanggal Submit:</strong>
                                                    {{ $item->created_at->format('d/m/Y H:i') }}
                                                </p>

                                                <p>
                                                    <strong>Status Saat Ini:</strong>
                                                    {{ $item->status }}
                                                </p>
                                            </div>
                                        </details>

                                        {{-- EDIT LAPORAN --}}
                                        <a href="{{ route('admin.laporan.edit', $item->id) }}"
                                            class="btn btn-edit">
                                            Edit
                                        </a>

                                        {{-- HAPUS LAPORAN --}}
                                        <form action="{{ route('admin.laporan.destroy', $item->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Apakah kamu yakin ingin menghapus laporan ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-delete">
                                                Hapus
                                            </button>

                                        </form>

                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="8" class="empty">
                                    Belum ada laporan yang ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="pagination-wrapper">
                {{ $laporan->links() }}
            </div>

        </section>

    </div>

@endsection
