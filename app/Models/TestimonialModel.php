<?php
namespace App\Models;

use CodeIgniter\Model;

class TestimonialModel extends Model
{
    protected $table = 'tbl_testimonials';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'designation', 'message', 'image', 'status', 'order'];
    protected $useTimestamps = true;
    protected $createdField = 'date_added';
    protected $updatedField = 'date_edit';

    // Get active testimonials for frontend
    public function getActiveTestimonials($limit = null)
    {
        $builder = $this->where('status', 1)->orderBy('order', 'ASC');
        if ($limit) {
            $builder->limit($limit);
        }
        return $builder->findAll();
    }

    // Get random testimonials
    public function getRandomTestimonials($limit = 3)
    {
        return $this->where('status', 1)
            ->orderBy('RAND()')
            ->limit($limit)
            ->findAll();
    }

    // Get featured/testimonials with image
    public function getWithImages()
    {
        return $this->where('status', 1)
            ->where('image IS NOT NULL')
            ->where('image !=', '')
            ->orderBy('order', 'ASC')
            ->findAll();
    }
}