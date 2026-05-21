<?php

namespace App\Models;

use CodeIgniter\Model;

class ContactEnqModel extends Model
{
    protected $table = 'tbl_contact_enquiries';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'full_name',
        'email',
        'phone_code',
        'phone',
        'company',
        'message',
        'status',
        'ip_address',
        'source'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Get unread enquiries count
    public function getUnreadCount()
    {
        return $this->where('status', 0)->countAllResults();
    }

    // Mark as read
    public function markAsRead($id)
    {
        return $this->update($id, ['status' => 1]);
    }

    // Get enquiries with pagination
    public function getEnquiries($status = null, $limit = 10)
    {
        if ($status !== null) {
            $this->where('status', $status);
        }
        return $this->orderBy('created_at', 'DESC')->paginate($limit);
    }
    // Get enquiries by source
    public function getBySource($source, $limit = 10)
    {
        return $this->where('source', $source)
            ->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }
}