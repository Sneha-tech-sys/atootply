<?php

namespace App\Controllers\Admin;

use App\Controllers\Admin\AdminBaseController;
use App\Models\ProductModel;
use App\Models\ProductCategoryModel;
use App\Models\ProductFaqModel;
use App\Libraries\FileUploadSecurity;

class Products extends AdminBaseController
{
    private function getDefaultData()
    {
        return [
            'hero_icons' => [
                ['title' => 'Trusted Quality', 'icon' => 'shield-check'],
                ['title' => 'Hardwood Core', 'icon' => 'tree'],
                ['title' => 'Termite Resistant', 'icon' => 'bug-slash']
            ],
            'available_in' => ['6mm', '12mm', '18mm'],
            'specifications_data' => [
                'title' => 'SPECIFICATIONS',
                'subtitle' => 'Find quick answers to commonly asked questions about our premium plywood products, specifications, and bulk order support.',
                'items' => [
                    ['label' => 'GRADE:', 'value' => 'BWP Grade, Marine Grade (IS:710)'],
                    ['label' => 'SPECIES USED:', 'value' => 'Hardwood'],
                    ['label' => 'SIZE:', 'value' => '8 feet by 4 feet (standard sheet)'],
                    ['label' => 'WIDTHS:', 'value' => 'Up to +1 to 2 mm of specified width'],
                    ['label' => 'THICKNESS TOLERANCE:', 'value' => 'Exact thickness as specified'],
                    ['label' => 'FACE VENEER THICKNESS:', 'value' => '0.30 MM'],
                    ['label' => 'MYCOLOGICAL TESTS:', 'value' => 'Glue Shear Strength > 1170 N'],
                    ['label' => 'TENSILE STRENGTH:', 'value' => '97 N/MM2'],
                    ['label' => 'SQUARENESS:', 'value' => '0.20%'],
                    ['label' => 'Both Side Gurjan (Diptocarpus spp.):', 'value' => 'Both Side Gurjan (Diptocarpus spp.)'],
                    ['label' => 'Dimensions:', 'value' => '2400 X 1220mm & 2140 X 1220mm'],
                    ['label' => 'CALIBRATIONS:', 'value' => 'Both Sides Calibrated'],
                    ['label' => 'RESINS USED:', 'value' => 'High Solid BWP grade Phenolic Polymer'],
                    ['label' => 'EMISSION LEVEL:', 'value' => 'E0-Level Compliant'],
                    ['label' => 'STATIC BENDING STRENGTH:', 'value' => 'Modulus Of Rupture (DRY STATE): Along Grain > 58 N/MM2, Across Grain > 49 N/MM2'],
                    ['label' => 'SQUARENESS (Tolerance):', 'value' => '0.20%']
                ]
            ],
            'usp_features' => [
                'title' => 'USPs and Features',
                'subtitle' => 'Discover the key features that make our plywood a reliable choice for strength, durability, and long-lasting performance across a wide range of applications.',
                'items' => [
                    'EBWP grade for reliable moisture resistance',
                    '100% hardwood core for consistent strength',
                    'Termite and borer resistant treatment',
                    'Available in 6mm, 12mm, and 18mm thickness',
                    'Standard 8 by 4 foot sheet size for easy planning',
                    'Suitable for both residential and commercial interiors',
                    'Backed by a warranty against manufacturing defects',
                    'ISI certified under IS 303',
                    'E0 emission grade for healthier indoor air'
                ]
            ],
            'applications' => [
                'title' => 'Applications',
                'subtitle' => 'Suitable for a wide range of residential, commercial, and decorative applications.',
                'items' => [
                    ['icon' => 'bi-house-door', 'title' => 'Furniture Manufacturing'],
                    ['icon' => 'bi-layers', 'title' => 'Residential Interiors'],
                    ['icon' => 'bi-grid-3x3-gap', 'title' => 'Commercial Spaces'],
                    ['icon' => 'bi-building', 'title' => 'Construction Projects']
                ]
            ],
            'comparison_data' => [
                'title' => 'Why Plywood is Better than MDF & HDHMR',
                'subtitle' => 'Compare strength, durability, moisture resistance, and overall value to make the right choice.',
                'headers' => ['Features', 'Plywood', 'MDF', 'HDHMR'],
                'rows' => [
                    ['feature' => 'Strength', 'plywood' => 'High load bearing capacity, above 275 kg', 'mdf' => 'Moderate', 'hdhmr' => 'Above 150 kg'],
                    ['feature' => 'Load Bearing Capacity', 'plywood' => 'Excellent', 'mdf' => 'Moderate', 'hdhmr' => 'Good'],
                    ['feature' => 'Moisture Resistance', 'plywood' => 'Boiling water proof', 'mdf' => 'Not water proof', 'hdhmr' => 'Not water proof'],
                    ['feature' => 'Screw Holding Strength', 'plywood' => 'Face screw withdrawal above 800 kg, edge screw withdrawal above 550 kg', 'mdf' => 'Moderate', 'hdhmr' => 'Face screw withdrawal above 450 kg, edge screw withdrawal above 350 kg'],
                    ['feature' => 'Durability', 'plywood' => 'High', 'mdf' => 'Moderate', 'hdhmr' => 'High'],
                    ['feature' => 'Life Span', 'plywood' => '20+ Years', 'mdf' => '8-12 Years', 'hdhmr' => '12-18 Years'],
                    ['feature' => 'Termite Resistance', 'plywood' => 'Termite and pest proof', 'mdf' => 'Resistant', 'hdhmr' => 'Resistant'],
                    ['feature' => 'Cost Efficiency', 'plywood' => 'High Value', 'mdf' => 'Budget Option', 'hdhmr' => 'Premium Option']
                ]
            ]
        ];
    }

