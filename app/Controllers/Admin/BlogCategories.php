<?php
namespace App\Controllers\Admin;

use App\Controllers\Admin\AdminBaseController;
use App\Models\BlogCategoryModel;

class BlogCategories extends AdminBaseController
{

    public function index()
    {
        $model = new BlogCategoryModel();
        $data['categories'] = $model->getAllCategoriesWithCount();
        $data['title'] = 'Manage Blog Categories';
        return view('admin/blog_categories/index', $data);
    }

    public function form($id = null)
    {
        $model = new BlogCategoryModel();
        $data['row'] = $id ? $model->find($id) : null;
        $data['title'] = $id ? 'Edit Category' : 'Add Category';
        return view('admin/blog_categories/form', $data);
    }

    public function save()
    {
        $model = new BlogCategoryModel();
        $id = $this->request->getPost('id');

        $rules = [
            'name' => 'required|min_length[2]|max_length[100]'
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

        return redirect()->to('/admin/blog-categories')->with('message', $message);
    }

    public function delete($id)
    {
        $model = new BlogCategoryModel();
        $blogModel = new \App\Models\BlogModel();

        // Check if category has blogs
        $blogCount = $blogModel->where('cat_id', $id)->countAllResults();

        if ($blogCount > 0) {
            return redirect()->to('/admin/blog-categories')
                ->with('error', 'Cannot delete! This category has ' . $blogCount . ' blogs. Move or delete blogs first.');
        }

        $model->delete($id);
        return redirect()->to('/admin/blog-categories')->with('message', 'Category deleted successfully');
    }

    // AJAX: Toggle Status
    public function toggleStatus()
    {
        $id = $this->request->getPost('id');
        $model = new BlogCategoryModel();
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
            $model = new BlogCategoryModel();
            foreach ($orders as $id => $order) {
                $model->update($id, ['order' => $order]);
            }
            return $this->response->setJSON(['success' => true]);
        }

        return $this->response->setJSON(['success' => false]);
    }

    // AJAX: Generate slug
    public function generateSlug()
    {
        $name = $this->request->getPost('name');
        $slug = url_title($name, '-', true);
        return $this->response->setJSON(['slug' => $slug]);
    }
}