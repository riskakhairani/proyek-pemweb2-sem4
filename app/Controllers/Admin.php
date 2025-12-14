<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\DepartemenModel;
use App\Models\BiodataModel;
use App\Models\GajiModel;

class Admin extends BaseController
{
    public function admin()
{
    $session = session();
    if ($session->get('id') != '' && $session->get('login') == true) {
        $UserModel = new UserModel();
        $DepartemenModel = new DepartemenModel();
        $GajiModel = new GajiModel();

        $id = $session->get('id');
        $user = $UserModel->find($id);

        $total_admin = $UserModel->where('level_id', 1)->countAllResults();
        $total_karyawan = $UserModel->where('level_id', 2)->countAllResults();
        $total_departemen = $DepartemenModel->countAllResults();

        $gaji_data = $GajiModel->findAll();
        $total_dana_gaji = 0;
        foreach ($gaji_data as $g) {
            $total_dana_gaji += (int)$g['gaji_bersih'];
        }

        $data = [
            'posisi' => 'Admin',
            'nama' => $user['nama'],
            'total_admin' => $total_admin,
            'total_karyawan' => $total_karyawan,
            'total_departemen' => $total_departemen,
            'total_dana_gaji' => $total_dana_gaji
        ];

        return view('admin/dashboard', $data);
    } else {
        return redirect()->to(base_url());
    }
}

    public function userinfo()
    {
        $session = session();
        if ($session->get('id') !='' && $session->get('login') == true) {
            $UserModel = new UserModel();

            $id = $session->get('id');
            $user = $UserModel->find($id);

            $data = [
                'posisi' => 'Admin',
                'nama' => $user['nama'],
                'pengguna' => $UserModel->findAll()
            ];
            return view('admin/userinfo', $data);
        }else{
            return redirect()->to(base_url());
        }
    }

    public function userinput()
    {
        $session = session();
        if ($session->get('id') !='' && $session->get('login') == true) {
            $UserModel = new UserModel();

            $id = $session->get('id');
            $user = $UserModel->find($id);

            $data = [
                'posisi' => 'Admin',
                'nama' => $user['nama']
            ];
            return view('admin/userinput', $data);
        }else{
            return redirect()->to(base_url());
        }
    }

    public function usersimpan()
    {
        $session = session();
        if ($session->get('id') !='' && $session->get('login') == true) {
        $UserModel = new UserModel();

        $insert =[
            'id' => $this->request->getVar('id'),
            'nama' => $this->request->getVar('nama'),
            'password' => md5($this->request->getVar('password')),
            'level_id' => $this->request->getVar('level_id'),
        ];
        $UserModel->insert($insert);
        session()->setFlashdata('pesan', 'Data berhasil di simpan!');
        return redirect()->to(base_url() . 'admin/userinfo');
        }else{
            return redirect()->to(base_url());
        }
    }

    public function useredit($id = '')
    {
        $session = session();
        
        if ($session->get('id') != '' && $session->get('login') == true) {
            $UserModel = new UserModel();

            $loginUser = $UserModel->find($session->get('id'));

            $userYangDiedit = $UserModel->find($id);

            if (!$userYangDiedit) {
                return redirect()->to(base_url('admin/user'));
            }

            $data = [
                'posisi'   => 'Admin',
                'nama'     => $loginUser['nama'],
                'pengguna' => $userYangDiedit
            ];

            return view('admin/useredit', $data);
        } else {
            return redirect()->to(base_url());
        }
    }

    public function userupdate()
    {
        $session = session();
        if ($session->get('id') !='' && $session->get('login') == true) {
            $UserModel = new UserModel();
            $update =[
                'nama' => $this->request->getVar('nama'),
                'password' => md5($this->request->getVar('password')),
                'level_id' => $this->request->getVar('level_id'),
            ];
            $where = [
                'id' => $this->request->getVar('id')
            ];
            $UserModel->update($where, $update);

            session()->setFlashdata('pesan', 'Data berhasil di update!');
            return redirect()->to(base_url() . 'admin/userinfo');
        }else{
            return redirect()->to(base_url());
        }
    }

