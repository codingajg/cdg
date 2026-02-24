<?php
session_start();

//Pengecekan Jika tidak ada Session role atau rolenya selain admin
//Maka di kick ke halaman landing page
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("location:../../index.php");
}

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
                    Tambah kategori <i class="bi bi-plus-lg"></i>
                </button>
            </div>

            <!-- modal tambah kategori -->
            <!-- Modal -->
            <div class="modal fade" id="modaltambah" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form action="input_kategori.php" method="post">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Modal tambah kategori</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <label class="form-label" for="">nama kelas</label>
                                        <input type="text" class="form-control" name="nama_kategori" placeholder="masukkan nama kategori baru" required>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">tambah</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- akhir modal tambah kelas -->
        </div>
        <hr>
        <table class="table table-striped">
            <thead class="table-secondary">
                <tr>
                    <th>No</th>
                    <th>Nama kategori</th>
                    <th>Waktu dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody class="table-striped">
                <?php
                $sql    = "SELECT * FROM tb_kategori";
                $sql_eksekusi   = mysqli_query($koneksi, $sql);
                $no     = 1;
                while ($data = mysqli_fetch_array($sql_eksekusi)) {
                ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $data['nama_kategori'] ?></td>
                        <td><?= $data['created_at'] ?></td>
                        <td>
                            <!-- Button trigger modal -->
                            <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#modalubah<?= $no; ?>">
                                <i class="bi bi-pen-fill"></i>
                            </button>

                            <!-- Modal -->
                            <div class="modal fade" id="modalubah<?= $no; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <form action="ubah_kategori.php" method="post" class="modal-content">
                                        <div class="modal-header bg-warning ">
                                            <h1 class="modal-title fs-5" id="exampleModalLabel">Modal ubah</h1>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <label class="form-label" for="">nama kategori</label>
                                                    <input type="hidden" class="form-control" value="<?= $data['id_kategori']; ?>" name="id_kategori" placeholder="masukkan nama kategori baru" required>
                                                    <input type="text" class="form-control" value="<?= $data['nama_kategori']; ?>" name="nama_kategori" placeholder="masukkan nama kategori baru" required>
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

                            <!-- modal-hapus -->
                             <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalhapus<?= $no; ?>">
                                <i class="bi bi-trash-fill"></i>
                            </button>

                            <!-- Modal -->
                            <div class="modal fade" id="modalhapus<?= $no; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <form action="hapus_kategori.php" method="get" class="modal-content">
                                        <div class="modal-header bg-danger text-light ">
                                            <h1 class="modal-title fs-5" id="exampleModalLabel">Modal ubah</h1>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row">
                                                <input type="hidden" class="form-control" value="<?= $data['id_kategori']; ?>" name="id_kategori">
                                                <h5>apa anda yakin mau hapus <?= $data['nama_kategori']; ?></h5>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-danger">hapus</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </td>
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