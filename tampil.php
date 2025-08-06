<!DOCTYPE html>
<html>
<head>
    <title>Daftar Buku</title>
</head>
<body>
    <h2>Daftar Buku</h2>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>id</th>
            <th>judul</th>
            <th>ket</th>
            <th>pengarang</th>
        </tr> 
        <?php
        include 'koneksi.php';

        $query = "SELECT * FROM hanna";
        $result = mysqli_query($koneksi, $query);

        if(mysqli_num_rows($result) > 0){
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['judul']}</td>
                        <td>{$row['keterangan']}</td>
                        <td>{$row['pengarang']}</td>
                    </tr>";
            }
        } else {
            echo "<tr><td colspan='4'>Data buku kosong</td></tr>";
        }
        ?> 
    </table>  
</body>
</html>