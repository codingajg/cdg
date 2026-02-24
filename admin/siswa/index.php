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
            <div class="col-lg-6 d-flex justify-content-end ">
                <!-- Button trigger modal -->
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
                    Tambah kelas <i class="bi bi-plus-lg"></i>
                </button>
            </div>
            <hr class="mt-3">

            <!-- Modal -->
            <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <form action="input_siswa.php" method="post" class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-lg-6">
                                    <label class="form-label" for="">Nis</label>
                                    <input type="number" class="form-control" name="nis" placeholder="masukkan nis" required>
                                </div>
                                <div class="col-lg-12">
                                    <label class="form-label" for="">Nama</label>
                                    <input type="text" class="form-control" name="nama" placeholder="masukan nama" required>
                                </div>
                                <div class="col-lg-12">
                                    <label class="form-label" for="">Email</label>
                                    <input type="email" class="form-control" name="email" placeholder="masukan emial" required>
                                </div>
                                <div class="col-lg-12">
                                    <label class="form-label" for="">password</label>
                                    <input type="password" class="form-control mb-1" name="password" placeholder="" required>
                                </div>
                                <div class="col-lg-12">
                                    <label class="form-label" for="">Jenis kelamin</label>
                                </div>
                                <div class="col-lg-12 d-flex justify-content-lg-start">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" value="L" name="jenis_kelamin" id="radioDefault1">
                                        <label class="form-check-label" for="radioDefault1">
                                            laki-laki
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" value="P" name="jenis_kelamin" id="radioDefault2" checked>
                                        <label class="form-check-label" for="radioDefault2">
                                            perempuan
                                        </label>
                                    </div>
                                </div>
                                <div class="col-lg-12 mt-3">
                                    <label class="form-label" for="">Kelas</label>
                                    <select class="form-select" name="id_kelas" aria-label="Default select example"">
                                            <option selected>pilih kelas</option>
                                            <?php
                                            $sql    = "SELECT * FROM tb_kelas where nama_kelas !='admin'";
                                            $sql_eksekusi   = mysqli_query($koneksi, $sql);
                                            while ($data = mysqli_fetch_array($sql_eksekusi)) {
                                            ?>
                                            <option value=" <?= $data['id_kelas'] ?>"><?= $data['nama_kelas'] ?></option>
                                    <?php
                                            }
                                    ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Tambah</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <table class="table table-striped">
            <thead class="table-secondary">
                <tr>
                    <th>No.</th>
                    <th>Nis</th>
                    <th>Nama siswa</th>
                    <th>Email</th>
                    <th>Jenis kelamin</th>
                    <th>Kelas</th>
                    <th>Peran</th>
                    <th>Waktu dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody class="">
                <?php
                $sql = "SELECT * FROM tb_user as tbu 
                inner join tb_kelas as tbk
                 on tbu.id_kelas = tbk.id_kelas
                 WHERE role !='admin'";
                $sql_eksekusi = mysqli_query($koneksi, $sql);
                $no = 1;
                $tabel_data = [];
                while ($data = mysqli_fetch_array($sql_eksekusi)) {
                    $tabel_data[]= $data;
                }
                foreach ($tabel_data as $data) {
                
                
                ?>
                    <tr>
                        <td><?= $no; ?></td>
                        <td><?= $data['nis']; ?></td>
                        <td><?= $data['nama']; ?></td>
                        <td><?= $data['email']; ?></td>
                        <td><?= $data['jenis_kelamin']; ?></td>
                        <td><?= $data['nama_kelas']; ?></td>
                        <td><?= $data['role']; ?></td>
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
                                            <div class="modal-header">
                                                <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <label class="form-label" for="">Nis</label>
                                                        <input type="number" class="form-control" name="nis" placeholder="masukkan nis" required>
                                                    </div>
                                                    <div class="col-lg-12">
                                                        <label class="form-label" for="">Nama</label>
                                                        <input type="text" class="form-control" name="nama" placeholder="masukan nama" required>
                                                    </div>
                                                    <div class="col-lg-12">
                                                        <label class="form-label" for="">Email</label>
                                                        <input type="email" class="form-control" name="email" placeholder="masukan emial" required>
                                                    </div>
                                                    <div class="col-lg-12">
                                                        <label class="form-label" for="">password</label>
                                                        <input type="password" class="form-control mb-1" name="password" placeholder="" required>
                                                    </div>
                                                    <div class="col-lg-12">
                                                        <label class="form-label" for="">Jenis kelamin</label>
                                                    </div>
                                                    <div class="col-lg-12 d-flex justify-content-lg-start">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="radio" value="L" name="jenis_kelamin" id="radioDefault1">
                                                            <label class="form-check-label" for="radioDefault1">
                                                                laki-laki
                                                            </label>
                                                        </div>
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="radio" value="P" name="jenis_kelamin" id="radioDefault2" checked>
                                                            <label class="form-check-label" for="radioDefault2">
                                                                perempuan
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-12 mt-3">
                                                        <label class="form-label" for="">Kelas</label>
                                                        <select class="form-select" name="id_kelas" aria-label="Default select example"">
                                            <option selected>pilih kelas</option>
                                            <?php
                                            $sql    = "SELECT * FROM tb_kelas where nama_kelas !='admin'";
                                            $sql_eksekusi   = mysqli_query($koneksi, $sql);
                                            while ($data = mysqli_fetch_array($sql_eksekusi)) {
                                            ?>
                                            <option value=" <?= $data['id_kelas'] ?>"><?= $data['nama_kelas'] ?></option>
                                                        <?php
                                                    }
                                                        ?>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                <button type="submit" class="btn btn-primary">Tambah</button>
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