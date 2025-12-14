<?= $this->extend('Karyawan/template') ?>

<?= $this->section('biodatainput') ?>
<!-- Form Start -->
<div class="container-fluid pt-4 px-4">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8 col-sm-10">

        <?php if (session()->getFlashdata('pesan')): ?>
            <script>
                alert("<?= session()->getFlashdata('pesan') ?>");
            </script>
        <?php endif; ?>

            <form class="form-horizontal" action="<?= base_url() ?>karyawan/biodatasimpan" method="POST" enctype="multipart/form-data">
                <div class="bg-secondary rounded h-100 p-4">
                    <center>
                    <h4 class="mb-1">Hai <?= $nama ?>!</h4>
                    <h5 class="mb-4">Silahkan isi biodata anda terlebih dahulu ~</h5>
                    </center>

                    <input type="hidden" name="id" value="<?= $id ?>">

                    <div class="form-floating mb-3">
                        <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" placeholder="Masukkan Tanggal Lahir" required>
                        <label for="tanggal_lahir">Tanggal Lahir</label>
                    </div>

                    <div class="form-floating mb-3">
                        <select class="form-select bg-secondary text-grey" id="jenis_kelamin" name="jenis_kelamin" required>
                            <option value="">--- PILIH JENIS KELAMIN</option>
                            <option value="Pria">Pria</option>
                            <option value="Wanita">Wanita</option>
                        </select>
                        <label for="jenis_kelamin">Jenis Kelamin</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="no_telp" name="no_telp" placeholder="Masukkan Nomor Telepon" required>
                        <label for="no_telp">Nomor Telepon</label>
                    </div>

                    <div class="form-floating mb-3">
                        <select class="form-select bg-secondary text-grey" id="status" name="status" required>
                            <option value="">--- PILIH STATUS KARYAWAN</option>
                            <option value="Tetap">Tetap</option>
                            <option value="Honorer">Honorer</option>
                        </select>
                        <label for="status">Status Karyawan</label>
                    </div>

                    <div class="form-floating mb-3">
                        <select class="form-select bg-secondary text-grey" id="jabatan" name="jabatan" required>
                            <option value="">--- PILIH JABATAN</option>
                            <option value="Manager">Manager</option>
                            <option value="Asisten Manager">Asisten Manager</option>
                            <option value="Kepala Divisi">Kepala Divisi</option>
                            <option value="Staff">Staff</option>
                        </select>
                        <label for="jabatan">Jabatan</label>
                    </div>

                    <div class="form-floating mb-3">
                        <select class="form-select bg-secondary text-grey" id="departemen" name="id_departemen" required>
                            <option value="">--- PILIH DEPARTEMEN</option>
                            <?php foreach ($departemen as $dpt): ?>
                                <option value="<?= esc($dpt['id_departemen']) ?>">
                                    <?= esc($dpt['departemen']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <label for="departemen">Departemen</label>
                    </div>

                    <div class="mb-3">
                        <label for="foto" class="form-label text-light">Foto</label>
                        <input class="form-control bg-dark text-light" type="file" id="foto" name="foto" accept="image/*" required>
                    </div>

                    <button type="submit" class="btn btn-danger">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Form End -->
<?= $this->endSection() ?>
