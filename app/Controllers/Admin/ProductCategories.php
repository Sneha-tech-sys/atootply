<?php
namespace App\Controllers\Admin;

use App\Controllers\Admin\AdminBaseController;
use App\Models\ProductCategoryModel;

class ProductCategories extends AdminBaseController
{

    public function index()
    {
        $model = new ProductCategoryModel();
        $data['categories'] = $model->orderBy('order', 'ASC')->findAll();
        $data['title'] = 'Manage Product Categories';
        return view('admin/product_categories/index', $data);
    }

    public function form($id = null)
    {
        $model = new ProductCategoryModel();
        $data['row'] = $id ? $model->find($id) : null;
        $data['title'] = $id ? 'Edit Category' : 'Add Category';
        return view('admin/product_categories/form', $data);
    }

    public function save()
    {
        $model = new ProductCategoryModel();
        $id = $this->request->getPost('id');

        $rules = [
            'name' => 'required|min_length[2]|max_length[100]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'name' => $this->request->getPost('name'),
            'status' => $this->request->getPost('status'),
            'order' => $this->request->getPost('order')
        ];

        if ($id) {
            $model->update($id, $data);
            $message = 'Category updated successfully';
        } else {
            $model->insert($data);
            $message = 'Category added successfully';
        }

        return redirect()->to('/admin/product-categories')->with('message', $message);
    }

    public function delete($id)
    {
        $model = new ProductCategoryModel();

        // Check if category has products
        $productModel = new \App\Models\ProductModel();
        $productCount = $productModel->where('cat_id', $id)->countAllResults();

        if ($productCount > 0) {
            return redirect()->to('/admin/product-categories')
                ->with('error', 'Cannot delete! This category has ' . $productCount . ' products. Move or delete products first.');
        }

        $model->delete($id);
        return redirect()->to('/admin/product-categories')->with('message', 'Category deleted successfully');
    }

    // AJAX: Check slug availability
    public function checkSlug()
    {
        $slug = $this->request->getPost('slug');
        $id = $this->request->getPost('id');

        $model = new ProductCategoryModel();
        if ($id) {
            $exists = $model->where('slug', $slug)->where('id !=', $id)->first();
        } else {
            $exists = $model->where('slug', $slug)->first();
        }

        return $this->response->setJSON(['available' => !$exists]);
    }

    // AJAX: Toggle Status
    public function toggleStatus()
    {
        $id = $this->request->getPost('id');
        $model = new ProductCategoryModel();
        $category = $model->find($id);

        if ($category) {
            $newStatus = $category['status'] == 1 ? 0 : 1;
            $model->update($id, ['status' => $newStatus]);
            return $this->response->setJSON(['success' => true, 'status' => $newStatus]);
        }

        return $this->response->setJSON(['success' => false]);
    }

    // AJAX: Update Order
    public function updateOrder()
    {
        $orders = $this->request->getPost('orders');

        if (is_array($orders)) {
            $model = new ProductCategoryModel();
            foreach ($orders as $id => $order) {
                $model->update($id, ['order' => $order]);
            }
            return $this->response->setJSON(['success' => true]);
        }

        return $this->response->setJSON(['success' => false]);
    }

    // AJAX: Generate slug from name
    public function generateSlugAjax()
    {
        $name = $this->request->getPost('name');
        $slug = url_title($name, '-', true);
        return $this->response->setJSON(['slug' => $slug]);
    }
}