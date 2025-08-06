<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hanna"; // Ganti jika nama databasenya bukan ini

// Koneksi ke database
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Proses saat form disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $judul = $_POST["judul"];
    $keterangan = $_POST["keterangan"];
    $pengarang = $_POST["pengarang"];

    $sql = "INSERT INTO hanna (judul, keterangan, pengarang) VALUES ('$judul', '$keterangan', '$pengarang')";

    if (mysqli_query($conn, $sql)) {
        echo "Data berhasil ditambahkan.";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }

    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data Buku</title>
</head>
<body>
    <h2>Form Tambah Data Buku</h2>
    <form method="POST" action="">
        <label>Judul:</label><br>
        <input type="text" name="judul" required><br><br>

        <label>Keterangan:</label><br>
        <textarea name="keterangan" rows="4" cols="50"></textarea><br><br>

        <label>Pengarang:</label><br>
        <input type="text" name="pengarang"><br><br>

        <input type="submit" value="Simpan">
    </form>
</body>
</html>