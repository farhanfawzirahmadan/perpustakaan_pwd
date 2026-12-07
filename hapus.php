<?php
require_once "auth.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: data.php");
    exit;
}

$id_input = isset($_POST["id"]) ? trim($_POST["id"]) : "";
$id = filter_var($id_input, FILTER_VALIDATE_INT, array("options" => array("min_range" => 1)));

if ($id === false) {
    http_response_code(400);
    exit("ID anggota tidak valid.");
}

require_once "koneksi.php";

$stmt = mysqli_prepare($koneksi, "DELETE FROM anggota WHERE id = ?");
if (!$stmt) {
    http_response_code(500);
    exit("Gagal menyiapkan penghapusan data: " . htmlspecialchars(mysqli_error($koneksi)));
}

mysqli_stmt_bind_param($stmt, "i", $id);

if (!mysqli_stmt_execute($stmt)) {
    $error = mysqli_stmt_error($stmt);
    mysqli_stmt_close($stmt);
    http_response_code(500);
    exit("Gagal menghapus data: " . htmlspecialchars($error));
}

$dihapus = mysqli_stmt_affected_rows($stmt) > 0;
mysqli_stmt_close($stmt);
mysqli_close($koneksi);

if (!$dihapus) {
    http_response_code(404);
    exit("Data anggota tidak ditemukan.");
}

header("Location: data.php?status=hapus_sukses");
exit;
