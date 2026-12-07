<?php
require_once "auth.php";
require_once "koneksi.php";

$id = isset($_POST["id"]) ? (int) $_POST["id"] : 0;
$no_anggota = isset($_POST["no_anggota"]) ? trim($_POST["no_anggota"]) : "";
$nama_lengkap = isset($_POST["nama_lengkap"]) ? trim($_POST["nama_lengkap"]) : "";
$email = isset($_POST["email"]) ? trim($_POST["email"]) : "";
$no_hp = isset($_POST["no_hp"]) ? trim($_POST["no_hp"]) : "";
$jenis_anggota = isset($_POST["jenis_anggota"]) ? trim($_POST["jenis_anggota"]) : "";
$alamat = isset($_POST["alamat"]) ? trim($_POST["alamat"]) : "";

$errors = array();

if ($id < 1) {
    $errors[] = "ID anggota tidak valid.";
}
if ($no_anggota === "") {
    $errors[] = "Nomor anggota harus diisi.";
}
if ($nama_lengkap === "") {
    $errors[] = "Nama lengkap harus diisi.";
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Format email tidak valid.";
}
if ($no_hp === "") {
    $errors[] = "Nomor HP harus diisi.";
}
if ($jenis_anggota === "") {
    $errors[] = "Jenis anggota harus dipilih.";
}
if ($alamat === "") {
    $errors[] = "Alamat harus diisi.";
}   

if (count($errors) > 0) {
    echo "<h3>Data belum valid</h3><ul>";
    foreach ($errors as $pesan) {
        echo "<li>" . htmlspecialchars($pesan) . "</li>";
    }
    echo "</ul><a href='javascript:history.back()'>Kembali</a>";
    exit;
}

$sql = "UPDATE anggota SET no_anggota = ?, nama_lengkap = ?, email = ?, no_hp = ?, "
     . "jenis_anggota = ?, alamat = ? WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param(
    $stmt,
    "ssssssi",  
    $no_anggota,
    $nama_lengkap,
    $email,
    $no_hp,
    $jenis_anggota,
    $alamat,
    $id
);

if (mysqli_stmt_execute($stmt)) {
    header("Location: data.php?status=ubah_sukses");
    exit;
}

echo "Data gagal diperbarui: " . htmlspecialchars(mysqli_stmt_error($stmt));