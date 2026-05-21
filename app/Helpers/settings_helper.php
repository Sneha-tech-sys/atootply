<?php

if (isset($_POST['save_search'])) {
    session()->set('last_search', $_POST['save_search']);
}

use App\Models\SettingModel;
use App\Models\ProductCategoryModel;
use App\Models\ProductModel;

if (!function_exists('getSettings')) {
    function getSettings()
    {
        $model = new SettingModel();
        return $model->first();
    }
}

if (!function_exists('getproducts')) {
    function getproducts()
    {
        $productModel = model(ProductModel::class);
        $categoryModel = model(ProductCategoryModel::class);

        // Get all active products
        $products = $productModel->where('status', 1)->orderBy('order', 'ASC')->findAll();

        // Get all active categories
        $categories = $categoryModel->where('status', 1)->findAll();

        // Create category lookup array with id => slug
        $categorySlugs = [];
        foreach ($categories as $cat) {
            $categorySlugs[$cat['id']] = $cat['slug'];
        }

        // Add category_slug to each product
        foreach ($products as &$product) {
            $product['category_slug'] = $categorySlugs[$product['cat_id']] ?? '';
        }

        return $products;
    }
}

if (!function_exists('getProductCategories')) {
    function getProductCategories()
    {
        $categoryModel = model(ProductCategoryModel::class);
        return $categoryModel->where('status', 1)->orderBy('order', 'ASC')->findAll();
    }
}

if (!function_exists('getSocialLinks')) {
    function getSocialLinks()
    {
        $settings = getSettings();
        $socialLinks = json_decode($settings['social_links'] ?? '{}', true);
        return $socialLinks;
    }
}

if (!function_exists('getContactInfo')) {
    function getContactInfo()
    {
        $settings = getSettings();
        return [
            'numbers' => json_decode($settings['contact_numbers'] ?? '[]', true),
            'emails' => json_decode($settings['contact_emails'] ?? '[]', true),
            'address' => $settings['contact_address'] ?? '',
            'hours' => $settings['contact_hours'] ?? '',
            'loc_name_a' => $settings['loc_name_a'] ?? '',
            'loc_address_a' => $settings['loc_address_a'] ?? '',
            'loc_map_a' => $settings['loc_map_a'] ?? '',
            'loc_name_b' => $settings['loc_name_b'] ?? '',
            'loc_address_b' => $settings['loc_address_b'] ?? '',
            'loc_map_b' => $settings['loc_map_b'] ?? ''
        ];
    }
}

