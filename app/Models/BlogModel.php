<?php
namespace App\Models;

use CodeIgniter\Model;

class BlogModel extends Model
{
    protected $table = 'tbl_blogs';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'cat_id',
        'name',
        'title',
        'brief',
        'descriptions',
        'image',
        'alt',
        'slug',
        'meta_title',
        'meta_descriptions',
        'status',
        'order'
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
            $data['data']['slug'] = $this->makeSlugUnique($slug, $data['data']['id'] ?? null);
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

    // Get blog with category name and image
    public function getBlogWithCategory($slug = null)
    {
        $builder = $this->db->table('tbl_blogs b');
        $builder->select('b.*, c.name as category_name, c.slug as category_slug');
        $builder->join('tbl_blogs_category c', 'c.id = b.cat_id', 'left');

        if ($slug) {
            $builder->where('b.slug', $slug);
            return $builder->get()->getRowArray();
        }

        $builder->orderBy('b.order', 'ASC');
        return $builder->get()->getResultArray();
    }

    // Get blogs by category
    public function getBlogsByCategory($cat_id, $limit = null)
    {
        $builder = $this->where('cat_id', $cat_id)
            ->where('status', 1)
            ->orderBy('order', 'ASC');
        if ($limit) {
            $builder->limit($limit);
        }
        return $builder->findAll();
    }

    // Get recent blogs with image
    public function getRecentBlogs($limit = 5)
    {
        return $this->select('id, cat_id, name, title, brief, image, alt, slug, date_added')
            ->where('status', 1)
            ->orderBy('date_added', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    // Get featured/popular blogs
    public function getPopularBlogs($limit = 5)
    {
        return $this->select('id, cat_id, name, title, brief, image, alt, slug, order')
            ->where('status', 1)
            ->orderBy('order', 'ASC')
            ->limit($limit)
            ->findAll();
    }

    // Search blogs
    public function searchBlogs($keyword)
    {
        return $this->db->table('tbl_blogs b')
            ->select('b.*, c.name as category_name')
            ->join('tbl_blogs_category c', 'c.id = b.cat_id', 'left')
            ->groupStart()
            ->like('b.name', $keyword)
            ->orLike('b.title', $keyword)
            ->orLike('b.brief', $keyword)
            ->orLike('b.descriptions', $keyword)
            ->groupEnd()
            ->where('b.status', 1)
            ->orderBy('b.date_added', 'DESC')
            ->get()
            ->getResultArray();
    }
}