    public function index()
    {
        $model = new ProductModel();
        $products = $model->select('tbl_products.*, tbl_product_categories.name as category_name')
            ->join('tbl_product_categories', 'tbl_product_categories.id = tbl_products.cat_id', 'left')
            ->orderBy('tbl_products.order', 'ASC')
            ->findAll();

        $data['products'] = $products;
        $data['title'] = 'Manage Products';
        return view('admin/products/index', $data);
    }

    public function form($id = null)
    {
        $model = new ProductModel();
        $categoryModel = new ProductCategoryModel();
        $faqModel = new ProductFaqModel();
        $defaults = $this->getDefaultData();

        $row = $id ? $model->find($id) : null;
        if ($row) {
            $row['tags'] = json_decode($row['tags'] ?? '[]', true) ?: [];
            $row['images'] = json_decode($row['images'] ?? '[]', true) ?: [];
            $row['points'] = json_decode($row['points'] ?? '[]', true) ?: [];
            $row['hero_icons'] = !empty($row['hero_icons']) ? json_decode($row['hero_icons'], true) : $defaults['hero_icons'];
            $row['available_in'] = !empty($row['available_in']) ? json_decode($row['available_in'], true) : $defaults['available_in'];
            $row['specifications_data'] = !empty($row['specifications_data']) ? json_decode($row['specifications_data'], true) : $defaults['specifications_data'];
            $row['usp_features'] = !empty($row['usp_features']) ? json_decode($row['usp_features'], true) : $defaults['usp_features'];
            $row['applications'] = !empty($row['applications']) ? json_decode($row['applications'], true) : $defaults['applications'];
            $row['comparison_data'] = !empty($row['comparison_data']) ? json_decode($row['comparison_data'], true) : $defaults['comparison_data'];
        } else {
            $row = [
                'id' => '',
                'cat_id' => '',
                'name' => '',
                'slug' => '',
                'brief' => '',
                'tags' => [],
                'points' => [],
                'images' => [],
                'wood_img' => '',
                'descriptions' => '',
                'specifications' => '',
                'faqs_title' => '',
                'faqs_brief' => '',
                'meta_title' => '',
                'meta_desc' => '',
                'status' => 1,
                'order' => 0,
                'hero_icons' => $defaults['hero_icons'],
                'available_in' => $defaults['available_in'],
                'specifications_data' => $defaults['specifications_data'],
                'usp_features' => $defaults['usp_features'],
                'applications' => $defaults['applications'],
                'comparison_data' => $defaults['comparison_data']
            ];
        }

        $data['row'] = $row;
        $data['categories'] = $categoryModel->where('status', 1)->orderBy('order', 'ASC')->findAll();
        $data['faqs'] = $faqModel->orderBy('order', 'ASC')->findAll();
        $data['title'] = $id ? 'Edit Product' : 'Add Product';

        return view('admin/products/form', $data);
    }

