<?php
namespace App\Models;

use CodeIgniter\Model;

class CertificateModel extends Model
{
    protected $table = 'tbl_certificates';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'image', 'status', 'order'];
    protected $useTimestamps = true;
    protected $createdField = 'date_added';
    protected $updatedField = 'date_edit';
}