<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\ProductCategoryModel;
use App\Models\ProductFaqModel;

class F_Product extends BaseController
{
    public function product()
    {
        $uri = service('uri');
        $slug = $uri->getTotalSegments() > 0 ? $uri->getSegment($uri->getTotalSegments()) : '';

        // Meta
        $metaModel = new \App\Models\Head_model();
        $meta = $metaModel->getMetaBySlug($slug);

        $data['meta_title'] = $meta['meta_title'] ?? 'Default Title';
        $data['meta_desc'] = $meta['meta_desc'] ?? 'Default Description';
        $data['google_analytics'] = $meta['google_analytics'] ?? '';
        $data['fb_pixel'] = $meta['fb_pixel'] ?? '';
        $data['additional_script'] = $meta['additional_script'] ?? '';

        // In Controller
        $products = model(ProductModel::class)
            ->where('status', '1')
            ->orderBy('order', 'ASC')
            ->findAll();

        $categories = model(ProductCategoryModel::class)
            ->where('status', '1')
            ->orderBy('order', 'ASC')
            ->findAll();

        // Group products by category
        $products_by_category = [];
        foreach ($products as $product) {
            $products_by_category[$product['cat_id']][] = $product;
        }

        $data['products_by_category'] = $products_by_category;
        $data['product_categories'] = $categories;

        return view('templates/front_common/main_head', $data)
            . view('public/product/product', $data)
            . view('templates/front_common/main_footer');
    }


    public function product_view($categorySlug = NULL, $productSlug = NULL)
    {
        $productModel = new ProductModel();
        $categoryModel = new ProductCategoryModel();
        $faqModel = new ProductFaqModel();

        // Get category by slug
        $category = $categoryModel->where('slug', $categorySlug)->where('status', 1)->first();

        if (!$category) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Get product by slug and category
        $product = $productModel->where('slug', $productSlug)
            ->where('cat_id', $category['id'])
            ->where('status', 1)
            ->first();

        if (!$product) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Decode JSON fields
        $product['tags'] = json_decode($product['tags'] ?? '[]', true) ?: [];
        $product['points'] = json_decode($product['points'] ?? '[]', true) ?: [];
        $product['images'] = json_decode($product['images'] ?? '[]', true) ?: [];
        $product['hero_icons'] = !empty($product['hero_icons']) ? json_decode($product['hero_icons'], true) : [];
        $product['available_in'] = !empty($product['available_in']) ? json_decode($product['available_in'], true) : [];
        $product['specifications_data'] = !empty($product['specifications_data']) ? json_decode($product['specifications_data'], true) : [];
        $product['usp_features'] = !empty($product['usp_features']) ? json_decode($product['usp_features'], true) : [];
        $product['applications'] = !empty($product['applications']) ? json_decode($product['applications'], true) : [];
        $product['comparison_data'] = !empty($product['comparison_data']) ? json_decode($product['comparison_data'], true) : [];

        // Get FAQs for this product + general FAQs
        $faqs = $faqModel->where('product_id', $product['id'])
            ->orWhere('product_id', 0)
            ->where('status', 1)
            ->orderBy('order', 'ASC')
            ->findAll();

        // Get related products (same category, exclude current)
        $relatedProducts = $productModel->where('cat_id', $category['id'])
            ->where('id !=', $product['id'])
            ->where('status', 1)
            ->orderBy('order', 'ASC')
            ->limit(4)
            ->findAll();

        foreach ($relatedProducts as &$rp) {
            $rp['images'] = json_decode($rp['images'], true);
        }

        $data = [
            'category' => $category,
            'product' => $product,
            'faqs' => $faqs,
            'relatedProducts' => $relatedProducts,
            'meta_title' => $product['meta_title'] ?? $product['name'],
            'meta_desc' => $product['meta_desc'] ?? $product['brief']
        ];

        return view('templates/front_common/main_head', $data)
            . view('public/product/product-view', $data)
            . view('templates/front_common/main_footer');
    }

}