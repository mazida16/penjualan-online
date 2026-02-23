<?php
include("../koneksi.php");

$query = "SELECT * FROM transaksi";
$result = mysqli_query($db, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Transaksi</title>
</head>
<body>
    <h1>Data Transaksi</h1>
    <nav>
        <ul>
            <li><a href="tambah-barang.php">Tambah transaksi</a></li>
            <li><a href="../index.php">Kembali</a></li>
        </ul>
</nav>
<table border="1">
    <tr>
        <th>Kode transaksi</th>
        <th>Kode barang</th>
        <th>Nama Barang</th>
        <th>harga</th>
        <th>jumlah</th>
        <th>Total Harga</th>
        <th>Tanggal</th>
        <th>tindakan</th>
</tr>
</thead>
<tbody>
    <?php
    $sql = "SELECT * FROM transaksi";
    $query = mysqli_query($db,$sql);

    while($transaksi = mysqli_fetch_array($query)) {
        echo "<tr>";
        echo "<td>".$transaksi['kode_transaksi']."</td>";
        echo "<td>".$transaksi['kode_barang']."</td>";
        echo "<td>".$transaksi['nama_barang']."</td>";
        echo "<td> Rp. ".number_format($transaksi['harga'], 0, ',', '.')."</td>";
        echo "<td>".$transaksi['jumlah']."</td>";
        echo "<td> Rp. ". number_format($transaksi['total_barang'], 0, ',', '.')."</td>";
        echo "<td>".$transaksi['tanggal']."</td>";
       

        echo "<td>";
        echo "<a href='form-edit-transaksi.php?kode_transaksi=".$transaksi['kode_transaksi']."'>Edit</a> | ";
        echo "<a href='hapus-transaksi.php?kode_transaksi=".$transaksi['kode_transaksi']."'>Hapus</a>";
        echo  "</td>";
    
        echo "</tr>";
    }

    ?>
</tbody>
</table>
    <p>Total: <?php echo mysqli_num_rows($query)?></p>
</body>
</html>