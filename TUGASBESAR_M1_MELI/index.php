<?php
$pathSession = session_save_path();
if (strpos($pathSession, ';') !== false) {
    $pathSession = substr($pathSession, strrpos($pathSession, ';') + 1);
}
$pathCek = $pathSession !== '' ? $pathSession : sys_get_temp_dir();
if (!is_dir($pathCek) || !is_writable($pathCek)) {
    $pathCadangan = __DIR__ . DIRECTORY_SEPARATOR . '.sessions';
    if (!is_dir($pathCadangan)) {
        @mkdir($pathCadangan, 0777, true);
    }
    if (is_dir($pathCadangan) && is_writable($pathCadangan)) {
        session_save_path($pathCadangan);
    }
}
session_start();

/*DATA AWAL*/
$dataAwal = [
    ['id' => 1, 'nama_kategori' => 'Hardware', 'deskripsi' => 'Keyboard rusak, laptop mati',              'prioritas' => 'High'],
    ['id' => 2, 'nama_kategori' => 'Software', 'deskripsi' => 'Windows error, aplikasi tidak bisa dibuka', 'prioritas' => 'Medium'],
    ['id' => 3, 'nama_kategori' => 'Network',  'deskripsi' => 'Wifi mati, internet lambat',               'prioritas' => 'Low'],
];

/*DATA LAYER (nanti diganti query database*/
function resetKategori()
{
    global $dataAwal;
    $_SESSION['kategori'] = $dataAwal;
    $_SESSION['next_id']  = count($dataAwal) + 1;
}

if (!isset($_SESSION['kategori']) || !is_array($_SESSION['kategori'])) {
    resetKategori();
}

function semuaKategori()
{
    return $_SESSION['kategori'];
}

function cariKategoriById($id)
{
    foreach ($_SESSION['kategori'] as $k) {
        if ((int) $k['id'] === (int) $id) {
            return $k;
        }
    }
    return null;
}

function namaSudahAda($nama, $kecualiId = 0)
{
    foreach ($_SESSION['kategori'] as $k) {
        if (huruf_kecil($k['nama_kategori']) === huruf_kecil($nama) && (int) $k['id'] !== (int) $kecualiId) {
            return true;
        }
    }
    return false;
}

function tambahKategori($nama, $deskripsi, $prioritas)
{
    $_SESSION['kategori'][] = [
        'id'            => $_SESSION['next_id']++,
        'nama_kategori' => $nama,
        'deskripsi'     => $deskripsi,
        'prioritas'     => $prioritas,
    ];
}

function ubahKategori($id, $nama, $deskripsi, $prioritas)
{
    foreach ($_SESSION['kategori'] as &$k) {
        if ((int) $k['id'] === (int) $id) {
            $k['nama_kategori'] = $nama;
            $k['deskripsi']     = $deskripsi;
            $k['prioritas']     = $prioritas;
            break;
        }
    }
    unset($k);
}

function hapusKategori($id)
{
    $_SESSION['kategori'] = array_values(array_filter(
        $_SESSION['kategori'],
        function ($k) use ($id) {
            return (int) $k['id'] !== (int) $id;
        }
    ));
}

/*HELPER*/
function e($v)
{
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}

// Fungsi teks yang tetap jalan walaupun ekstensi mbstring belum aktif
function huruf_kecil($s)
{
    return function_exists('mb_strtolower') ? mb_strtolower($s, 'UTF-8') : strtolower($s);
}

function panjang_teks($s)
{
    return function_exists('mb_strlen') ? mb_strlen($s, 'UTF-8') : strlen($s);
}

function ambilTeks($sumber, $kunci)
{
    return (isset($sumber[$kunci]) && is_string($sumber[$kunci])) ? trim($sumber[$kunci]) : '';
}

function ambilAngka($sumber, $kunci)
{
    return (isset($sumber[$kunci]) && is_scalar($sumber[$kunci])) ? (int) $sumber[$kunci] : 0;
}

function flash($type, $msg)
{
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

/*CSRF*/
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
}

function csrfField()
{
    return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">';
}

function csrfValid()
{
    return isset($_POST['csrf']) && is_string($_POST['csrf']) && hash_equals($_SESSION['csrf'], $_POST['csrf']);
}

/*FILTER (cari & prioritas)*/
$daftarPrioritas = ['High', 'Medium', 'Low'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cari   = ambilTeks($_POST, 'filter_cari');
    $filter = ambilTeks($_POST, 'filter_prioritas');
} else {
    $cari   = ambilTeks($_GET, 'cari');
    $filter = ambilTeks($_GET, 'prioritas');
}
if (!in_array($filter, $daftarPrioritas, true)) {
    $filter = '';
}

function halaman(array $extra = [])
{
    global $cari, $filter;
    $q = array_filter(['cari' => $cari, 'prioritas' => $filter], function ($v) {
        return $v !== '';
    });
    $q = array_merge($q, $extra);
    return 'index.php' . ($q ? '?' . http_build_query($q) : '');
}

