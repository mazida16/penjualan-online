<?php
 include '../koneksi.php';

 if(isset($_POST['submit'])){
     $kode_transaksi = $_POST['kode_transaksi'];
     $kode_barang = $_POST['kode_barang'];
     $nama_barang = $_POST['nama_barang'];
     $harga = $_POST['harga'];
     $jumlah = $_POST['jumlah'];
     $total_barang = $_POST['total_barang'];
     $tanggal = $_POST['tanggal'];

    $sql = "UPDATE transaksi SET kode_barang='$kode_barang', nama_barang='$nama_barang', harga='$harga', jumlah='$jumlah', total_barang='$total_barang', tanggal='$tanggal' WHERE kode_transaksi='$kode_transaksi'";
    $result = mysqli_query($db, $sql);
    
    if($result){
        echo "<script>alert('Data transaksi berhasil diubah');</script>";
        header("Location: data-transaksi.php");
    } else {
      echo "<script>alert('Gagal mengubah data transaksi');</script>";
      header("Location: tambah-transaksi.php");
    }
 }
 ?>