    public function save()
    {
        $model = new ProductModel();
        $id = $this->request->getPost('id');

        // ========== DELETE CHECKED IMAGES ==========
        $deleteImages = $this->request->getPost('delete_images');
        if (!empty($deleteImages) && is_array($deleteImages)) {
            foreach ($deleteImages as $img) {
                FileUploadSecurity::safeDelete('uploads/products/' . $img);
            }
        }

        // ========== DELETE WOOD IMAGE ==========
        $deleteWoodImg = $this->request->getPost('delete_wood_img');
        $oldWoodImg = $this->request->getPost('old_wood_img');

        // Handle Tags
        $tags = $this->request->getPost('tags');
        $tagsArray = !empty($tags) ? array_values(array_filter(array_map('trim', explode(',', $tags)))) : [];

        // Handle Points
        $points = $this->request->getPost('points');
        $pointsArray = !empty($points) ? array_values(array_filter(array_map('trim', explode("\n", $points)))) : [];

        // Handle Existing Images
        $existingImages = $this->request->getPost('existing_images') ?: [];
        if (!empty($deleteImages) && is_array($deleteImages)) {
            $existingImages = array_filter($existingImages, function ($img) use ($deleteImages) {
                return !in_array($img, $deleteImages);
            });
        }
        $imagesArray = array_values($existingImages);

        // Upload new images with FileUploadSecurity
        $uploadedImages = $this->request->getFileMultiple('images');
        if (!empty($uploadedImages)) {
            $uploadResult = FileUploadSecurity::uploadMultipleImages($uploadedImages, 'uploads/products/');
            if (!empty($uploadResult['errors'])) {
                return redirect()->back()->withInput()->with('error', implode('<br>', $uploadResult['errors']));
            }
            if (!empty($uploadResult['uploaded'])) {
                $imagesArray = array_merge($imagesArray, $uploadResult['uploaded']);
            }
        }

        // ========== HANDLE WOOD IMAGE ==========
        $woodImgName = $oldWoodImg;
        if ($deleteWoodImg == '1') {
            if ($oldWoodImg) {
                FileUploadSecurity::safeDelete('uploads/products/' . $oldWoodImg);
            }
            $woodImgName = null;
        }

        $woodImg = $this->request->getFile('wood_img');
        if ($woodImg && $woodImg->isValid()) {
            $woodResult = FileUploadSecurity::uploadImage($woodImg, 'uploads/products/');
            if (!$woodResult['success']) {
                return redirect()->back()->withInput()->with('error', $woodResult['message']);
            }
            if ($oldWoodImg) {
                FileUploadSecurity::safeDelete('uploads/products/' . $oldWoodImg);
            }
            $woodImgName = $woodResult['filename'];
        }

        // ========== PROCESS DYNAMIC PRODUCT SECTIONS ==========
        // 1. Hero Icons (right column)
        $heroIconsPost = $this->request->getPost('hero_icons');
        $heroIcons = [];
        if (is_array($heroIconsPost)) {
            foreach ($heroIconsPost as $item) {
                if (!empty($item['title'])) {
                    $heroIcons[] = [
                        'title' => trim($item['title']),
                        'icon'  => trim($item['icon'] ?? 'shield-check')
                    ];
                }
            }
        }

        // 2. Available In
        $availPost = $this->request->getPost('available_in');
        if (is_string($availPost)) {
            $availableIn = array_values(array_filter(array_map('trim', explode(',', $availPost))));
        } elseif (is_array($availPost)) {
            $availableIn = array_values(array_filter(array_map('trim', $availPost)));
        } else {
            $availableIn = [];
        }

        // 3. Specifications Data
        $specTitle = $this->request->getPost('spec_title') ?: 'SPECIFICATIONS';
        $specSubtitle = $this->request->getPost('spec_subtitle') ?: '';
        $specItemsPost = $this->request->getPost('spec_items');
        $specItems = [];
        if (is_array($specItemsPost)) {
            foreach ($specItemsPost as $sItem) {
                if (!empty($sItem['label']) || !empty($sItem['value'])) {
                    $specItems[] = [
                        'label' => trim($sItem['label'] ?? ''),
                        'value' => trim($sItem['value'] ?? '')
                    ];
                }
            }
        }
        $specificationsData = [
            'title' => $specTitle,
            'subtitle' => $specSubtitle,
            'items' => $specItems
        ];

        // 4. USPs and Features
        $uspTitle = $this->request->getPost('usp_title') ?: 'USPs and Features';
        $uspSubtitle = $this->request->getPost('usp_subtitle') ?: '';
        $uspItemsRaw = $this->request->getPost('usp_items');
        if (is_string($uspItemsRaw)) {
            $uspItems = array_values(array_filter(array_map('trim', explode("\n", $uspItemsRaw))));
        } elseif (is_array($uspItemsRaw)) {
            $uspItems = array_values(array_filter(array_map('trim', $uspItemsRaw)));
        } else {
            $uspItems = [];
        }
        $uspFeatures = [
            'title' => $uspTitle,
            'subtitle' => $uspSubtitle,
            'items' => $uspItems
        ];

        // 5. Applications
        $appTitle = $this->request->getPost('app_title') ?: 'Applications';
        $appSubtitle = $this->request->getPost('app_subtitle') ?: '';
        $appItemsPost = $this->request->getPost('app_items');
        $appItems = [];
        if (is_array($appItemsPost)) {
            foreach ($appItemsPost as $aItem) {
                if (!empty($aItem['title'])) {
                    $appItems[] = [
                        'title' => trim($aItem['title']),
                        'icon'  => trim($aItem['icon'] ?? 'bi-house-door')
                    ];
                }
            }
        }
        $applicationsData = [
            'title' => $appTitle,
            'subtitle' => $appSubtitle,
            'items' => $appItems
        ];

        // 6. Comparison Data (Why Plywood is Better than MDF & HDHMR)
        $compTitle = $this->request->getPost('comp_title') ?: 'Why Plywood is Better than MDF & HDHMR';
        $compSubtitle = $this->request->getPost('comp_subtitle') ?: '';
        $compRowsPost = $this->request->getPost('comp_rows');
        $compRows = [];
        if (is_array($compRowsPost)) {
            foreach ($compRowsPost as $cRow) {
                if (!empty($cRow['feature'])) {
                    $compRows[] = [
                        'feature' => trim($cRow['feature']),
                        'plywood' => trim($cRow['plywood'] ?? ''),
                        'mdf'     => trim($cRow['mdf'] ?? ''),
                        'hdhmr'   => trim($cRow['hdhmr'] ?? '')
                    ];
                }
            }
        }
        $comparisonData = [
            'title' => $compTitle,
            'subtitle' => $compSubtitle,
            'headers' => ['Features', 'Plywood', 'MDF', 'HDHMR'],
            'rows' => $compRows
        ];

        $data = [
            'cat_id' => $this->request->getPost('cat_id'),
            'tags' => json_encode($tagsArray),
            'name' => $this->request->getPost('name'),
            'brief' => $this->request->getPost('brief'),
            'points' => json_encode($pointsArray),
            'images' => json_encode($imagesArray),
            'wood_img' => $woodImgName,
            'descriptions' => $this->request->getPost('descriptions'),
            'specifications' => $this->request->getPost('specifications'),
            'faqs_title' => $this->request->getPost('faqs_title'),
            'faqs_brief' => $this->request->getPost('faqs_brief'),
            'slug' => $this->request->getPost('slug'),
            'meta_title' => $this->request->getPost('meta_title'),
            'meta_desc' => $this->request->getPost('meta_desc'),
            'status' => $this->request->getPost('status'),
            'order' => $this->request->getPost('order'),
            'hero_icons' => json_encode($heroIcons),
            'available_in' => json_encode($availableIn),
            'specifications_data' => json_encode($specificationsData),
            'usp_features' => json_encode($uspFeatures),
            'applications' => json_encode($applicationsData),
            'comparison_data' => json_encode($comparisonData)
        ];

        if ($id) {
            $model->update($id, $data);
            $message = 'Product updated successfully';
        } else {
            $model->insert($data);
            $message = 'Product added successfully';
        }

        return redirect()->to('/admin/products')->with('message', $message);
    }

