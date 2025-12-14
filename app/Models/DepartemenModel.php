<?php

namespace App\Models;

use CodeIgniter\Model;

class DepartemenModel extends Model
{
    protected $DBGroup = 'default';
    protected $table = 'tbl_departemen';
    protected $primaryKey = 'id_departemen';
    protected $useAutoIncrement = false;
    protected $insertID = 0;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['id_departemen', 'departemen'];
}
