<?php
include "../../includes/koneksi.php";

$nama_kategori  = $_POST['nama_kategori'];

$sql   ="INSERT INTO tb_kategori(nama_kategori) VALUES ('$nama_kategori')";
$sql_eksekusi   = mysqli_query($koneksi, $sql);
if ($sql_eksekusi) {
    header("location:index.php");
} else {
    echo"gagal tambah kelas";
}
?>