    public function delete($id)
    {
        $model = new ProductModel();
        $product = $model->find($id);

        if ($product && $product['images']) {
            $images = json_decode($product['images'], true);
            if (is_array($images)) {
                foreach ($images as $image) {
                    FileUploadSecurity::safeDelete('uploads/products/' . $image);
                }
            }
        }

        if ($product && $product['wood_img']) {
            FileUploadSecurity::safeDelete('uploads/products/' . $product['wood_img']);
        }

        $model->delete($id);
        return redirect()->to('/admin/products')->with('message', 'Product deleted successfully');
    }

    public function toggleStatus()
    {
        $id = $this->request->getPost('id');
        $model = new ProductModel();
        $product = $model->find($id);

        if ($product) {
            $newStatus = $product['status'] == 1 ? 0 : 1;
            $model->update($id, ['status' => $newStatus]);
            return $this->response->setJSON(['success' => true, 'status' => $newStatus]);
        }

        return $this->response->setJSON(['success' => false]);
    }

    public function updateOrder()
    {
        $orders = $this->request->getPost('orders');

        if (is_array($orders)) {
            $model = new ProductModel();
            foreach ($orders as $id => $order) {
                $model->update($id, ['order' => $order]);
            }
            return $this->response->setJSON(['success' => true]);
        }

        return $this->response->setJSON(['success' => false]);
    }

    public function generateSlug()
    {
        $name = $this->request->getPost('name');
        $slug = url_title($name, '-', true);
        return $this->response->setJSON(['slug' => $slug]);
    }
}