<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\DepartemenModel;
use App\Models\BiodataModel;
use App\Models\GajiModel;

class Karyawan extends BaseController
{
    public function karyawan()
    {
        $session = session();
        if ($session->get('id') != '' && $session->get('login') == true) {
            $UserModel = new UserModel();
            $BiodataModel = new BiodataModel();
            $GajiModel = new GajiModel();

            $id = $session->get('id');

            $user = $UserModel->find($id);
            $nama_lengkap = $user['nama'];
            $nama_depan = explode(' ', trim($nama_lengkap))[0];

            $biodata = $BiodataModel
                ->select('tbl_biodata.*, tbl_departemen.departemen as departemen')
                ->join('tbl_departemen', 'tbl_departemen.id_departemen = tbl_biodata.id_departemen', 'left')
                ->where('tbl_biodata.id', $id)
                ->first();

            $periodeGaji = $GajiModel
                ->select('periode')
                ->where('id', $id)
                ->orderBy('periode', 'DESC')
                ->findAll();

            $data = [
                'nama' => $nama_depan,
                'nama_lengkap' => $nama_lengkap,
                'biodata' => $biodata,
                'periode_gaji' => $periodeGaji
            ];

            return view('karyawan/dashboard', $data);
        } else {
            return redirect()->to(base_url());
        }
    }

    public function biodatainput()
    {
        $session = session();
        if ($session->get('id') !='' && $session->get('login') == true) {
            $UserModel = new UserModel();
            $DepartemenModel = new DepartemenModel();
            $BiodataModel = new BiodataModel();

            $id = $session->get('id');
            $user = $UserModel->find($id);

            $biodata = $BiodataModel->where('id', $id)->first();
            $departemen = $DepartemenModel->findAll();

            $nama_lengkap = $user['nama'];
            $nama_depan = explode(' ', trim($nama_lengkap))[0];

            $data = [
                'posisi' => 'Karyawan',
                'nama' => $nama_depan,
                'id' => $user['id'],
                'biodata' => $biodata,
                'departemen' => $departemen
            ];
            return view('karyawan/biodatainput', $data);
        }else{
            return redirect()->to(base_url());
        }
    }

    public function biodatasimpan()
    {
        $session = session();
        if ($session->get('id') != '' && $session->get('login') == true) {
            $BiodataModel = new BiodataModel();

            $id = $this->request->getVar('id');
            $tanggal_lahir = $this->request->getVar('tanggal_lahir');
            $jenis_kelamin = $this->request->getVar('jenis_kelamin');
            $no_telp = $this->request->getVar('no_telp');
            $status = $this->request->getVar('status');
            $jabatan = $this->request->getVar('jabatan');
            $id_departemen = $this->request->getVar('id_departemen');

            $file = $this->request->getFile('foto');
            if (!$file->isValid()) {
                session()->setFlashdata('pesan', 'Upload foto gagal!');
                return redirect()->back();
            }

            $allowedExtensions = ['jpg', 'jpeg', 'png'];
            $extension = $file->getClientExtension();
            if (!in_array(strtolower($extension), $allowedExtensions)) {
                session()->setFlashdata('pesan', 'Format foto tidak valid! Hanya JPG, JPEG, PNG.');
                return redirect()->back();
            }

            $namaFile = $file->getRandomName();
            $file->move('uploads/', $namaFile);

            $insert = [
                'id' => $id,
                'tanggal_lahir' => $tanggal_lahir,
                'jenis_kelamin' => $jenis_kelamin,
                'no_telp' => $no_telp,
                'status' => $status,
                'jabatan' => $jabatan,
                'id_departemen' => $id_departemen,
                'foto' => $namaFile
            ];

            $BiodataModel->insert($insert);

            session()->setFlashdata('pesan', 'Data berhasil disimpan!');
            return redirect()->to(base_url() . 'karyawan');
        } else {
            return redirect()->to(base_url());
        }
    }

    public function slipgaji($periode)
    {
        $session = session();

        if ($session->get('login') === true) {
            $id = $session->get('id');

            $UserModel = new UserModel();
            $GajiModel = new GajiModel();
            $DepartemenModel = new DepartemenModel();
            $BiodataModel = new BiodataModel();

            $user = $UserModel->find($id);
            $nama_lengkap = $user['nama'];
            $nama_depan = explode(' ', trim($nama_lengkap))[0];

            $gaji = $GajiModel
                ->where('id', $id)
                ->where('periode', urldecode($periode))
                ->first();

            if (!$gaji) {
                return redirect()->back();
            }

            $departemen = $DepartemenModel->find($gaji['id_departemen']);
            $nama_departemen = $departemen ? $departemen['departemen'] : '-';

            $biodata = $BiodataModel->where('id', $id)->first();

            $periode_gaji = $GajiModel
                ->select('periode')
                ->where('id', $id)
                ->orderBy('periode', 'DESC')
                ->findAll();

            return view('karyawan/slipgaji', [
                'nama' => $nama_depan,
                'nama_lengkap' => $nama_lengkap,
                'gaji' => $gaji,
                'periode_gaji' => $periode_gaji,
                'departemen' => $nama_departemen,
                'biodata' => $biodata
            ]);
        } else {
            return redirect()->to(base_url());
        }
    }
}
