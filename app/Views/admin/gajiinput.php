<?= $this->extend('Admin/template') ?>

<?= $this->section('gajiinput') ?>
<!-- Form Start -->
<div class="container-fluid pt-4 px-4">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <form class="form-horizontal" action="<?= base_url()?>admin/gajisimpan" method="POST">
                <div class="bg-secondary rounded h-100 p-4">
                    <h4 class="mb-4">Tambah Penggajian</h4>

                    <div class="form-floating mb-3">
                        <select class="form-select bg-secondary text-white" id="id_karyawan" name="id" required>
                            <option value="">--- PILIH KARYAWAN ---</option>
                            <?php foreach ($idbio as $db): ?>
                                <option value="<?= esc($db['id']) ?>">
                                    <?= esc($db['id']) ?> - <?= esc($db['nama']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <label for="id_karyawan">ID Karyawan</label>
                    </div>
                    
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="floatingInput" name="periode" placeholder="Masukkan Periode" required>
                        <label for="floatingInput">Periode</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="floatingInput" name="gaji_pokok" placeholder="Masukkan Gaji Pokok" required>
                        <label for="floatingInput">Gaji Pokok</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="floatingInput" name="tunjangan_transportasi" placeholder="Masukkan Tunjangan Transportasi" required>
                        <label for="floatingInput">Tunjangan Transportasi</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="floatingInput" name="tunjangan_makanan" placeholder="Masukkan Uang Makan" required>
                        <label for="floatingInput">Uang Makan</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="floatingInput" name="bonus" placeholder="Masukkan Bonus" required>
                        <label for="floatingInput">Bonus</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="floatingInput" name="jumlah_lembur" placeholder="Masukkan Jumlah Hari Lembur" required>
                        <label for="floatingInput">Jumlah Hari Lembur</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="floatingInput" name="jumlah_izin" placeholder="Masukkan Jumlah Izin" required>
                        <label for="floatingInput">Jumlah Izin</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="floatingInput" name="jumlah_alpa" placeholder="Masukkan Jumlah Alpa" required>
                        <label for="floatingInput">Jumlah Alpa</label>
                    </div>

                    <button type="submit" class="btn btn-danger">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Form End -->
<?= $this->endSection() ?>