    public function userhapus($id='')
    {
        $session = session();
        if ($session->get('id') !='' && $session->get('login') == true) {
            $UserModel = new UserModel();
            $where = [
                'id' => $this->request->getVar('id')
            ];
            $UserModel->where('id', $id)->delete();

            session()->setFlashdata('pesan', 'Data berhasil di hapus!');
            return redirect()->to(base_url() . 'admin/userinfo');
        }else{
            return redirect()->to(base_url());
        }
    }

    public function departemeninfo()
    {
        $session = session();
        if ($session->get('id') !='' && $session->get('login') == true) {
            $UserModel = new UserModel();
            $DepartemenModel = new DepartemenModel();

            $id = $session->get('id');
            $user = $UserModel->find($id);

            $data = [
                'posisi' => 'Admin',
                'nama' => $user['nama'],
                'departemen' => $DepartemenModel->findAll()
            ];
            return view('admin/departemeninfo', $data);
        }else{
            return redirect()->to(base_url());
        }
    }

    public function departemeninput()
    {
        $session = session();
        if ($session->get('id') !='' && $session->get('login') == true) {
            $UserModel = new UserModel();

            $id = $session->get('id');
            $user = $UserModel->find($id);

            $data = [
                'posisi' => 'Admin',
                'nama' => $user['nama']
            ];
            return view('admin/departemeninput', $data);
        }else{
            return redirect()->to(base_url());
        }
    }

    public function departemensimpan()
    {
        $session = session();
        if ($session->get('id') !='' && $session->get('login') == true) {
        $DepartemenModel = new DepartemenModel();

        $insert =[
            'id_departemen' => $this->request->getVar('id_departemen'),
            'departemen' => $this->request->getVar('departemen'),
        ];
        $DepartemenModel->insert($insert);
        session()->setFlashdata('pesan', 'Data berhasil di simpan!');
        return redirect()->to(base_url() . 'admin/departemeninfo');
        }else{
            return redirect()->to(base_url());
        }
    }

    public function departemenedit($id_departemen = '')
    {
        $session = session();
        if ($session->get('id') != '' && $session->get('login') == true) {
            $UserModel = new UserModel();
            $DepartemenModel = new DepartemenModel();

            $loginUser = $UserModel->find($session->get('id'));
            $departemen = $DepartemenModel->find($id_departemen);

            $data = [
                'posisi' => 'Admin',
                'nama' => $loginUser['nama'],
                'departemen' => $departemen
            ];
            return view('admin/departemenedit', $data);
        } else {
            return redirect()->to(base_url());
        }
    }


    public function departemenupdate()
    {
        $session = session();
        if ($session->get('id') != '' && $session->get('login') == true) {
            $DepartemenModel = new DepartemenModel();

            $id_departemen = $this->request->getVar('id_departemen');
            $departemen = $this->request->getVar('departemen');

            $updateData = [
                'departemen' => $departemen
            ];

            $DepartemenModel->update($id_departemen, $updateData);

            session()->setFlashdata('pesan', 'Data berhasil diupdate!');
            return redirect()->to(base_url('admin/departemeninfo'));
        } else {
            return redirect()->to(base_url());
        }
    }

    public function departemenhapus($id_departemen='')
    {
        $session = session();
        if ($session->get('id') !='' && $session->get('login') == true) {
            $DepartemenModel = new DepartemenModel();
            $where = [
                'id_departemen' => $this->request->getVar('id_departemen')
            ];
            $DepartemenModel->where('id_departemen', $id_departemen)->delete();

            session()->setFlashdata('pesan', 'Data berhasil di hapus!');
            return redirect()->to(base_url() . 'admin/departemeninfo');
        }else{
            return redirect()->to(base_url());
        }
    }

