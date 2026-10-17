<?php

require_once __DIR__ . "/fungsi.php";

$pesan = flash();
$cari = trim($_GET["cari"] ?? "");
$idEdit = (int) ($_GET["edit"] ?? 0);

$kategoriEdit = null;

if ($idEdit > 0) {
    $kategoriEdit = cariKategoriById($idEdit);

    if (!$kategoriEdit) {
        flash("error", "Kategori yang ingin diedit tidak ditemukan.");
        header("Location: index.php");
        exit;
    }
}

$daftarKategori = semuaKategori($cari);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>IT Support & Helpdesk</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <header class="top-banner">
        <h1>IT SUPPORT &amp; HELPDESK</h1>
    </header>

    <?php if ($pesan !== null): ?>
        <div class="alert <?= e($pesan["tipe"]) ?>">
            <?= e($pesan["pesan"]) ?>
        </div>
    <?php endif; ?>

    <section class="panel">

        <div class="panel-heading">
            <div>
                <h2>
                    <?= $kategoriEdit ? "Edit Kategori" : "Tambah Kategori" ?>
                </h2>
                <p class="panel-description">
                    <?= $kategoriEdit
                        ? "Perbarui informasi kategori masalah IT."
                        : "Masukkan informasi kategori masalah IT yang baru." ?>
                </p>
            </div>
        </div>

        <form action="proses.php" method="post">

            <?= csrfField() ?>

            <input type="hidden" name="aksi" value="simpan">

            <input
                type="hidden"
                name="id"
                value="<?= (int) ($kategoriEdit["id"] ?? 0) ?>"
            >

            <div class="form-group">
                <label for="nama">Nama Kategori</label>
                <input
                    type="text"
                    id="nama"
                    name="nama"
                    maxlength="100"
                    placeholder="Contoh: Hardware"
                    value="<?= e($kategoriEdit["nama_kategori"] ?? "") ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi</label>
                <textarea
                    id="deskripsi"
                    name="deskripsi"
                    maxlength="255"
                    placeholder="Jelaskan jenis masalah IT"
                    required
                ><?= e($kategoriEdit["deskripsi"] ?? "") ?></textarea>
            </div>

            <div class="form-group">
                <label for="prioritas">Prioritas</label>

                <select id="prioritas" name="prioritas" required>
                    <option value="">-- Pilih Prioritas --</option>

                    <?php foreach ($daftarPrioritas as $prioritas): ?>
                        <option
                            value="<?= e($prioritas) ?>"
                            <?= (($kategoriEdit["prioritas"] ?? "") === $prioritas)
                                ? "selected"
                                : "" ?>
                        >
                            <?= e($prioritas) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <?= $kategoriEdit ? "Simpan Perubahan" : "Tambah Kategori" ?>
                </button>

                <?php if ($kategoriEdit): ?>
                    <a href="index.php" class="btn btn-secondary">
                        Batal
                    </a>
                <?php endif; ?>
            </div>

        </form>
    </section>

    <section class="panel">

        <div class="panel-heading">
            <div>
                <h2>Daftar Kategori</h2>
                <p class="panel-description">
                    Lihat dan kelola kategori masalah IT.
                </p>
            </div>
        </div>

        <form action="index.php" method="get" class="search-form">

            <input
                type="text"
                name="cari"
                placeholder="Cari nama kategori..."
                value="<?= e($cari) ?>"
            >

            <button type="submit" class="btn btn-primary">
                Cari
            </button>

            <?php if ($cari !== ""): ?>
                <a href="index.php" class="btn btn-secondary">
                    Hapus Pencarian
                </a>
            <?php endif; ?>

        </form>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th>Prioritas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (count($daftarKategori) > 0): ?>

                        <?php foreach ($daftarKategori as $i => $kategori): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>

                                <td>
                                    <strong>
                                        <?= e($kategori["nama_kategori"]) ?>
                                    </strong>
                                </td>

                                <td>
                                    <?= e($kategori["deskripsi"]) ?>
                                </td>

                                <td>
                                    <span class="priority priority-<?= strtolower(e($kategori["prioritas"])) ?>">
                                        <?= e($kategori["prioritas"]) ?>
                                    </span>
                                </td>

                                <td>
                                    <div class="action-buttons">

                                        <a
                                            href="index.php?edit=<?= (int) $kategori["id"] ?>"
                                            class="btn btn-edit"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            action="proses.php"
                                            method="post"
                                            onsubmit="return confirm('Yakin ingin menghapus kategori ini?')"
                                        >
                                            <?= csrfField() ?>

                                            <input
                                                type="hidden"
                                                name="aksi"
                                                value="hapus"
                                            >

                                            <input
                                                type="hidden"
                                                name="id"
                                                value="<?= (int) $kategori["id"] ?>"
                                            >

                                            <button
                                                type="submit"
                                                class="btn btn-delete"
                                            >
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="5" class="empty">
                                Tidak ada kategori yang ditemukan.
                            </td>
                        </tr>

                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </section>

    <footer class="footer">
        <p>IT Support &amp; Helpdesk</p>
        <span>Sistem Pengelolaan Kategori Masalah IT</span>
    </footer>

</div>

</body>
</html>
