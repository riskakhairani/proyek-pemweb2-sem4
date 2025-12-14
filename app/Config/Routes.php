<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// Route Login & Logout
$routes->get('/', 'Login::index');
$routes->post('ceklogin', 'Login::ceklogin');
$routes->get('logout', 'Login::logout');

$routes->get('admin', 'Admin::admin');
$routes->get('karyawan', 'Karyawan::karyawan');

// Route untuk User
$routes->get('admin/userinfo', 'Admin::userinfo');
$routes->get('admin/userinput', 'Admin::userinput');
$routes->post('admin/usersimpan', 'Admin::usersimpan');
$routes->get('admin/useredit/(:any)', 'Admin::useredit/$1');
$routes->post('admin/userupdate', 'Admin::userupdate');
$routes->get('admin/userhapus/(:any)', 'Admin::userhapus/$1');

// Route untuk Departemen
$routes->get('admin/departemeninfo', 'Admin::departemeninfo');
$routes->get('admin/departemeninput', 'Admin::departemeninput');
$routes->post('admin/departemensimpan', 'Admin::departemensimpan');
$routes->get('admin/departemenedit/(:any)', 'Admin::departemenedit/$1');
$routes->post('admin/departemenupdate', 'Admin::departemenupdate');
$routes->get('admin/departemenhapus/(:any)', 'Admin::departemenhapus/$1');

// Route untuk Biodata
$routes->get('biodatainput', 'Karyawan::biodatainput');
$routes->post('karyawan/biodatasimpan', 'Karyawan::biodatasimpan');

$routes->get('admin/biodatainfo', 'Admin::biodatainfo');
$routes->get('admin/biodataedit/(:any)', 'Admin::biodataedit/$1');
$routes->post('admin/biodataupdate', 'Admin::biodataupdate');
$routes->get('admin/biodatahapus/(:any)', 'Admin::biodatahapus/$1');

// Route untuk Gaji
$routes->get('admin/gajiinfo', 'Admin::gajiinfo');
$routes->get('admin/gajiinput', 'Admin::gajiinput');
$routes->post('admin/gajisimpan', 'Admin::gajisimpan');
$routes->get('admin/gajiedit/(:any)', 'Admin::gajiedit/$1');
$routes->post('admin/gajiupdate', 'Admin::gajiupdate');
$routes->get('admin/gajihapus/(:any)', 'Admin::gajihapus/$1');

$routes->get('karyawan/slipgaji/(:any)', 'Karyawan::slipgaji/$1');


