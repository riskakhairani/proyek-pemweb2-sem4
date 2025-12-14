<?= $this->extend('Admin/template') ?>

<?= $this->section('gajiinfo') ?>
<div class="container-fluid pt-4 px-4">
    <div class="bg-secondary text-center rounded p-4">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h4 class="mb-0">Informasi Penggajian</h4>
        </div>

        <?php if (session()->getFlashdata('pesan')): ?>
                <script>
                    alert("<?= session()->getFlashdata('pesan') ?>");
                </script>
            <?php endif; ?>
            
        <div class="d-flex justify-content-between mb-4">
            <form method="get" action="<?= base_url('admin/gajiinfo') ?>" class="d-flex">
                <select name="periode" class="form-select bg-dark text-white border-0 me-2">
                    <option value="">Semua Periode</option>
                    <?php if (!empty($periode_gaji)): ?>
                        <?php foreach ($periode_gaji as $periode): ?>
                            <option value="<?= $periode['periode'] ?>" <?= (isset($_GET['periode']) && $_GET['periode'] == $periode['periode']) ? 'selected' : '' ?>>
                                <?= $periode['periode'] ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
                <button class="btn btn-danger" type="submit"><i class="fa fa-filter me-1"></i>Filter</button>
            </form>

            <a href="<?= base_url('admin/gajiinput') ?>">
                <button class="btn btn-danger"><i class="fa fa-plus"></i> Tambah</button>
            </a>
        </div>

        <div class="table-responsive">
            <table class="table text-start align-middle table-bordered table-hover mb-0">
                <thead>
                    <tr class="text-white">
                        <th scope="col">No</th>
                        <th scope="col">ID</th>
                        <th scope="col">Nama</th>
                        <th scope="col">Periode</th>
                        <th scope="col">Posisi</th>
                        <th scope="col">Gaji Pokok</th>
                        <th scope="col">Total Pendapatan Kotor</th>
                        <th scope="col">Total Potongan</th>
                        <th scope="col">Gaji Bersih</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($gaji)): ?>
                        <?php $nom = 1; foreach ($gaji as $gj): ?>
                            <tr>
                                <td><?= $nom++ ?></td>
                                <td><?= $gj['id'] ?></td>
                                <td><?= $gj['nama'] ?></td>
                                <td><?= $gj['periode'] ?></td>
                                <td><?= $gj['jabatan'] ?> <?= $gj['departemen'] ?> <?= $gj['status'] ?></td>
                                <td><?= number_format($gj['gaji_pokok'], 0, ',', '.') ?></td>
                                <td><?= number_format($gj['total_kotor'], 0, ',', '.') ?></td>
                                <td><?= number_format($gj['total_potongan'], 0, ',', '.') ?></td>
                                <td><?= number_format($gj['gaji_bersih'], 0, ',', '.') ?></td>
                                <td>
                                    <a href="<?= base_url('admin/gajiedit/' . $gj['id_gaji']) ?>">
                                        <button class="btn btn-warning btn-sm"><i class="fa fa-edit"></i></button>
                                    </a>
                                    <a href="<?= base_url('admin/gajihapus/' . $gj['id_gaji']) ?>" onclick="return confirm('Yakin Hapus Data?')">
                                        <button class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></button>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" class="text-center text-white">Tidak ada data gaji ditemukan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
