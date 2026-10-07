<?php
namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table = 'tbl_products';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'cat_id',
        'tags',
        'name',
        'brief',
        'points',
        'wood_img',
        'images',
        'descriptions',
        'specifications',
        'faqs_title',
        'faqs_brief',
        'slug',
        'meta_title',
        'meta_desc',
        'status',
        'order',
        'hero_icons',
        'available_in',
        'specifications_data',
        'usp_features',
        'applications',
        'comparison_data'
    ];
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
        $db = \Config\Database::connect();
        $builder = $db->table($this->table);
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

    // Get products by category
    public function getProductsByCategory($cat_id, $limit = null)
    {
        $builder = $this->where('cat_id', $cat_id)->where('status', 1)->orderBy('order', 'ASC');
        if ($limit) {
            $builder->limit($limit);
        }
        return $builder->findAll();
    }

    // Get related products
    public function getRelatedProducts($cat_id, $product_id, $limit = 4)
    {
        return $this->where('cat_id', $cat_id)
            ->where('id !=', $product_id)
            ->where('status', 1)
            ->orderBy('order', 'ASC')
            ->limit($limit)
            ->findAll();
    }

    // Get featured products
    public function getFeaturedProducts($limit = 8)
    {
        return $this->where('status', 1)
            ->orderBy('order', 'ASC')
            ->limit($limit)
            ->findAll();
    }
}