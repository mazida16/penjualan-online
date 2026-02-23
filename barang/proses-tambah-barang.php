<?php
 include '../koneksi.php';

 if(isset($_POST['submit'])){
     $kode = $_POST['kode_barang'];
     $nama = $_POST['nama_barang'];
     $merk = $_POST['merk'];
     $harga = $_POST['harga'];
     $jumlah = $_POST['jumlah'];
 }

    $sql = "INSERT INTO barang (kode_barang, nama_barang, merk, harga, jumlah)
            VALUES ('$kode', '$nama', '$merk', '$harga', '$jumlah')"; 

    $query = mysqli_query($db, $sql);

    if($query){
        echo "<script>alert('Data barang berhasil ditambahkan');</script>";
        header("Location: data-barang.php");
    } else {
      echo "<script>alert('Gagal menambahkan data barang');</script>";
      header("Location: tambah-barang.php");
    }

 ?>