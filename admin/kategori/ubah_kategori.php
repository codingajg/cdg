<?php
include "../../includes/koneksi.php";

$id_kategori    =$_POST['id_kategori'];
$nama_kategori  =$_POST['nama_kategori'];

$sql    ="UPDATE tb_kategori SET nama_kategori ='$nama_kategori' WHERE id_kategori =$id_kategori";
$sql_eksekusi   = mysqli_query($koneksi, $sql);
if ($sql_eksekusi) {
    header("location:index.php");
} else {
    echo"gaagal ubah kategori";
}
?>