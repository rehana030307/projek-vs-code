<?php
// Koneksi ke database
$koneksi = mysqli_connect("localhost", "root", "", "hanna");

// Cek koneksi
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Simpan data (tambah/edit)
if (isset($_POST['simpan'])) {
    $judul = $_POST['judul'];
    $keterangan = $_POST['keterangan'];
    $pengarang = $_POST['pengarang'];

    if (isset($_GET['hal']) && $_GET['hal'] == "edit") {
        // Update data
        $id = $_GET['id'];
        mysqli_query($koneksi, "UPDATE hanna SET judul='$judul', keterangan='$keterangan', pengarang='$pengarang' WHERE id=$id");
    } else {
        // Tambah data baru
        mysqli_query($koneksi, "INSERT INTO hanna (judul, keterangan, pengarang) VALUES ('$judul', '$keterangan', '$pengarang')");
    }

    // Hindari form resubmission
    header("Location: terbaru.php");
    exit;
}

// Ambil data untuk edit
if (isset($_GET['hal']) && $_GET['hal'] == "edit") {
    $id = $_GET['id'];
    $edit = mysqli_query($koneksi, "SELECT * FROM hanna WHERE id=$id");
    $data = mysqli_fetch_array($edit);

    $judul = $data['judul'];
    $keterangan = $data['keterangan'];
    $pengarang = $data['pengarang'];
} else {
    $judul = '';
    $keterangan = '';
    $pengarang = '';
}

// Hapus data
if (isset($_GET['hal']) && $_GET['hal'] == "hapus") {
    $id = $_GET['id'];
    mysqli_query($koneksi, "DELETE FROM hanna WHERE id=$id");

    header("Location: terbaru.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Handphone</title>
</head>
<body>
    <h2>Tambah Data</h2>
    <form method="POST" action="">
        <label>Judul:</label><br>
        <input type="text" name="judul" value="<?= $judul ?>"><br><br>

        <label>Keterangan:</label><br>
        <textarea name="keterangan"><?= $keterangan ?></textarea><br><br>

        <label>Pengarang:</label><br>
        <input type="text" name="pengarang" value="<?= $pengarang ?>"><br><br>

        <button type="submit" name="simpan">Simpan</button>
    </form>

    <h2>Data Handphone</h2>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Judul</th>
            <th>Keterangan</th>
            <th>Pengarang</th>
            <th>Aksi</th>
        </tr>
        <?php
        $result = mysqli_query($koneksi, "SELECT * FROM hanna");
        while ($row = mysqli_fetch_array($result)) {
        ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['judul'] ?></td>
                <td><?= $row['keterangan'] ?></td>
                <td><?= $row['pengarang'] ?></td>
                <td>
                    <a href="terbaru.php?hal=edit&id=<?= $row['id'] ?>">Edit</a> |
                    <a href="terbaru.php?hal=hapus&id=<?= $row['id'] ?>" onclick="return confirm('Yakin ingin hapus?')">Hapus</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>