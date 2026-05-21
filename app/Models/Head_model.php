<?php

namespace App\Models;

use CodeIgniter\Model;

class Head_model extends Model
{
    protected $table = 'head_tag';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'id',
        'name',
        'slug',
        'meta_title',
        'meta_desc',
        'google_analytics',
        'fb_pixel',
        'additional_script',
        'created_at',
        'updated_at'
    ];

    /**
     * Retrieve all settings or a specific one by ID
     */
    public function selectdata($id = false)
    {
        if ($id === false) {
            return $this->findAll();
        }

        return $this->where(['id' => $id])->first();
    }

    public function updatedata($id, $data)
    {
        return $this->update($id, $data);
    }

    public function getMetaBySlug($slug)
    {
        return $this->where('slug', $slug)->first();
    }

}
