<?= $this->extend('Admin/template') ?>

<?= $this->section('biodataedit') ?>
            <!-- Form Start -->
            <div class="container-fluid pt-4 px-4">
                <div class="row g-4">
                    <div class="col-sm-12 col-xl-6">
                        <form class="form-horizontal" action="<?= base_url()?>admin/biodataupdate" method="POST">
                        <div class="bg-secondary rounded h-100 p-4">
                            <h4 class="mb-4">Edit Biodata Karyawan</h4>
                            <div class="form-floating mb-3">
                                <input type="hidden" class="form-control" id="floatingInput" name="id" value="<?= $biodata['id'] ?>">
                                <label for="floatingInput">ID</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="floatingInput" name = "nama" value="<?= $biodata['nama'] ?>" placeholder="Masukkan Nama" required>
                                <label for="floatingInput">Nama</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="date" class="form-control" id="floatingInput" name = "tanggal_lahir" value="<?= $biodata['tanggal_lahir'] ?>" placeholder="Masukkan Tanggal Lahir" required>
                                <label for="floatingInput">Tanggal Lahir</label>
                            </div>
                            <div class="form-floating mb-3">
                                <select class="form-select bg-secondary text-grey" id="jenis_kelamin" name="jenis_kelamin" required>
                                    <option value="">--- PILIH JENIS KELAMIN</option>
                                    <option value="Pria" <?= $biodata['jenis_kelamin'] == 'Pria' ? 'selected' : '' ?>>Pria</option>
                                    <option value="Wanita" <?= $biodata['jenis_kelamin'] == 'Wanita' ? 'selected' : '' ?>>Wanita</option>
                                </select>
                                <label for="jenis_kelamin">Jenis Kelamin</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="floatingInput" name = "no_telp" value="<?= $biodata['no_telp'] ?>" placeholder="Masukkan Nomor Telepon" required>
                                <label for="floatingInput">Nomor Telepon</label>
                            </div>
                            <div class="form-floating mb-3">
                                <select class="form-select bg-secondary text-grey" id="status" name="status" required>
                                    <option value="">--- PILIH STATUS KARYAWAN</option>
                                    <option value="Tetap" <?= $biodata['status'] == 'Tetap' ? 'selected' : '' ?>>Tetap</option>
                                    <option value="Honorer" <?= $biodata['status'] == 'Honorer' ? 'selected' : '' ?>>Honorer</option>
                                </select>
                                <label for="status">Status Karyawan</label>
                            </div>

                            <div class="form-floating mb-3">
                                <select class="form-select bg-secondary text-grey" id="jabatan" name="jabatan" required>
                                    <option value="">--- PILIH JABATAN</option>
                                    <option value="Manager" <?= $biodata['jabatan'] == 'Manager' ? 'selected' : '' ?>>Manager</option>
                                    <option value="Asisten Manager" <?= $biodata['jabatan'] == 'Asisten Manager' ? 'selected' : '' ?>>Asisten Manager</option>
                                    <option value="Kepala Divisi" <?= $biodata['jabatan'] == 'Kepala Divisi' ? 'selected' : '' ?>>Kepala Divisi</option>
                                    <option value="Staff" <?= $biodata['jabatan'] == 'Staff' ? 'selected' : '' ?>>Staff</option>
                                </select>
                                <label for="jabatan">Jabatan</label>
                            </div>
                            <div class="form-floating mb-3">
                                <select class="form-select bg-secondary text-grey" id="departemen" name="id_departemen" required>
                                    <option value="">--- PILIH DEPARTEMEN</option>
                                    <?php foreach ($departemen as $dpt): ?>
                                        <option value="<?= esc($dpt['id_departemen']) ?>" 
                                            <?= $biodata['id_departemen'] == $dpt['id_departemen'] ? 'selected' : '' ?>>
                                            <?= esc($dpt['departemen']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <label for="departemen">Departemen</label>
                            </div>
                            <button type="submit" class="btn btn-danger">Simpan</button>
                        </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- Form End -->
<?= $this->endSection() ?>
