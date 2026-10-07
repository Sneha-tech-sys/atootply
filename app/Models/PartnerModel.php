<?php

namespace App\Models;

use CodeIgniter\Model;

class PartnerModel extends Model
{
    protected $table = 'tbl_partners';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'name',
        'image',
        'link',
        'order',
        'status'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'date_added';
    protected $updatedField = 'date_edit';

    /**
     * Get active partners ordered by display order
     */
    public function getActivePartners()
    {
        return $this->where('status', 1)
                    ->orderBy('order', 'ASC')
                    ->findAll();
    }
}
