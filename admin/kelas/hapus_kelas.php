<?php
include "../../includes/koneksi.php";

$id_kelas       =$_POST['id_kelas'];

$sql    = "DELETE FROM tb_kelas WHERE id_kelas=$id_kelas";
$sql_eksekusi   = mysqli_query($koneksi, $sql);
if ($sql_eksekusi) {
    header("location:index.php");
} else {
    echo"gagalhapuskelas";
}
?>