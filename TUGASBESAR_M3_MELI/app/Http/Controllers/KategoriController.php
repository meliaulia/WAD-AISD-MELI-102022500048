<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KategoriMasalah;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim($request->input('cari', ''));
        $idEdit = (int) $request->input('edit', 0);

        // Ambil data untuk edit (jika ada ?edit=id di URL)
        $kategoriEdit = null;
        if ($idEdit > 0) {
            $kategoriEdit = KategoriMasalah::find($idEdit);
        }

        // Ambil semua data (dengan atau tanpa pencarian)
        if ($cari !== "") {
            $daftarKategori = KategoriMasalah::where('nama_kategori', 'like', "%" . $cari . "%")->get();
        } else {
            $daftarKategori = KategoriMasalah::all();
        }

        return view('kategori.index', compact('daftarKategori', 'cari', 'kategoriEdit'));
    }

    public function store(Request $request)
    {
        $id = (int) $request->input('id', 0);
        
        // Validasi 
        $rules = [
            'nama' => 'required|max:100|unique:kategori_masalah,nama_kategori,' . $id . ',id',
            'deskripsi' => 'required|max:255',
            'prioritas' => 'required|in:High,Medium,Low',
        ];
        
        $request->validate($rules);

        if ($id > 0) {
            $kategori = KategoriMasalah::find($id);
            $kategori->update([
                'nama_kategori' => $request->nama,
                'deskripsi' => $request->deskripsi,
                'prioritas' => $request->prioritas,
            ]);
            return redirect()->route('kategori.index')->with('success', 'Kategori berhasil diperbarui.');
        } else {
            KategoriMasalah::create([
                'nama_kategori' => $request->nama,
                'deskripsi' => $request->deskripsi,
                'prioritas' => $request->prioritas,
            ]);
            return redirect()->route('kategori.index')->with('success', 'Kategori berhasil ditambahkan.');
        }
    }

    public function destroy($id)
    {
        $kategori = KategoriMasalah::find($id);
        if ($kategori) {
            $kategori->delete();
            return redirect()->route('kategori.index')->with('success', 'Kategori berhasil dihapus.');
        }
        return redirect()->route('kategori.index')->with('error', 'Kategori tidak ditemukan.');
    }
}