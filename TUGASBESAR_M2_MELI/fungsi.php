<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/koneksi.php";

$daftarPrioritas = ["High", "Medium", "Low"];

function e($teks)
{
    return htmlspecialchars(
        (string) $teks,
        ENT_QUOTES,
        "UTF-8"
    );
}

function flash($tipe = null, $pesan = null)
{
    if ($tipe === null) {
        if (!isset($_SESSION["flash"])) {
            return null;
        }

        $data = $_SESSION["flash"];
        unset($_SESSION["flash"]);

        return $data;
    }

    if ($pesan !== null) {
        $_SESSION["flash"] = [
            "tipe" => $tipe,
            "pesan" => $pesan
        ];
    }
}

function csrfField()
{
    if (empty($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(
            random_bytes(32)
        );
    }

    return '<input type="hidden" name="csrf_token" value="'
        . e($_SESSION["csrf_token"])
        . '">';
}

function csrfValid()
{
    return isset(
        $_SESSION["csrf_token"],
        $_POST["csrf_token"]
    ) && hash_equals(
        $_SESSION["csrf_token"],
        (string) $_POST["csrf_token"]
    );
}

function semuaKategori($cari = "")
{
    global $conn;

    if ($cari !== "") {
        $sql = "SELECT * FROM kategori_masalah
                WHERE nama_kategori LIKE ?
                ORDER BY id ASC";

        $stmt = $conn->prepare($sql);
        $kataKunci = "%" . $cari . "%";

        $stmt->bind_param("s", $kataKunci);
        $stmt->execute();

        $hasil = $stmt->get_result();
        $data = $hasil->fetch_all(MYSQLI_ASSOC);

        $stmt->close();

        return $data;
    }

    $sql = "SELECT * FROM kategori_masalah ORDER BY id ASC";
    $hasil = $conn->query($sql);

    return $hasil->fetch_all(MYSQLI_ASSOC);
}

function cariKategoriById($id)
{
    global $conn;

    $sql = "SELECT * FROM kategori_masalah WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $hasil = $stmt->get_result();
    $data = $hasil->fetch_assoc();

    $stmt->close();

    return $data ?: null;
}

function namaSudahAda($nama, $kecualiId = 0)
{
    global $conn;

    $sql = "SELECT id
            FROM kategori_masalah
            WHERE nama_kategori = ?
            AND id != ?
            LIMIT 1";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $nama, $kecualiId);
    $stmt->execute();

    $hasil = $stmt->get_result();
    $ada = $hasil->num_rows > 0;

    $stmt->close();

    return $ada;
}

function tambahKategori($nama, $deskripsi, $prioritas)
{
    global $conn;

    $sql = "INSERT INTO kategori_masalah
            (nama_kategori, deskripsi, prioritas)
            VALUES (?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $nama, $deskripsi, $prioritas);
    $stmt->execute();

    $stmt->close();
}

function ubahKategori($id, $nama, $deskripsi, $prioritas)
{
    global $conn;

    $sql = "UPDATE kategori_masalah
            SET nama_kategori = ?,
                deskripsi = ?,
                prioritas = ?
            WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "sssi",
        $nama,
        $deskripsi,
        $prioritas,
        $id
    );

    $stmt->execute();
    $stmt->close();
}

function hapusKategori($id)
{
    global $conn;

    $sql = "DELETE FROM kategori_masalah WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $stmt->close();
}