    public function biodatainfo()
    {
        $session = session();
        if ($session->get('id') != '' && $session->get('login') == true) {
            $UserModel = new UserModel();
            $BiodataModel = new BiodataModel();

            $id = $session->get('id');
            $user = $UserModel->find($id);

            $biodata = $BiodataModel
                ->select('tbl_biodata.*, tbl_user.nama, tbl_departemen.departemen')
                ->join('tbl_user', 'tbl_user.id = tbl_biodata.id')
                ->join('tbl_departemen', 'tbl_departemen.id_departemen = tbl_biodata.id_departemen')
                ->findAll();

            $data = [
                'posisi' => 'Admin',
                'nama' => $user['nama'],
                'biodata' => $biodata
            ];

            return view('admin/biodatainfo', $data);
        } else {
            return redirect()->to(base_url());
        }
    }

    public function biodataedit($id = '')
    {
        $session = session();
        if ($session->get('id') != '' && $session->get('login') == true) {
            $UserModel = new UserModel();
            $BiodataModel = new BiodataModel();
            $DepartemenModel = new DepartemenModel();

            $loginUser = $UserModel->find($session->get('id'));

            $biodata = $BiodataModel
                ->select('tbl_biodata.*, tbl_user.nama')
                ->join('tbl_user', 'tbl_user.id = tbl_biodata.id')
                ->where('tbl_biodata.id', $id)
                ->first();

            if (!$biodata) {
                return redirect()->to(base_url('admin/biodatainfo'));
            }

            $departemen = $DepartemenModel->findAll();

            $data = [
                'posisi' => 'Admin',
                'nama' => $loginUser['nama'],
                'biodata' => $biodata,
                'departemen' => $departemen
            ];

            return view('admin/biodataedit', $data);
        } else {
            return redirect()->to(base_url());
        }
    }

    public function biodataupdate()
    {
        $session = session();
        if ($session->get('id') != '' && $session->get('login') == true) {
            $UserModel = new UserModel();
            $BiodataModel = new BiodataModel();

            $id = $this->request->getVar('id');

            $UserModel->update($id, [
                'nama' => $this->request->getVar('nama'),
            ]);

            $BiodataModel->update($id, [
                'tanggal_lahir'   => $this->request->getVar('tanggal_lahir'),
                'jenis_kelamin'   => $this->request->getVar('jenis_kelamin'),
                'no_telp'         => $this->request->getVar('no_telp'),
                'status'          => $this->request->getVar('status'),
                'jabatan'         => $this->request->getVar('jabatan'),
                'id_departemen'   => $this->request->getVar('id_departemen'),
            ]);

            session()->setFlashdata('pesan', 'Data berhasil di update!');
            return redirect()->to(base_url('admin/biodatainfo'));
        } else {
            return redirect()->to(base_url());
        }
    }

    public function biodatahapus($id='')
    {
        $session = session();
        if ($session->get('id') !='' && $session->get('login') == true) {
            $BiodataModel = new BiodataModel();
            $where = [
                'id' => $this->request->getVar('id')
            ];
            $BiodataModel->where('id', $id)->delete();

            session()->setFlashdata('pesan', 'Data berhasil di hapus!');
            return redirect()->to(base_url() . 'admin/biodatainfo');
        }else{
            return redirect()->to(base_url());
        }
    }

