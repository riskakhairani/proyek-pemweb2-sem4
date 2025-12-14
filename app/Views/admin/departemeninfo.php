<?= $this->extend('Admin/template') ?>

<?= $this->section('departemeninfo') ?>
            <div class="container-fluid pt-4 px-4">
                <div class="bg-secondary text-center rounded p-4">
                    
                    <?php if (session()->getFlashdata('pesan')): ?>
                        <script>
                            alert("<?= session()->getFlashdata('pesan') ?>");
                        </script>
                    <?php endif; ?>

                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h4 class="mb-0">Informasi Departemen</h4>
                        <h3 class="card-title">
                            <a href="<?= base_url()?>admin/departemeninput">
                            <button class="btn btn-danger"><i class="fa fa-plus"></i> Tambah</button>
                            </a>
                        </h3>
                    </div>
                    <div class="table-responsive">
                        <table class="table text-start align-middle table-bordered table-hover mb-0">
                            <thead>
                                <tr class="text-white">
                                    <th scope="col">No</th>
                                    <th scope="col">ID Departemen</th>
                                    <th scope="col">Departemen</th>
                                    <th scope="col">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                <?php
                                    $nom = 1;
                                    foreach($departemen as $dpt){
                                    ?>
                                    <td><?= $nom++ ?></td>
                                    <td><?= $dpt['id_departemen'] ?></td>
                                    <td><?= $dpt['departemen'] ?></td>
                                    <td>
                                        <a href="<?= base_url()?>admin/departemenedit/<?= $dpt['id_departemen'] ?>">
                                        <button class="btn btn-warning btn-sm"><i class="fa fa-edit"></i></button>
                                        </a>
                                        <a href="<?= base_url()?>admin/departemenhapus/<?= $dpt['id_departemen'] ?>" onclick="return confirm('Yakin Hapus Data?')">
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
