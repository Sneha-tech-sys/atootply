<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BlogModel;
use App\Models\BlogCategoryModel;

class Blogs extends BaseController
{

    public function index()
    {
        $model = new BlogModel();
        $data['blogs'] = $model->getBlogWithCategory();
        $data['title'] = 'Manage Blogs';
        return view('admin/blogs/index', $data);
    }

    public function form($id = null)
    {
        $model = new BlogModel();
        $categoryModel = new BlogCategoryModel();

        $data['row'] = $id ? $model->find($id) : null;
        $data['categories'] = $categoryModel->where('status', 1)->orderBy('order', 'ASC')->findAll();
        $data['title'] = $id ? 'Edit Blog' : 'Add Blog';

        return view('admin/blogs/form', $data);
    }

    public function save()
    {
        $model = new BlogModel();
        $id = $this->request->getPost('id');

        $rules = [
            'cat_id' => 'required',
            'name' => 'required|min_length[3]|max_length[255]',
            'brief' => 'required|min_length[10]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'cat_id' => $this->request->getPost('cat_id'),
            'name' => $this->request->getPost('name'),
            'title' => $this->request->getPost('title'),
            'brief' => $this->request->getPost('brief'),
            'descriptions' => $this->request->getPost('descriptions'),
            'alt' => $this->request->getPost('alt'),
            'slug' => $this->request->getPost('slug'),
            'meta_title' => $this->request->getPost('meta_title'),
            'meta_descriptions' => $this->request->getPost('meta_descriptions'),
            'status' => $this->request->getPost('status'),
            'order' => $this->request->getPost('order')
        ];

        // Handle Image Upload
        $image = $this->request->getFile('image');
        if ($image && $image->isValid() && !$image->hasMoved()) {
            // Validate image
            if ($image->getSize() > 5120000) { // 5MB limit for blog images
                return redirect()->back()->withInput()->with('error', 'Image size must be less than 5MB');
            }

            $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp', 'image/gif'];
            if (!in_array($image->getMimeType(), $allowedTypes)) {
                return redirect()->back()->withInput()->with('error', 'Only JPG, PNG, WEBP, GIF images are allowed');
            }

            $newName = 'blog_' . time() . '_' . $image->getRandomName();
            $image->move('uploads/blogs/', $newName);
            $data['image'] = $newName;

            // Delete old image if exists
            $oldImage = $this->request->getPost('old_image');
            if ($oldImage && file_exists('uploads/blogs/' . $oldImage)) {
                unlink('uploads/blogs/' . $oldImage);
            }
        }

        // Handle remove image checkbox
        if ($this->request->getPost('remove_image') == '1') {
            $oldImage = $this->request->getPost('old_image');
            if ($oldImage && file_exists('uploads/blogs/' . $oldImage)) {
                unlink('uploads/blogs/' . $oldImage);
            }
            $data['image'] = null;
            $data['alt'] = null;
        }

        if ($id) {
            $model->update($id, $data);
            $message = 'Blog updated successfully';
        } else {
            $model->insert($data);
            $message = 'Blog added successfully';
        }

        return redirect()->to('/admin/blogs')->with('message', $message);
    }

    public function delete($id)
    {
        $model = new BlogModel();
        $blog = $model->find($id);

        // Delete image file
        if ($blog && $blog['image'] && file_exists('uploads/blogs/' . $blog['image'])) {
            unlink('uploads/blogs/' . $blog['image']);
        }

        $model->delete($id);
        return redirect()->to('/admin/blogs')->with('message', 'Blog deleted successfully');
    }

    // Remove blog image (AJAX)
    public function removeImage()
    {
        $image = $this->request->getPost('image');
        $blogId = $this->request->getPost('blog_id');

        if ($image && file_exists('uploads/blogs/' . $image)) {
            unlink('uploads/blogs/' . $image);
        }

        // Update blog to remove image reference
        $model = new BlogModel();
        $model->update($blogId, ['image' => null, 'alt' => null]);

        return $this->response->setJSON(['success' => true]);
    }

    // AJAX: Toggle Status
    public function toggleStatus()
    {
        $id = $this->request->getPost('id');
        $model = new BlogModel();
        $blog = $model->find($id);

        if ($blog) {
            $newStatus = $blog['status'] == 1 ? 0 : 1;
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
            $model = new BlogModel();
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