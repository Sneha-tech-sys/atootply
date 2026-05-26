<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\ProductCategoryModel;
use App\Models\ProductFaqModel;

class Products extends BaseController
{
    public function index()
    {
        $model = new ProductModel();
        $categoryModel = new ProductCategoryModel();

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

        $data['row'] = $id ? $model->find($id) : null;
        $data['categories'] = $categoryModel->where('status', 1)->orderBy('order', 'ASC')->findAll();
        $data['faqs'] = $faqModel->orderBy('order', 'ASC')->findAll();
        $data['title'] = $id ? 'Edit Product' : 'Add Product';

        if ($data['row']) {
            $data['row']['tags'] = json_decode($data['row']['tags'], true);
            $data['row']['images'] = json_decode($data['row']['images'], true);
            $data['row']['points'] = json_decode($data['row']['points'], true);
        }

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
                $imagePath = FCPATH . 'uploads/products/' . $img;
                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
            }
        }

        // ========== DELETE WOOD IMAGE ==========
        $deleteWoodImg = $this->request->getPost('delete_wood_img');
        $oldWoodImg = $this->request->getPost('old_wood_img');

        // Handle Tags
        $tags = $this->request->getPost('tags');
        $tagsArray = !empty($tags) ? array_filter(array_map('trim', explode(',', $tags))) : [];

        // Handle Points
        $points = $this->request->getPost('points');
        $pointsArray = !empty($points) ? array_filter(array_map('trim', explode("\n", $points))) : [];

        // Handle Images
        $existingImages = $this->request->getPost('existing_images') ?: [];

        // Remove deleted images from existing_images array
        if (!empty($deleteImages) && is_array($deleteImages)) {
            $existingImages = array_filter($existingImages, function ($img) use ($deleteImages) {
                return !in_array($img, $deleteImages);
            });
        }

        $imagesArray = array_values($existingImages);

        // Upload new images
        $uploadedImages = $this->request->getFileMultiple('images');
        if ($uploadedImages) {
            foreach ($uploadedImages as $img) {
                if ($img && $img->isValid() && !$img->hasMoved()) {
                    $newName = 'prod_' . time() . '_' . $img->getRandomName();
                    $img->move('uploads/products/', $newName);
                    $imagesArray[] = $newName;
                }
            }
        }

        // ========== HANDLE WOOD IMAGE ==========
        $woodImgName = $oldWoodImg;

        // Delete wood image if checkbox is checked
        if ($deleteWoodImg == '1') {
            if ($oldWoodImg && file_exists(FCPATH . 'uploads/products/' . $oldWoodImg)) {
                unlink(FCPATH . 'uploads/products/' . $oldWoodImg);
            }
            $woodImgName = null;
        }

        // Upload new wood image
        $woodImg = $this->request->getFile('wood_img');
        if ($woodImg && $woodImg->isValid() && !$woodImg->hasMoved()) {
            // Delete old wood image if exists
            if ($oldWoodImg && file_exists(FCPATH . 'uploads/products/' . $oldWoodImg)) {
                unlink(FCPATH . 'uploads/products/' . $oldWoodImg);
            }

            $newName = 'wood_' . time() . '_' . $woodImg->getRandomName();
            $woodImg->move('uploads/products/', $newName);
            $woodImgName = $newName;
        }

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
            'order' => $this->request->getPost('order')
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
                    if ($image && file_exists(FCPATH . 'uploads/products/' . $image)) {
                        unlink(FCPATH . 'uploads/products/' . $image);
                    }
                }
            }
        }

        // Delete wood image
        if ($product && $product['wood_img'] && file_exists(FCPATH . 'uploads/products/' . $product['wood_img'])) {
            unlink(FCPATH . 'uploads/products/' . $product['wood_img']);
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