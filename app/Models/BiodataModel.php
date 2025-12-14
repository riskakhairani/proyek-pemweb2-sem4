<?php

namespace App\Models;

use CodeIgniter\Model;

class BiodataModel extends Model
{
    protected $DBGroup = 'default';
    protected $table = 'tbl_biodata';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = false;
    protected $insertID = 0;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['id', 'tanggal_lahir', 'jenis_kelamin', 'no_telp', 'status', 'jabatan', 'id_departemen', 'foto'];  
}
