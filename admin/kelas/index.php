<?php
session_start();

//Pengecekan Jika tidak ada Session role atau rolenya selain admin
//Maka di kick ke halaman landing page
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("location:../../index.php");
}

$_SESSION['menu'] = "kelas";
//Setup untuk koneksi, baseurl dan menu admin
include "../../includes/koneksi.php";
include "../../includes/baseurl.php";
include "../../includes/navbar_admin.php";
?>

<main class="flex-fill">
    <div class="container py-3">
        <div class="row">
            <div class="col-lg-6">
                <h3>Manajemen Kelas</h3>
            </div>
            <div class="col-lg-6 d-flex justify-content-end">
                <!-- Button trigger modal -->
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modaltambah">
                    tambah kelas <i class="bi bi-plus-lg"></i>
                </button>
            </div>
        </div>
        <hr>
<!-- modal tambah kelas -->
        <!-- Modal -->
        <div class="modal fade" id="modaltambah" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="input_kelas.php" method="post">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-lg-12">
                                    <label class="form-label" for="">nama kelas</label>
                                    <input type="text" class="form-control" name="nama_kelas" placeholder="masukkan nama kelas baru" required>
                                </div>
                                <div class="col-lg-12">
                                    <label class="form-label" for="">tahun ajaran</label>
                                    <input type="text" class="form-control" name="tahun_ajaran" placeholder="masukkan tahun ajaran" required>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- akhir modal tambah kelas -->

        <table class="table table-striped">
            <thead class="table-secondary">
                <tr>
                    <th>No.</th>
                    <th>Nama Kelas</th>
                    <th>Tahun Ajaran</th>
                    <th>Waktu Dibuat</th>
                    <th colspan="2">Tindakan</th>
                </tr>
            </thead>
            <tbody class="">
                <?php
                $sql = "SELECT * FROM tb_kelas";
                $sql_eksekusi = mysqli_query($koneksi, $sql);
                $no = 1;
                while ($data = mysqli_fetch_array($sql_eksekusi)) {
                ?>
                    <tr>
                        <td><?= $no; ?></td>
                        <td><?= $data['nama_kelas']; ?></td>
                        <td><?= $data['tahun_ajaran']; ?></td>
                        <td><?= $data['created_at']; ?></td>
                        <td>
                            <!-- Button trigger modal -->
                            <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#modalubah<?= $no; ?>">
                                <i class="bi bi-pen-fill"></i>
                            </button>

                            <!-- Modal -->
                            <div class="modal fade" id="modalubah<?= $no; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="ubah_kelas.php" method="post">
                                            <div class="modal-header bg-warning ">
                                                <h1 class="modal-title fs-5" id="exampleModalLabel">Modal ubah</h1>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col-lg-12">

                                                        <label class="form-label" for="">nama kelas</label>
                                                        <input type="hidden" class="form-control" value="<?= $data['id_kelas']; ?>" name="id_kelas">
                                                        <input type="text" class="form-control" value="<?= $data['nama_kelas']; ?>" name="nama_kelas" placeholder="masukkan nama kelas baru" required>
                                                    </div>
                                                    <div class="col-lg-12">
                                                        <label class="form-label" for="">tahun ajaran</label>
                                                        <input type="text" class="form-control" value="<?= $data['tahun_ajaran']; ?>" name="tahun_ajaran" placeholder="masukkan tahun ajaran" required>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                <button type="submit" class="btn btn-warning">ubah</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!--modal hapus  -->

                            <!-- Button trigger modal -->
                            <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalhapus<?= $no; ?>">
                                <i class="bi bi-trash-fill"></i>
                            </button>

                            <!-- Modal -->
                            <div class="modal fade" id="modalhapus<?= $no++; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <form action="hapus_kelas.php" method="post" class="modal-content">
                                        <div class="modal-header bg-danger text-light">
                                            <h1 class="modal-title fs-5" id="exampleModalLabel">Modal hapus</h1>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <input type="hidden" class="form-control" value="<?= $data['id_kelas']; ?>" name="id_kelas">
                                        <div class="modal-body">
                                            Apakah ada yakin menghapus kelas <?= $data['nama_kelas']; ?>????????
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-danger">hapus</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </td>
                        <!-- akhir modal tambah -->
                    </tr>
                <?php
                }
                ?>
            </tbody>
        </table>
    </div>
</main>
<?php
include "../../includes/footer.php";
?>