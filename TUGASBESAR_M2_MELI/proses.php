<?php

require_once __DIR__ . "/fungsi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

if (!csrfValid()) {
    flash("error", "Permintaan tidak valid. Silakan coba lagi.");
    header("Location: index.php");
    exit;
}

$aksi = $_POST["aksi"] ?? "";

// PROSES TAMBAH DAN EDIT
if ($aksi === "simpan") {
    $id = (int) ($_POST["id"] ?? 0);
    $nama = trim($_POST["nama"] ?? "");
    $deskripsi = trim($_POST["deskripsi"] ?? "");
    $prioritas = $_POST["prioritas"] ?? "";

    if ($nama === "" || $deskripsi === "") {
        flash("error", "Nama dan deskripsi wajib diisi.");
        header("Location: index.php");
        exit;
    }

    if (strlen($nama) > 100 || strlen($deskripsi) > 255) {
        flash("error", "Nama maksimal 100 karakter dan deskripsi maksimal 255 karakter.");
        header("Location: index.php");
        exit;
    }

    if (!in_array($prioritas, $daftarPrioritas, true)) {
        flash("error", "Pilih prioritas yang valid.");
        header("Location: index.php");
        exit;
    }

    if (namaSudahAda($nama, $id)) {
        flash("error", "Nama kategori sudah digunakan.");
        header("Location: index.php");
        exit;
    }

    try {
        if ($id > 0) {
            $kategori = cariKategoriById($id);

            if (!$kategori) {
                flash("error", "Kategori tidak ditemukan.");
            } else {
                ubahKategori($id, $nama, $deskripsi, $prioritas);
                flash("success", "Kategori berhasil diperbarui.");
            }
        } else {
            tambahKategori($nama, $deskripsi, $prioritas);
            flash("success", "Kategori berhasil ditambahkan.");
        }
    } catch (mysqli_sql_exception $e) {
        error_log($e->getMessage());
        flash("error", "Data gagal disimpan. Silakan periksa kembali.");
    }

    header("Location: index.php");
    exit;
}

// PROSES HAPUS
if ($aksi === "hapus") {
    $id = (int) ($_POST["id"] ?? 0);

    if ($id <= 0) {
        flash("error", "ID kategori tidak valid.");
        header("Location: index.php");
        exit;
    }

    try {
        $kategori = cariKategoriById($id);

        if (!$kategori) {
            flash("error", "Kategori tidak ditemukan.");
        } else {
            hapusKategori($id);
            flash("success", "Kategori berhasil dihapus.");
        }
    } catch (mysqli_sql_exception $e) {
        error_log($e->getMessage());
        flash("error", "Kategori gagal dihapus.");
    }

    header("Location: index.php");
    exit;
}

flash("error", "Aksi tidak dikenali.");
header("Location: index.php");
exit;