<?php

namespace App\Http\Controllers;

use App\Models\LaporanMasalah;
use App\Models\KategoriMasalah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class LaporanMasalahController extends Controller
{
    // Menampilkan daftar laporan untuk Admin
    public function index(Request $request)
    {
        $totalLaporan = LaporanMasalah::count();

        $menunggu = LaporanMasalah::where('status', 'Menunggu')->count();

        $diproses = LaporanMasalah::where('status', 'Sedang Diproses')->count();

        $selesai = LaporanMasalah::where('status', 'Selesai')->count();

        $query = LaporanMasalah::with(['user', 'kategori'])->latest();

        // Pencarian
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%");
                })
                ->orWhere('judul', 'like', "%{$search}%");
            });
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter tanggal mulai
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('created_at', '>=', $request->tanggal_mulai);
        }

        // Filter tanggal selesai
        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('created_at', '<=', $request->tanggal_selesai);
        }

        $laporan = $query->paginate(10)->withQueryString();

        return view('admin.laporan.index', compact(
            'laporan',
            'totalLaporan',
            'menunggu',
            'diproses',
            'selesai'
        ));
    }

    // Menampilkan formulir pelaporan untuk User
    public function create()
    {
        $kategori = KategoriMasalah::whereIn('nama_kategori', [
            'Hardware',
            'Software',
            'Network'
        ])->get();

        return view('user.laporan.create', compact('kategori'));
    }

    // Menyimpan laporan dari User
    public function store(Request $request)
    {
        $request->validate([
            'kategori_masalah_id' => 'required|exists:kategori_masalah,id',
            'deskripsi' => 'required|string',
            'kontak_user' => 'required|string|max:255',
        ], [
            'kategori_masalah_id.required' => 'Silakan pilih kategori masalah.',
            'kategori_masalah_id.exists' => 'Kategori yang dipilih tidak valid.',
            'deskripsi.required' => 'Detail masalah wajib diisi.',
            'kontak_user.required' => 'Kontak yang bisa dihubungi wajib diisi.',
            'kontak_user.max' => 'Kontak maksimal 255 karakter.',
        ]);

        // Membuat judul otomatis dari isi detail masalah
        $judul = Str::limit(
            trim(preg_replace('/\s+/', ' ', $request->deskripsi)),
            150,
            ''
        );

        LaporanMasalah::create([
            'user_id' => Auth::id(),
            'kategori_masalah_id' => $request->kategori_masalah_id,
            'judul' => $judul,
            'deskripsi' => $request->deskripsi,
            'kontak_user' => $request->kontak_user,
            'status' => 'Menunggu',
        ]);

        return redirect()
            ->route('user.laporan.create')
            ->with('success', 'Laporan masalah berhasil dikirim!');
    }

    // Menampilkan halaman edit laporan
    public function edit($id)
    {
        $laporan = LaporanMasalah::findOrFail($id);

        $kategori = KategoriMasalah::whereIn('nama_kategori', [
            'Hardware',
            'Software',
            'Network'
        ])->get();

        return view('admin.laporan.edit', compact(
            'laporan',
            'kategori'
        ));
    }

    // Menyimpan perubahan laporan
    public function update(Request $request, $id)
    {
        $request->validate([
            'kategori_masalah_id' => 'required|exists:kategori_masalah,id',
            'judul' => 'required|string|max:150',
            'deskripsi' => 'required|string',
        ], [
            'kategori_masalah_id.required' => 'Silakan pilih kategori masalah.',
            'kategori_masalah_id.exists' => 'Kategori yang dipilih tidak valid.',
            'judul.required' => 'Judul laporan wajib diisi.',
            'judul.max' => 'Judul laporan maksimal 150 karakter.',
            'deskripsi.required' => 'Deskripsi masalah wajib diisi.',
        ]);

        $laporan = LaporanMasalah::findOrFail($id);

        $laporan->update([
            'kategori_masalah_id' => $request->kategori_masalah_id,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()
            ->route('admin.laporan.index')
            ->with('success', 'Laporan berhasil diperbarui!');
    }

    // Menghapus laporan
    public function destroy($id)
    {
        $laporan = LaporanMasalah::findOrFail($id);

        $laporan->delete();

        return redirect()
            ->route('admin.laporan.index')
            ->with('success', 'Laporan berhasil dihapus!');
    }

    // Mengubah status laporan oleh Admin
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Menunggu,Sedang Diproses,Selesai',
        ]);

        $laporan = LaporanMasalah::findOrFail($id);

        $laporan->update([
            'status' => $request->status,
        ]);

        return redirect()
            ->route('admin.laporan.index')
            ->with('success', 'Status laporan berhasil diperbarui!');
    }
}
