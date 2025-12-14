<?= $this->extend('Admin/template') ?>

<?= $this->section('dashboard') ?>
<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-sm-6 col-xl-3">
            <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4">
                <i class="fa fa-user-tie fa-3x text-primary"></i>
                <div class="ms-3">
                    <p class="mb-2">Total Admin</p>
                    <h6 class="mb-0"><?= $total_admin ?></h6>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4">
                <i class="fa fa-users fa-3x text-success"></i>
                <div class="ms-3">
                    <p class="mb-2">Total Karyawan</p>
                    <h6 class="mb-0"><?= $total_karyawan ?></h6>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4">
                <i class="fa fa-building fa-3x text-warning"></i>
                <div class="ms-3">
                    <p class="mb-2">Total Departemen</p>
                    <h6 class="mb-0"><?= $total_departemen ?></h6>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4">
                <i class="fa fa-money-bill-wave fa-3x text-danger"></i>
                <div class="ms-3">
                    <p class="mb-2">Total Dana Penggajian</p>
                    <h6 class="mb-0">Rp. <?= number_format($total_dana_gaji, 0, ',', '.') ?></h6>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
