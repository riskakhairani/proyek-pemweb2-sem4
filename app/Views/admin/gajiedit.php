<?= $this->extend('Admin/template') ?>

<?= $this->section('gajiedit') ?>
<!-- Form Start -->
<div class="container-fluid pt-4 px-4">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <form class="form-horizontal" action="<?= base_url()?>admin/gajiupdate" method="POST">
                <div class="bg-secondary rounded h-100 p-4">
                    <h4 class="mb-4">Edit Penggajian</h4>

                    <input type="hidden" name="id_gaji" value="<?= $gaji['id_gaji'] ?>" required>

                    <input type="hidden" name="id" value="<?= $gaji['id'] ?>">

                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="periode" name="periode" value="<?= $gaji['periode'] ?>" placeholder="Masukkan Periode" required>
                        <label for="periode">Periode</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="gaji_pokok" name="gaji_pokok" value="<?= $gaji['gaji_pokok'] ?>" placeholder="Masukkan Gaji Pokok" required>
                        <label for="gaji_pokok">Gaji Pokok</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="tunjangan_transportasi" name="tunjangan_transportasi" value="<?= $gaji['tunjangan_transportasi'] ?>" placeholder="Masukkan Tunjangan Transportasi" required>
                        <label for="tunjangan_transportasi">Tunjangan Transportasi</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="tunjangan_makanan" name="tunjangan_makan" value="<?= $gaji['tunjangan_makan'] ?>" placeholder="Masukkan Uang Makan" required>
                        <label for="tunjangan_makan">Uang Makan</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="bonus" name="bonus" value="<?= $gaji['bonus'] ?>" placeholder="Masukkan Bonus" required>
                        <label for="bonus">Bonus</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="jumlah_lembur" name="jumlah_lembur" value="<?= $gaji['jumlah_lembur'] ?>" placeholder="Masukkan Jumlah Hari Lembur" required>
                        <label for="jumlah_lembur">Jumlah Hari Lembur</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="jumlah_izin" name="jumlah_izin" value="<?= $gaji['jumlah_izin'] ?>" placeholder="Masukkan Jumlah Izin" required>
                        <label for="jumlah_izin">Jumlah Izin</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="jumlah_alpa" name="jumlah_alpa" value="<?= $gaji['jumlah_alpa'] ?>" placeholder="Masukkan Jumlah Alpa" required>
                        <label for="jumlah_alpa">Jumlah Alpa</label>
                    </div>
                    <button type="submit" class="btn btn-danger">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Form End -->
<?= $this->endSection() ?>
