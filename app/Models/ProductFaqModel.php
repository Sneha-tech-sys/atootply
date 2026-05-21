<?php
namespace App\Models;

use CodeIgniter\Model;

class ProductFaqModel extends Model
{
    protected $table = 'tbl_products_faqs';
    protected $primaryKey = 'id';
    protected $allowedFields = ['product_id', 'questions', 'answers', 'status', 'order'];
    protected $useTimestamps = true;
    protected $createdField = 'date_added';
    protected $updatedField = 'date_edit';

    // Get FAQs by product ID
    public function getFaqsByProduct($product_id)
    {
        return $this->where('product_id', $product_id)
            ->where('status', 1)
            ->orderBy('order', 'ASC')
            ->findAll();
    }

    // Get FAQs with product name
    public function getFaqsWithProduct()
    {
        return $this->select('tbl_products_faqs.*, tbl_products.name as product_name')
            ->join('tbl_products', 'tbl_products.id = tbl_products_faqs.product_id', 'left')
            ->orderBy('tbl_products_faqs.product_id', 'ASC')
            ->orderBy('tbl_products_faqs.order', 'ASC')
            ->findAll();
    }

    // Get active FAQs
    public function getActiveFaqs()
    {
        return $this->where('status', 1)->orderBy('order', 'ASC')->findAll();
    }

    // Get FAQs grouped by product
    public function getGroupedFaqsByProduct()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('tbl_products_faqs f');
        $builder->select('f.*, p.name as product_name');
        $builder->join('tbl_products p', 'p.id = f.product_id', 'left');
        $builder->where('f.status', 1);
        $builder->orderBy('f.product_id', 'ASC');
        $builder->orderBy('f.order', 'ASC');
        $results = $builder->get()->getResultArray();

        $grouped = [];
        foreach ($results as $faq) {
            $grouped[$faq['product_id']][] = $faq;
        }
        return $grouped;
    }
}