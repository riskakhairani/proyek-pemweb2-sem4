<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Perusahaan X | Admin</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="<?=base_url() ?>assets/img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Roboto:wght@500;700&display=swap" rel="stylesheet"> 
    
    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="<?=base_url() ?>assets/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="<?=base_url() ?>assets/lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="<?=base_url() ?>assets/css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="<?=base_url() ?>assets/css/style.css" rel="stylesheet">
</head>

<body>
    <div class="container-fluid position-relative d-flex p-0">
        <!-- Spinner Start -->
        <div id="spinner" class="show bg-dark position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        <!-- Spinner End -->


        <!-- Sidebar Start -->
        <div class="sidebar pe-4 pb-3">
            <nav class="navbar bg-secondary navbar-dark">
                <a href="#" class="navbar-brand mx-4 mb-3">
                    <h3 class="text-primary"><i class="fa fa fa-industry me-2"></i>Perusahaan X</h3>
                </a>
                <div class="d-flex align-items-center ms-4 mb-4">
                    <div class="position-relative">
                        <i class="fas fa-user-circle rounded-circle me-lg-2" style="font-size: 40px;"></i>
                        <div class="bg-success rounded-circle border border-2 border-white position-absolute end-0 bottom-0 p-1"></div>
                    </div>
                    <div class="ms-3">
                        <h6 class="mb-0"><?= $nama ?></h6>
                        <span><?= $posisi ?></span>
                    </div>
                </div>
                <div class="navbar-nav w-100">
                    <a href="<?=base_url() ?>admin" class="nav-item nav-link"><i class="fa fa-tachometer-alt me-2"></i>Dashboard</a>
                    <a href="<?=base_url() ?>admin/userinfo" class="nav-item nav-link"><i class="fa fa-user-friends me-2"></i>User</a>
                    <a href="<?=base_url() ?>admin/departemeninfo" class="nav-item nav-link"><i class="fas fa-building"></i>Departemen</a>
                    <a href="<?=base_url() ?>admin/biodatainfo" class="nav-item nav-link"><i class="fa fa-id-card me-2"></i>Biodata Karyawan</a>
                    <a href="<?=base_url() ?>admin/gajiinfo" class="nav-item nav-link"><i class="fa fa-file-alt me-2"></i>Gaji Karyawan</a>
                </div>
            </nav>
        </div>
        <!-- Sidebar End -->

        <div class="content">
            <!-- Navbar Start -->
            <nav class="navbar navbar-expand bg-secondary navbar-dark sticky-top px-4 py-0">
                <a href="index.html" class="navbar-brand d-flex d-lg-none me-4">
                    <h2 class="text-primary mb-0"><i class="fa fa-user-edit"></i></h2>
                </a>
                <a href="#" class="sidebar-toggler flex-shrink-0">
                    <i class="fa fa-bars"></i>
                </a>
                <div class="navbar-nav align-items-center ms-auto">
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle d-flex align-items-center" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle rounded-circle me-lg-2" style="font-size: 40px;"></i>
                            <span class="d-none d-lg-inline-flex"><?= $nama ?></span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end bg-secondary border-0 rounded-0 rounded-bottom m-0">
                            <a href="<?=base_url() ?>logout" class="dropdown-item">Log Out</a>
                        </div>
                    </div>
                </div>
            </nav>
            <!-- Navbar End -->


        <!-- Content Start -->
        <?= $this->renderSection('dashboard') ?>

        <?= $this->renderSection('userinfo') ?>
        <?= $this->renderSection('userinput') ?>
        <?= $this->renderSection('useredit') ?>

        <?= $this->renderSection('departemeninfo') ?>
        <?= $this->renderSection('departemeninput') ?>
        <?= $this->renderSection('departemenedit') ?>

        <?= $this->renderSection('biodatainfo') ?>
        <?= $this->renderSection('biodataedit') ?>

        <?= $this->renderSection('gajiinfo') ?>
        <?= $this->renderSection('gajiinput') ?>
        <?= $this->renderSection('gajiedit') ?>
        

        <!-- Footer Start -->
            <div class="container-fluid pt-4 px-4">
                <div class="bg-secondary rounded-top p-4">
                    <div class="row">
                        <div class="col-12 col-sm-6 text-center text-sm-start">
                            &copy; <a href="#">Sistem Manajemen Data dan Penggajian Karyawan</a>, Pemrograman Web Lanjut 
                        </div>
                        <div class="col-12 col-sm-6 text-center text-sm-end">
                            <!--/*** This template is free as long as you keep the footer author’s credit link/attribution link/backlink. If you'd like to use the template without the footer author’s credit link/attribution link/backlink, you can purchase the Credit Removal License from "https://htmlcodex.com/credit-removal". Thank you for your support. ***/-->
                            Nama : <a href="#">Riska Khairani Nasution</a>
                            <br>NIM : <a href="#">2023xxxxxx</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Footer End -->
        </div>
        <!-- Content End -->

        <!-- Back to Top -->
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?=base_url() ?>assets/lib/chart/chart.min.js"></script>
    <script src="<?=base_url() ?>assets/lib/easing/easing.min.js"></script>
    <script src="<?=base_url() ?>assets/lib/waypoints/waypoints.min.js"></script>
    <script src="<?=base_url() ?>assets/lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="<?=base_url() ?>assets/lib/tempusdominus/js/moment.min.js"></script>
    <script src="<?=base_url() ?>assets/lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="<?=base_url() ?>assets/lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

    <!-- Template Javascript -->
    <script src="<?=base_url() ?>assets/js/main.js"></script>
</body>

</html>