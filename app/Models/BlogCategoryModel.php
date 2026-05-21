<?php
namespace App\Models;

use CodeIgniter\Model;

class BlogCategoryModel extends Model
{
    protected $table = 'tbl_blogs_category';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'slug', 'status', 'order'];
    protected $useTimestamps = true;
    protected $createdField = 'date_added';
    protected $updatedField = 'date_edit';

    protected $beforeInsert = ['generateSlug'];
    protected $beforeUpdate = ['generateSlug'];

    protected function generateSlug(array $data)
    {
        if (isset($data['data']['name'])) {
            $slug = url_title($data['data']['name'], '-', true);
            $data['data']['slug'] = $this->makeSlugUnique($slug);
        }
        return $data;
    }

    private function makeSlugUnique($slug, $id = null)
    {
        $builder = $this->db->table($this->table);
        $builder->select('slug');
        $builder->where('slug', $slug);
        if ($id) {
            $builder->where('id !=', $id);
        }
        $query = $builder->get();

        if ($query->getNumRows() > 0) {
            $slug = $slug . '-' . ($query->getNumRows() + 1);
        }
        return $slug;
    }

    // Get active categories with blog count
    public function getActiveCategoriesWithCount()
    {
        $builder = $this->db->table('tbl_blogs_category c');
        $builder->select('c.*, COUNT(b.id) as blog_count');
        $builder->join('tbl_blogs b', 'b.cat_id = c.id', 'left');
        $builder->where('c.status', 1);
        $builder->groupBy('c.id');
        $builder->orderBy('c.order', 'ASC');
        return $builder->get()->getResultArray();
    }

    // Get all categories with blog count
    public function getAllCategoriesWithCount()
    {
        $builder = $this->db->table('tbl_blogs_category c');
        $builder->select('c.*, COUNT(b.id) as blog_count');
        $builder->join('tbl_blogs b', 'b.cat_id = c.id', 'left');
        $builder->groupBy('c.id');
        $builder->orderBy('c.order', 'ASC');
        return $builder->get()->getResultArray();
    }
}