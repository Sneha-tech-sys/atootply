<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductEnquiryModel extends Model
{
    protected $table = 'tbl_product_enquiries';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'product_id',
        'product_name',
        'product_slug',
        'full_name',
        'email',
        'phone',
        'message',
        'status',
        'ip_address'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Get enquiries by product
    public function getByProduct($product_id)
    {
        return $this->where('product_id', $product_id)
            ->orderBy('created_at', 'DESC')
            ->findAll();
    }

    // Get unread count
    public function getUnreadCount()
    {
        return $this->where('status', 0)->countAllResults();
    }

    // Mark as read
    public function markAsRead($id)
    {
        return $this->update($id, ['status' => 1]);
    }
}