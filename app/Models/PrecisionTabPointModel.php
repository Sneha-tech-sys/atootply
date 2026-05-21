<?php

namespace App\Models;

use CodeIgniter\Model;

class PrecisionTabPointModel extends Model
{
    protected $table = 'tbl_precision_tab_points';
    protected $primaryKey = 'id';
    protected $allowedFields = ['tab_id', 'point_text', 'image', 'order'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = false;
}