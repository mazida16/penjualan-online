<?php
include("../koneksi.php");

if(isset($_GET['kode_barang'])){
    $kode_barang = $_GET['kode_barang'];
    $query = "SELECT * FROM barang WHERE kode_barang = '$kode_barang'";
    $result = mysqli_query($db, $query);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Edit Barang</h1>
    <form action="proses-edit-barang.php" method="post">
        <?php
        if(mysqli_num_rows($result)==1){
         while($row = mysqli_fetch_array($result)){
            
         
        
        ?>
        <fieldset>
        <br>    
        Kode barang: <input type="text" name="kode_barang" value="<?php echo $row['kode_barang']?>"><br />
        <br>
        Nama barang: <input type="text" name="nama_barang" value="<?php echo $row['nama_barang']?>"><br />
        <br>
        Merk: <input type="text" name="merk" value="<?php echo $row['merk']?>"><br />
        <br>
        harga barang: <input type="number" name="harga" value="<?php echo $row['harga']?>"><br />
        <br>
        jumlah persediaan: <input type="number" name="jumlah" value="<?php echo $row['jumlah']?>"><br />
        <br> 

        <button type="submit" name="submit">Simpan</button>
        </fieldset>
        <?php
         }
        }
        ?>
    </form>
</body>
</html>