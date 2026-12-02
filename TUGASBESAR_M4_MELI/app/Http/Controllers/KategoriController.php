<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KategoriMasalah;

class KategoriController extends Controller
{
    // Menampilkan halaman kategori Admin
    public function index(Request $request)
    {
        $cari = trim($request->input('cari', ''));
        $idEdit = (int) $request->input('edit', 0);

        $kategoriEdit = null;

        if ($idEdit > 0) {
            $kategoriEdit = KategoriMasalah::find($idEdit);
        }

        if ($cari !== "") {
            $daftarKategori = KategoriMasalah::where(
                'nama_kategori',
                'like',
                "%" . $cari . "%"
            )->get();
        } else {
            $daftarKategori = KategoriMasalah::all();
        }

        return view('admin.kategori.index', compact(
            'daftarKategori',
            'cari',
            'kategoriEdit'
        ));
    }

    // Menampilkan halaman kategori User
    public function userIndex(Request $request)
    {
        $cari = trim($request->input('cari', ''));

        if ($cari !== "") {
            $daftarKategori = KategoriMasalah::where(
                'nama_kategori',
                'like',
                "%" . $cari . "%"
            )->get();
        } else {
            $daftarKategori = KategoriMasalah::all();
        }

        return view('user.kategori.index', compact(
            'daftarKategori',
            'cari'
        ));
    }

    // Menambahkan kategori (User) - hanya bisa tambah, tidak bisa edit
    public function userStore(Request $request)
    {
        $request->validate([
            'nama' => 'required|max:100|unique:kategori_masalah,nama_kategori',
            'deskripsi' => 'required|max:255',
            'prioritas' => 'required|in:6 Jam,24 Jam,48 Jam',
        ]);

        KategoriMasalah::create([
            'nama_kategori' => $request->nama,
            'deskripsi' => $request->deskripsi,
            'prioritas' => $request->prioritas,
        ]);

        return redirect()->route('user.kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    // Menambahkan atau mengedit kategori (Admin)
    public function store(Request $request)
    {
        $id = (int) $request->input('id', 0);

        $rules = [
            'nama' => 'required|max:100|unique:kategori_masalah,nama_kategori,' . $id . ',id',
            'deskripsi' => 'required|max:255',
            'prioritas' => 'required|in:6 Jam,24 Jam,48 Jam',
        ];

        $request->validate($rules);

        if ($id > 0) {
            $kategori = KategoriMasalah::find($id);

            $kategori->update([
                'nama_kategori' => $request->nama,
                'deskripsi' => $request->deskripsi,
                'prioritas' => $request->prioritas,
            ]);

            return redirect()->route('admin.kategori.index')
                ->with('success', 'Kategori berhasil diperbarui.');
        } else {
            KategoriMasalah::create([
                'nama_kategori' => $request->nama,
                'deskripsi' => $request->deskripsi,
                'prioritas' => $request->prioritas,
            ]);

            return redirect()->route('admin.kategori.index')
                ->with('success', 'Kategori berhasil ditambahkan.');
        }
    }

    // Menghapus kategori (Admin)
    public function destroy($id)
    {
        $kategori = KategoriMasalah::find($id);

        if ($kategori) {
            $kategori->delete();

            return redirect()->route('admin.kategori.index')
                ->with('success', 'Kategori berhasil dihapus.');
        }

        return redirect()->route('admin.kategori.index')
            ->with('error', 'Kategori tidak ditemukan.');
    }
}