function kembali(array $extra = [])
{
    header('Location: ' . halaman($extra));
    exit;
}

function filterFields()
{
    global $cari, $filter;
    $html = '';
    if ($cari !== '') {
        $html .= '<input type="hidden" name="filter_cari" value="' . e($cari) . '">';
    }
    if ($filter !== '') {
        $html .= '<input type="hidden" name="filter_prioritas" value="' . e($filter) . '">';
    }
    return $html;
}

/*STATE*/
$errors = [];
$mode   = '';   
$old    = ['id' => 0, 'nama_kategori' => '', 'deskripsi' => '', 'prioritas' => 'Medium'];

/*PROSES POST*/
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfValid()) {
        flash('error', 'Sesi form tidak valid atau sudah kedaluwarsa. Silakan ulangi.');
        kembali();
    }

    $aksiPost = ambilTeks($_POST, 'aksi');

    if ($aksiPost === 'simpan') {
        $old = [
            'id'            => ambilAngka($_POST, 'id'),
            'nama_kategori' => ambilTeks($_POST, 'nama_kategori'),
            'deskripsi'     => ambilTeks($_POST, 'deskripsi'),
            'prioritas'     => ambilTeks($_POST, 'prioritas'),
        ];
        
        $rapi = preg_replace('/\s+/u', ' ', $old['nama_kategori']);
        if ($rapi !== null) {
            $old['nama_kategori'] = $rapi;
        }

        // Data yang diedit 
        if ($old['id'] > 0 && cariKategoriById($old['id']) === null) {
            flash('error', 'Data kategori tidak ditemukan, mungkin sudah dihapus.');
            kembali();
        }

        // Validasi
        if ($old['nama_kategori'] === '') {
            $errors[] = 'Nama kategori wajib diisi.';
        } elseif (panjang_teks($old['nama_kategori']) > 100) {
            $errors[] = 'Nama kategori maksimal 100 karakter.';
        } elseif (namaSudahAda($old['nama_kategori'], $old['id'])) {
            $errors[] = 'Nama kategori sudah ada.';
        }
        if (panjang_teks($old['deskripsi']) > 255) {
            $errors[] = 'Deskripsi maksimal 255 karakter.';
        }
        if (!in_array($old['prioritas'], $daftarPrioritas, true)) {
            $errors[] = 'Prioritas tidak valid.';
        }

        if (!$errors) {
            if ($old['id'] > 0) {
                ubahKategori($old['id'], $old['nama_kategori'], $old['deskripsi'], $old['prioritas']);
                flash('success', 'Kategori berhasil diperbarui.');
            } else {
                tambahKategori($old['nama_kategori'], $old['deskripsi'], $old['prioritas']);
                flash('success', 'Kategori berhasil ditambahkan.');
            }
            kembali();
        }

        $mode = $old['id'] > 0 ? 'edit' : 'tambah';

    } elseif ($aksiPost === 'hapus') {
        $id = ambilAngka($_POST, 'id');
        if ($id > 0 && cariKategoriById($id) !== null) {
            hapusKategori($id);
            flash('success', 'Kategori berhasil dihapus.');
        } else {
            flash('error', 'Data kategori tidak ditemukan, mungkin sudah dihapus.');
        }
        kembali();

    } elseif ($aksiPost === 'reset') {
        resetKategori();
        flash('success', 'Data dikembalikan ke data awal.');
        header('Location: index.php');
        exit;

    } else {
        kembali();
    }
}

/*PROSES GET (buka form)*/
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $aksi = ambilTeks($_GET, 'aksi');

    if ($aksi === 'tambah') {
        $mode = 'tambah';
    } elseif ($aksi === 'edit') {
        $row = cariKategoriById(ambilAngka($_GET, 'id'));
        if ($row === null) {
            flash('error', 'Data kategori tidak ditemukan.');
            kembali();
        }
        $old  = $row;
        $mode = 'edit';
    }
}

/*DATA TABEL (dengan cari & filter)*/
$dataSemua    = semuaKategori();
$dataKategori = array_values(array_filter($dataSemua, function ($k) use ($cari, $filter) {
    if ($cari !== '') {
        $haystack = huruf_kecil($k['nama_kategori'] . ' ' . $k['deskripsi']);
        if (strpos($haystack, huruf_kecil($cari)) === false) {
            return false;
        }
    }
    if ($filter !== '' && $k['prioritas'] !== $filter) {
        return false;
    }
    return true;
}));
$sedangFilter = ($cari !== '' || $filter !== '');

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori Masalah IT (A)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="navbar">
    <h1>IT Support &amp; Helpdesk</h1>
</header>

