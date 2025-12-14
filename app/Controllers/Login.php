<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\BiodataModel;

class Login extends BaseController
{
    public function index(): string
    {
        return view('login');
    }

    public function ceklogin()
    {
        $session = session();

        $id = $this->request->getVar('id');
        $password = md5($this->request->getVar('password'));

        $UserModel = new UserModel();
        $user = $UserModel->where("id = '$id' AND password ='$password'")->first();

        if ($user) {
            $session->set('id', $user['id']);
            $session->set('nama', $user['nama']);
            $session->set('level_id', $user['level_id']);
            $session->set('login', true);

            if ($user['level_id'] == 1) {
                return redirect()->to(base_url('admin'));
            } else if ($user['level_id'] == 2) {
                $BiodataModel = new BiodataModel();
                $cekBiodata = $BiodataModel->where('id', $user['id'])->first();

                if ($cekBiodata) {
                    return redirect()->to(base_url('karyawan'));
                } else {
                    return redirect()->to(base_url('biodatainput'));
                }
            } else {
                session()->setFlashdata('error', 'ID tidak terdaftar!');
                return redirect()->to(base_url());
            }
        } else {
            session()->setFlashdata('error', 'Username atau Password salah!');
            return redirect()->to(base_url());
        }
    }

    public function logout(){
        $session = session();
        $session->destroy();
        return redirect()->to(base_url());
    }
}
