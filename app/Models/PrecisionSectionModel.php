<?php

namespace App\Models;

use CodeIgniter\Model;

class PrecisionSectionModel extends Model
{
    protected $table = 'tbl_precision_section';
    protected $primaryKey = 'id';
    protected $allowedFields = ['heading', 'status'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getActiveSection()
    {
        return $this->where('status', 1)->first();
    }
}