<main class="container">

    <?php if ($flash): ?>
        <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'error' ?>"
            id="flash" data-tipe="<?= e($flash['type']) ?>" role="status">
            <?= e($flash['msg']) ?>
        </div>
    <?php endif; ?>

    <?php if ($mode !== ''): ?>

        <h2 class="page-title"><?= $mode === 'edit' ? 'Edit Kategori Masalah IT' : 'Tambah Kategori Masalah IT' ?></h2>

        <?php if ($errors): ?>
            <div class="alert alert-error" role="alert">
                <ul>
                    <?php foreach ($errors as $err): ?>
                        <li><?= e($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" action="index.php" class="card form">
            <input type="hidden" name="aksi" value="simpan">
            <input type="hidden" name="id" value="<?= (int) $old['id'] ?>">
            <?= csrfField() ?>
            <?= filterFields() ?>

            <div class="form-group">
                <label for="nama_kategori">Nama Kategori <span class="req">*</span></label>
                <input type="text" id="nama_kategori" name="nama_kategori" maxlength="100"
                    value="<?= e($old['nama_kategori']) ?>" placeholder="Contoh: Hardware" required autofocus>
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="4" maxlength="255"
                        placeholder="Contoh: Keyboard rusak, laptop mati"><?= e($old['deskripsi']) ?></textarea>
            </div>

            <div class="form-group">
                <label for="prioritas">Prioritas <span class="req">*</span></label>
                <select id="prioritas" name="prioritas" required>
                    <?php foreach ($daftarPrioritas as $p): ?>
                        <option value="<?= e($p) ?>" <?= $old['prioritas'] === $p ? 'selected' : '' ?>><?= e($p) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="<?= e(halaman()) ?>" class="btn btn-secondary">Batal</a>
            </div>
        </form>

    <?php else: ?>

        <h2 class="page-title">Data Kategori Masalah IT</h2>

        <div class="toolbar">
            <div class="toolbar-left">
                <a href="<?= e(halaman(['aksi' => 'tambah'])) ?>" class="btn btn-primary">+ Tambah Kategori</a>

                <form method="post" action="index.php" class="inline"
                    data-konfirmasi="Kembalikan semua data ke data awal? Perubahan yang sudah dibuat akan hilang."
                    onsubmit="return konfirmasi(this);">
                    <input type="hidden" name="aksi" value="reset">
                    <?= csrfField() ?>
                    <button type="submit" class="btn btn-secondary">Reset Data</button>
                </form>
            </div>

            <form method="get" action="index.php" class="search-form">
                <input type="text" name="cari" value="<?= e($cari) ?>" placeholder="Cari kategori / deskripsi..."
                    aria-label="Cari kategori" data-awal="<?= e($cari) ?>">
                <select name="prioritas" aria-label="Filter prioritas" onchange="this.form.submit();">
                    <option value="">Semua Prioritas</option>
                    <?php foreach ($daftarPrioritas as $p): ?>
                        <option value="<?= e($p) ?>" <?= $filter === $p ? 'selected' : '' ?>><?= e($p) ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-primary">Cari</button>
                <?php if ($sedangFilter): ?>
                    <a href="index.php" class="btn btn-secondary">Hapus Filter</a>
                <?php endif; ?>
            </form>
        </div>

        <p class="info">Menampilkan <?= count($dataKategori) ?> dari <?= count($dataSemua) ?> kategori</p>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th class="col-no">No</th>
                        <th class="col-nama">Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th class="col-prioritas">Prioritas</th>
                        <th class="col-aksi">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!$dataKategori): ?>
                    <tr>
                        <td colspan="5" class="empty">
                            <?= $sedangFilter ? 'Tidak ada kategori yang cocok dengan pencarian.' : 'Belum ada data kategori.' ?>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($dataKategori as $i => $k): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= e($k['nama_kategori']) ?></td>
                            <td><?= e($k['deskripsi']) ?></td>
                            <td><span class="badge badge-<?= e(strtolower($k['prioritas'])) ?>"><?= e($k['prioritas']) ?></span></td>
                            <td>
                                <div class="aksi-wrap">
                                    <a href="<?= e(halaman(['aksi' => 'edit', 'id' => (int) $k['id']])) ?>" class="btn btn-edit">Edit</a>
                                    <form method="post" action="index.php"
                                        data-konfirmasi="<?= e('Yakin hapus kategori "' . $k['nama_kategori'] . '"?') ?>"
                                        onsubmit="return konfirmasi(this);">
                                        <input type="hidden" name="aksi" value="hapus">
                                        <input type="hidden" name="id" value="<?= (int) $k['id'] ?>">
                                        <?= csrfField() ?>
                                        <?= filterFields() ?>
                                        <button type="submit" class="btn btn-delete">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

</main>

<script>

    function konfirmasi(form) {
        return confirm(form.dataset.konfirmasi);
    }

    var kotakCari = document.querySelector('.search-form input[name="cari"]');
    if (kotakCari) {
        kotakCari.addEventListener('input', function () {
            if (this.value.trim() === '' && this.dataset.awal !== '') {
                this.form.submit();
            }
        });
    }

    var f = document.getElementById('flash');
    if (f && f.dataset.tipe === 'success') {
        setTimeout(function () { f.style.display = 'none'; }, 3000);
    }
</script>
</body>
</html>