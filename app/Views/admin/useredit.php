<?= $this->extend('Admin/template') ?>

<?= $this->section('useredit') ?>
<!-- Form Start -->
<div class="container-fluid pt-4 px-4">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <form class="form-horizontal" action="<?= base_url() ?>admin/userupdate" method="POST">
                <div class="bg-secondary rounded h-100 p-4">
                    <h4 class="mb-4">Edit User</h4>

                    <input type="hidden" name="id" value="<?= $pengguna['id'] ?>">

                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="floatingInput" name="nama" value="<?= $pengguna['nama'] ?>" placeholder="Masukkan Nama" required>
                        <label for="floatingInput">Nama</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input type="password" class="form-control" id="floatingInput" name="password" placeholder="Masukkan Password" required>
                        <label for="floatingInput">Password</label>
                    </div>

                    <div class="form-floating mb-3">
                        <select class="form-select bg-secondary text-white" id="floatingInput" name="level_id" required>
                            <option value="">--- PILIH POSISI</option>
                            <option value="1" <?= $pengguna['level_id'] == 1 ? 'selected' : '' ?>>Admin</option>
                            <option value="2" <?= $pengguna['level_id'] == 2 ? 'selected' : '' ?>>Karyawan</option>
                        </select>
                        <label for="floatingInput">Posisi</label>
                    </div>

                    <button type="submit" class="btn btn-danger">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Form End -->
<?= $this->endSection() ?>
