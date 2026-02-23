<?php
 include '../koneksi.php';

 if(isset($_POST['submit'])){
     $kode = $_POST['kode_barang'];
     $nama = $_POST['nama_barang'];
     $merk = $_POST['merk'];
     $harga = $_POST['harga'];
     $jumlah = $_POST['jumlah'];
 }

    $sql = "UPDATE barang SET nama_barang='$nama', merk='$merk', harga='$harga', jumlah='$jumlah' WHERE kode_barang='$kode'";

    $query = mysqli_query($db, $sql);

    if($query){
        echo "<script>alert('Data barang berhasil ditambahkan');</script>";
        header("Location: data-barang.php");
    } else {
      echo "<script>alert('Gagal menambahkan data barang');</script>";
      header("Location: form-edit-barang.php");
    }

 ?>