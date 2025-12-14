<?= $this->extend('Admin/template') ?>

<?= $this->section('departemeninput') ?>
<!-- Form Start -->
<div class="container-fluid pt-4 px-4">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <form class="form-horizontal" action="<?= base_url()?>admin/departemensimpan" method="POST">
                <div class="bg-secondary rounded h-100 p-4">
                    <h4 class="mb-4">Tambah Departemen</h4>

                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="floatingInput" name="id_departemen" placeholder="Masukkan ID Departemen" required>
                        <label for="floatingInput">ID Departemen</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="floatingInput" name="departemen" placeholder="Masukkan Nama Departemen" required>
                        <label for="floatingInput">Departemen</label>
                    </div>

                    <button type="submit" class="btn btn-danger">Simpan</button>
                </div>
            </form>

        </div>
    </div>
</div>
<!-- Form End -->
<?= $this->endSection() ?>