    public function gajiinfo()
    {
        $session = session();
        if ($session->get('login') == true) {
            $GajiModel = new GajiModel();
            $UserModel = new UserModel();
            $BiodataModel = new BiodataModel();
            $DepartemenModel = new DepartemenModel();

            $filter_periode = $this->request->getGet('periode');

            if ($filter_periode) {
                $data_gaji = $GajiModel->where('periode', $filter_periode)->findAll();
            } else {
                $data_gaji = $GajiModel->findAll();
            }

            $gaji = [];
            foreach ($data_gaji as $row) {
                $id = $row['id'];
                $user_karyawan = $UserModel->find($id);
                $biodata = $BiodataModel->find($id);
                $departemen = $DepartemenModel->find($row['id_departemen']);

                $row['nama'] = $user_karyawan ? $user_karyawan['nama'] : 'Tidak Diketahui';
                $row['jabatan'] = $biodata ? $biodata['jabatan'] : 'Tidak Diketahui';
                $row['status'] = $biodata ? $biodata['status'] : 'Tidak Diketahui';
                $row['departemen'] = $departemen ? $departemen['departemen'] : 'Tidak Diketahui';

                $gaji[] = $row;
            }

            $periode_gaji = $GajiModel->select('periode')->groupBy('periode')->findAll();

            $id_admin = $session->get('id');
            $user_admin = $UserModel->find($id_admin);

            $data = [
                'posisi' => 'Admin',
                'nama' => $user_admin['nama'],
                'gaji' => $gaji,
                'periode_gaji' => $periode_gaji,
            ];

            return view('admin/gajiinfo', $data);
        } else {
            return redirect()->to(base_url());
        }
    }

    public function gajiinput()
    {
        $session = session();
        if ($session->get('id') != '' && $session->get('login') == true) {
            $UserModel = new UserModel();
            $BiodataModel = new BiodataModel();

            $user = $UserModel->find($session->get('id'));

            $idbio = $BiodataModel
                ->select('tbl_user.id, tbl_user.nama')
                ->join('tbl_user', 'tbl_user.id = tbl_biodata.id')
                ->findAll();

            $data = [
                'posisi' => 'Admin',
                'nama' => $user['nama'],
                'idbio' => $idbio
            ];

            return view('admin/gajiinput', $data);
        } else {
            return redirect()->to(base_url());
        }
    }

    public function gajisimpan()
    {
        $session = session();
        if ($session->get('id') != '' && $session->get('login') == true) {
            $GajiModel = new GajiModel();
            $BiodataModel = new BiodataModel();

            $id = $this->request->getPost('id');
            $biodata = $BiodataModel->find($id);

            $gaji_pokok = floatval($this->request->getPost('gaji_pokok'));
            $tunjangan_transportasi = floatval($this->request->getPost('tunjangan_transportasi'));
            $tunjangan_makan = floatval($this->request->getPost('tunjangan_makanan'));
            $bonus = floatval($this->request->getPost('bonus'));
            $jumlah_lembur = intval($this->request->getPost('jumlah_lembur'));
            $jumlah_izin = intval($this->request->getPost('jumlah_izin'));
            $jumlah_alpa = intval($this->request->getPost('jumlah_alpa'));

            $pajak_penghasilan = $gaji_pokok * 0.11;
            $potongan_bpjs = $gaji_pokok * 0.01;
            $total_kotor = $gaji_pokok + $tunjangan_transportasi + $tunjangan_makan + $bonus + ($jumlah_lembur * 50000); // Misalnya 50k per lembur
            $total_potongan = $pajak_penghasilan + $potongan_bpjs + ($jumlah_izin * 25000) + ($jumlah_alpa * 50000);
            $gaji_bersih = $total_kotor - $total_potongan;

            $GajiModel->insert([
                'id' => $id,
                'status' => $biodata['status'],
                'jabatan' => $biodata['jabatan'],
                'id_departemen' => $biodata['id_departemen'],
                'periode' => $this->request->getPost('periode'),
                'gaji_pokok' => $gaji_pokok,
                'tunjangan_transportasi' => $tunjangan_transportasi,
                'tunjangan_makan' => $tunjangan_makan,
                'bonus' => $bonus,
                'jumlah_lembur' => $jumlah_lembur,
                'pajak_penghasilan' => $pajak_penghasilan,
                'potongan_bpjs' => $potongan_bpjs,
                'jumlah_izin' => $jumlah_izin,
                'jumlah_alpa' => $jumlah_alpa,
                'total_kotor' => $total_kotor,
                'total_potongan' => $total_potongan,
                'gaji_bersih' => $gaji_bersih,
            ]);

            session()->setFlashdata('pesan', 'Data penggajian berhasil disimpan!');
            return redirect()->to(base_url('admin/gajiinfo'));
        } else {
            return redirect()->to(base_url());
        }
    }

