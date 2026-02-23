<?php
 include '../koneksi.php';

 if(isset($_POST['submit'])){
     $kodetransaksi = $_POST['kode_transaksi'];
     $kodebrg = $_POST['kode_barang'];
     $nama = $_POST['nama_barang'];
     $harga = $_POST['harga'];
     $jumlah = $_POST['jml-brg'];
     $total = $_POST['tot-hrg'];
     $tanggal = $_POST['tanggal'];
 }

    $sql = "INSERT INTO transaksi(kode_transaksi, kode_barang,
     nama_barang,harga, jumlah, total_barang, tanggal)
           VALUES ('$kodetransaksi', '$kodebrg', '$nama',
            '$harga', '$jumlah', '$total','$tanggal')";

    $query = mysqli_query($db, $sql);

    if($query){
        echo "<script>alert('Data transaksi berhasil ditambahkan');</script>";
        header("Location: data-transaksi.php");
    } else {
        echo "<script>alert('Gagal menambahkan data transaksi: " . mysqli_error($db) . "');</script>";
        header("Location: tambah-transaksi.php");
    }

?>