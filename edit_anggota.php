<?php
require_once ("auth.php");
require_once ("koneksi.php");

$id = $_GET["id"];
$sql = "SELECT * FROM anggota WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $sql);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$hasil = mysqli_stmt_get_result($stmt);
if (mysqli_num_rows($hasil) === 0) {
    echo "Data tidak ditemukan.";
    exit;
}
$data = mysqli_fetch_assoc($hasil);
$stmt->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Anggota</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input, select, textarea { width: 320px; padding: 6px; }
        button { margin-top: 14px; padding: 7px 16px; }
    </style>
</head>
<body>
    <h2>Edit Anggota</h2>
    <form action="proses_update.php" method="post">
        <input type="hidden" name="id" value="<?= $data["id"]; ?>">

            <label for="no_anggota">Nomor Anggota</label>
            <input id="no_anggota" type="text" name="no_anggota"
                   value="<?= htmlspecialchars($data["no_anggota"]); ?>" maxlength="15" required>

            <label for="nama_lengkap">Nama Lengkap</label>
            <input id="nama_lengkap" type="text" name="nama_lengkap"
                   value="<?= htmlspecialchars($data["nama_lengkap"]); ?>" maxlength="100" required>

            <label for="email">Email</label>
            <input id="email" type="email" name="email"
                   value="<?= htmlspecialchars($data["email"]); ?>" maxlength="100" required>

            <label for="no_hp">Nomor HP</label>
            <input id="no_hp" type="text" name="no_hp"
                   value="<?= htmlspecialchars($data["no_hp"]); ?>" maxlength="13" required>

            <label for="jenis_anggota">Jenis Anggota</label>
            <select id="jenis_anggota" name="jenis_anggota" required>
                <?php foreach (["Mahasiswa", "Dosen", "Tenaga Kependidikan"] as $jenis) { ?>
                    <option value="<?= $jenis ?>" <?= $data["jenis_anggota"] === $jenis ? "selected" : ""; ?>>
                        <?= $jenis ?>
                    </option>
                <?php } ?>
            </select>

            <label for="alamat">Alamat</label>
            <textarea id="alamat" name="alamat" rows="4" required><?= htmlspecialchars($data["alamat"]); ?></textarea>

        <button type="submit" name="update">Simpan</button>
        <a href="data.php">Kembali</a>
    </form>
</body>
</html>