    public function gajiedit($id_gaji = '')
    {
        $session = session();
        if ($session->get('login') == true) {
            $GajiModel = new GajiModel();
            $UserModel = new UserModel();

            $gaji = $GajiModel->find($id_gaji);
            if (!$gaji) {
                return redirect()->back()->with('pesan', 'Data gaji tidak ditemukan.');
            }

            $id_admin = $session->get('id');
            $admin = $UserModel->find($id_admin);

            $data = [
                'posisi' => 'Admin',
                'nama' => $admin['nama'],
                'gaji' => $gaji
            ];

            return view('admin/gajiedit', $data);
        } else {
            return redirect()->to(base_url());
        }
    }


    public function gajiupdate()
    {
        $session = session();
        if ($session->get('login') == true) {
            $GajiModel = new GajiModel();
            $BiodataModel = new BiodataModel();

            $id_gaji = $this->request->getVar('id_gaji');
            $id_karyawan = $this->request->getVar('id');

            $biodata = $BiodataModel->find($id_karyawan);
            if (!$biodata) {
                return redirect()->back()->with('pesan', 'ID karyawan tidak ditemukan.');
            }

            $gaji_pokok = floatval($this->request->getVar('gaji_pokok'));
            $periode = $this->request->getVar('periode');
            $tunjangan_transportasi = floatval($this->request->getVar('tunjangan_transportasi'));
            $tunjangan_makan = floatval($this->request->getVar('tunjangan_makan'));
            $bonus = floatval($this->request->getVar('bonus'));
            $jumlah_lembur = intval($this->request->getVar('jumlah_lembur'));
            $jumlah_izin = intval($this->request->getVar('jumlah_izin'));
            $jumlah_alpa = intval($this->request->getVar('jumlah_alpa'));

            $pajak_penghasilan = $gaji_pokok * 0.11;
            $potongan_bpjs = $gaji_pokok * 0.01;
            $total_kotor = $gaji_pokok + $tunjangan_transportasi + $tunjangan_makan + $bonus + ($jumlah_lembur * 50000);
            $total_potongan = $pajak_penghasilan + $potongan_bpjs + ($jumlah_izin * 25000) + ($jumlah_alpa * 50000);
            $gaji_bersih = $total_kotor - $total_potongan;

            $update = [
                'id' => $id_karyawan,
                'status' => $biodata['status'],
                'jabatan' => $biodata['jabatan'],
                'id_departemen' => $biodata['id_departemen'],
                'periode' => $periode,
                'gaji_pokok' => $gaji_pokok,
                'tunjangan_transportasi' => $tunjangan_transportasi,
                'tunjangan_makan' => $tunjangan_makan,
                'bonus' => $bonus,
                'jumlah_lembur' => $jumlah_lembur,
                'pajak_penghasilan' => $pajak_penghasilan,
                'potongan_bpjs' => $potongan_bpjs,
                'jumlah_izin' => $jumlah_izin,
                'jumlah_alpa' => $jumlah_alpa,
                'total_kotor' => $total_kotor,
                'total_potongan' => $total_potongan,
                'gaji_bersih' => $gaji_bersih
            ];

            $GajiModel->update($id_gaji, $update);

            session()->setFlashdata('pesan', 'Data penggajian berhasil diupdate!');
            return redirect()->to(base_url('admin/gajiinfo'));
        } else {
            return redirect()->to(base_url());
        }
    }

    public function gajihapus($id_gaji = '')
    {
        $session = session();
        if ($session->get('id') != '' && $session->get('login') == true) {
            $GajiModel = new GajiModel();
            $GajiModel->delete($id_gaji);

            session()->setFlashdata('pesan', 'Data berhasil di hapus!');
            return redirect()->to(base_url() . 'admin/gajiinfo');
        } else {
            return redirect()->to(base_url());
        }
        
    }
}
