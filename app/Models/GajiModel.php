<?php

namespace App\Models;

use CodeIgniter\Model;

class GajiModel extends Model
{
    protected $DBGroup = 'default';
    protected $table = 'tbl_gaji';
    protected $primaryKey = 'id_gaji';
    protected $useAutoIncrement = true;
    protected $insertID = 0;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['id_gaji', 'id', 'status', 'jabatan', 'id_departemen', 'periode', 'gaji_pokok', 'tunjangan_transportasi', 'tunjangan_makan', 'bonus', 'jumlah_lembur', 'total_kotor', 'pajak_penghasilan', 'potongan_bpjs', 'jumlah_izin', 'jumlah_alpa', 'total_potongan', 'gaji_bersih'];
}
