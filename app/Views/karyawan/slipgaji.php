<?= $this->extend('Karyawan/template') ?>

<?= $this->section('slipgaji') ?>
<div class="container-fluid pt-4 px-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
                <div class="bg-secondary text-center rounded p-4">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h4 class="mb-0">Slip Gaji Periode <?= $gaji['periode'] ?></h4>
                        <div class="d-flex align-items-center justify-content-between mb-4 mt-4">
                            <h6 class="card-title">
                                <div class="nav-item dropdown">
                                    <a href="#" class="nav-link dropdown-toggle d-flex align-items-center" data-bs-toggle="dropdown">
                                        <i class="fa fa-file-invoice-dollar me-2"></i>
                                        <span class="d-none d-lg-inline-flex">Cek Slip Gaji</span>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-end bg-secondary border-0 rounded-0 rounded-bottom m-0">
                                        <?php if (!empty($periode_gaji)): ?>
                                            <?php foreach ($periode_gaji as $periode): ?>
                                                <a href="<?= base_url('karyawan/slipgaji/' . urlencode($periode['periode'])) ?>" class="dropdown-item text-light">
                                                    <?= $periode['periode'] ?>
                                                </a>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <span class="dropdown-item text-muted">Belum Ada Data</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </h6>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table text-start align-middle table-hover mb-0 table-no-border">
                            <tr class="text-white">
                                <th scope="col">Nama Karyawan</th>
                                <td>:</td>
                                <td><?= $nama_lengkap ?></td>
                            </tr>
                            <tr class="text-white">
                                <th scope="col">Posisi</th>
                                <td>:</td>
                                <td><?= $gaji['jabatan'] ?> <?= $departemen ?> ( <?= $gaji['status'] ?> )</td>
                            </tr>
                            <tr>
                                <th colspan="3"><center><h5>============================== Pendapatan Kotor ==============================</h5></center></th>
                            </tr>
                            <tr class="text-white">
                                <th scope="col">Gaji Pokok</th>
                                <td>:</td>
                                <td>Rp. <?= number_format($gaji['gaji_pokok'], 0, ',', '.') ?></td>
                            </tr>
                            <tr class="text-white">
                                <th scope="col">Tunjangan Transportasi</th>
                                <td>:</td>
                                <td>Rp. <?= number_format($gaji['tunjangan_transportasi'], 0, ',', '.') ?></td>
                            </tr>
                            <tr class="text-white">
                                <th scope="col">Tunjangan Makan</th>
                                <td>:</td>
                                <td>Rp. <?= number_format($gaji['tunjangan_makan'], 0, ',', '.') ?></td>
                            </tr>
                            <tr class="text-white">
                                <th scope="col">Bonus</th>
                                <td>:</td>
                                <td>Rp. <?= number_format($gaji['bonus'], 0, ',', '.') ?></td>
                            </tr>
                            <tr class="text-white">
                                <th scope="col">Overtime</th>
                                <td>:</td>
                                <td>Rp. <?= number_format($gaji['jumlah_lembur'] * 80000, 0, ',', '.') ?></td>
                            </tr>
                            <tr class="text-white">
                                <th scope="col">Total Pendapatan Kotor</th>
                                <td>:</td>
                                <td>Rp. <?= number_format($gaji['total_kotor'], 0, ',', '.') ?></td>
                            </tr>
                            <tr>
                                <th colspan="3"><center><h5>================================= Potongan =================================</h5></center></th>
                            </tr>
                            <tr class="text-white">
                                <th scope="col">Pajak Penghasilan</th>
                                <td>:</td>
                                <td>Rp. <?= number_format($gaji['pajak_penghasilan'], 0, ',', '.') ?></td>
                            </tr>
                            <tr class="text-white">
                                <th scope="col">Potongan BPJS</th>
                                <td>:</td>
                                <td>Rp. <?= number_format($gaji['potongan_bpjs'], 0, ',', '.') ?></td>
                            </tr>
                            <tr class="text-white">
                                <th scope="col">Potongan Kehadiran</th>
                                <td>:</td>
                                <td>Rp. <?= number_format(($gaji['jumlah_izin'] * 20000) + ($gaji['jumlah_alpa'] * 50000), 0, ',', '.') ?></td>
                            </tr>
                            <tr class="text-white">
                                <th scope="col">Total Potongan</th>
                                <td>:</td>
                                <td>Rp. <?= number_format($gaji['total_potongan'], 0, ',', '.') ?></td>
                            </tr>
                        </table>
                        <h4 class="card-title text-end">Gaji Bersih : Rp. <?= number_format($gaji['gaji_bersih'], 0, ',', '.') ?></h4>
                        <a href="<?=base_url() ?>karyawan">Kembali ke Biodata >></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?= $this->endSection() ?>
