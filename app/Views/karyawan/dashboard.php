<?= $this->extend('Karyawan/template') ?>

<?= $this->section('dashboard') ?>
<div class="container-fluid pt-4 px-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="bg-secondary text-white rounded p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="mb-0">Biodata Karyawan</h3>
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
                </div>

                <div class="table-responsive">
                    <table class="table text-start align-middle table-hover mb-0 text-white">
                        <tr>
                            <th>ID</th>
                            <td>:</td>
                            <td><?= $biodata['id'] ?></td>
                            <td rowspan="8" style="vertical-align: top;">
                                <img src="<?= base_url('uploads/' . $biodata['foto']) ?>" alt="Foto" style="width: 180px; height: 240px; object-fit: cover; border-radius: 10px;">
                            </td>
                        </tr>
                        <tr>
                            <th>Nama</th>
                            <td>:</td>
                            <td><?= $nama_lengkap ?></td>
                        </tr>
                        <tr>
                            <th>Tanggal Lahir</th>
                            <td>:</td>
                            <td><?= $biodata['tanggal_lahir'] ?></td>
                        </tr>
                        <tr>
                            <th>Jenis Kelamin</th>
                            <td>:</td>
                            <td><?= $biodata['jenis_kelamin'] ?></td>
                        </tr>
                        <tr>
                            <th>Nomor Telepon</th>
                            <td>:</td>
                            <td><?= $biodata['no_telp'] ?></td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>:</td>
                            <td><?= $biodata['status'] ?></td>
                        </tr>
                        <tr>
                            <th>Jabatan</th>
                            <td>:</td>
                            <td><?= $biodata['jabatan'] ?></td>
                        </tr>
                        <tr>
                            <th>Departemen</th>
                            <td>:</td>
                            <td><?= $biodata['departemen'] ?></td>
                        </tr>
                    </table>

                    <div class="text-end mt-4">
                        <h6 class="card-title">Jika ada perubahan data, silahkan hubungi admin</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
