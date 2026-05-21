<?php
namespace App\Models;

use CodeIgniter\Model;

class ProductCategoryModel extends Model
{
    protected $table = 'tbl_product_categories';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'slug', 'status', 'order'];
    protected $useTimestamps = true;
    protected $createdField = 'date_added';
    protected $updatedField = 'date_edit';

    // Auto-generate slug before insert/update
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

    // Make sure slug is unique
    private function makeSlugUnique($slug)
    {
        $count = $this->where('slug', $slug)->countAllResults();
        if ($count > 0) {
            $slug = $slug . '-' . ($count + 1);
        }
        return $slug;
    }

    // Get active categories for frontend
    public function getActiveCategories()
    {
        return $this->where('status', 1)->orderBy('order', 'ASC')->findAll();
    }

    // Get category with product count
    public function getCategoriesWithProductCount()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('tbl_product_categories c');
        $builder->select('c.*, COUNT(p.id) as product_count');
        $builder->join('tbl_products p', 'p.cat_id = c.id', 'left');
        $builder->where('c.status', 1);
        $builder->groupBy('c.id');
        $builder->orderBy('c.order', 'ASC');
        return $builder->get()->getResultArray();
    }
}