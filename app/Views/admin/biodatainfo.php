<?= $this->extend('Admin/template') ?>

<?= $this->section('biodatainfo') ?>
            <div class="container-fluid pt-4 px-4">
                <div class="bg-secondary text-center rounded p-4">

                <?php if (session()->getFlashdata('pesan')): ?>
                    <script>
                        alert("<?= session()->getFlashdata('pesan') ?>");
                    </script>
                <?php endif; ?>

                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h4 class="mb-0">Informasi Biodata Karyawan</h4>
                    </div>
                    <div class="table-responsive">
                        <table class="table text-start align-middle table-bordered table-hover mb-0">
                            <thead>
                                <tr class="text-white">
                                    <th scope="col">No</th>
                                    <th scope="col">ID</th>
                                    <th scope="col">Nama</th>
                                    <th scope="col">Tanggal Lahir</th>
                                    <th scope="col">Jenis Kelamin</th>
                                    <th scope="col">Nomor Telepon</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Jabatan</th>
                                    <th scope="col">Departemen</th>
                                    <th scope="col">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                <?php
                                    $nom = 1;
                                    foreach($biodata as $bio){
                                    ?>
                                    <td><?= $nom++ ?></td>
                                    <td><?= $bio['id'] ?></td>
                                    <td><?= $bio['nama'] ?></td>
                                    <td><?= $bio['tanggal_lahir'] ?></td>
                                    <td><?= $bio['jenis_kelamin'] ?></td>
                                    <td><?= $bio['no_telp'] ?></td>
                                    <td><?= $bio['status'] ?></td>
                                    <td><?= $bio['jabatan'] ?></td>
                                    <td><?= $bio['departemen'] ?></td>
                                    <td>
                                        <a href="<?= base_url()?>admin/biodataedit/<?= $bio['id'] ?>">
                                        <button class="btn btn-warning btn-sm"><i class="fa fa-edit"></i></button>
                                        </a>
                                        <a href="<?= base_url()?>admin/biodatahapus/<?= $bio['id'] ?>" onclick="return confirm('Yakin Hapus Data?')">
                                        <button class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></button>
                                        </a>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
<?= $this->endSection() ?>
