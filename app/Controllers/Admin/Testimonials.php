<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TestimonialModel;

class Testimonials extends BaseController
{

    public function index()
    {
        $model = new TestimonialModel();
        $data['testimonials'] = $model->orderBy('order', 'ASC')->findAll();
        $data['title'] = 'Manage Testimonials';
        return view('admin/testimonials/index', $data);
    }

    public function form($id = null)
    {
        $model = new TestimonialModel();
        $data['row'] = $id ? $model->find($id) : null;
        $data['title'] = $id ? 'Edit Testimonial' : 'Add Testimonial';
        return view('admin/testimonials/form', $data);
    }

    public function save()
    {
        $model = new TestimonialModel();
        $id = $this->request->getPost('id');

        $rules = [
            'name' => 'required|min_length[2]|max_length[100]',
            'message' => 'required|min_length[10]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'name' => $this->request->getPost('name'),
            'designation' => $this->request->getPost('designation'),
            'message' => $this->request->getPost('message'),
            'status' => $this->request->getPost('status'),
            'order' => $this->request->getPost('order')
        ];

        // Handle Image Upload
        $image = $this->request->getFile('image');
        if ($image && $image->isValid() && !$image->hasMoved()) {
            // Validate image
            if ($image->getSize() > 2048000) { // 2MB limit
                return redirect()->back()->withInput()->with('error', 'Image size must be less than 2MB');
            }

            $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
            if (!in_array($image->getMimeType(), $allowedTypes)) {
                return redirect()->back()->withInput()->with('error', 'Only JPG, PNG, WEBP images are allowed');
            }

            $newName = 'testimonial_' . time() . '_' . $image->getRandomName();
            $image->move('uploads/testimonials/', $newName);
            $data['image'] = $newName;

            // Delete old image if exists
            $oldImage = $this->request->getPost('old_image');
            if ($oldImage && file_exists('uploads/testimonials/' . $oldImage)) {
                unlink('uploads/testimonials/' . $oldImage);
            }
        }

        // Handle remove image checkbox
        if ($this->request->getPost('remove_image') == '1') {
            $oldImage = $this->request->getPost('old_image');
            if ($oldImage && file_exists('uploads/testimonials/' . $oldImage)) {
                unlink('uploads/testimonials/' . $oldImage);
            }
            $data['image'] = null;
        }

        if ($id) {
            $model->update($id, $data);
            $message = 'Testimonial updated successfully';
        } else {
            $model->insert($data);
            $message = 'Testimonial added successfully';
        }

        return redirect()->to('/admin/testimonials')->with('message', $message);
    }

    public function delete($id)
    {
        $model = new TestimonialModel();
        $testimonial = $model->find($id);

        // Delete image file
        if ($testimonial && $testimonial['image'] && file_exists('uploads/testimonials/' . $testimonial['image'])) {
            unlink('uploads/testimonials/' . $testimonial['image']);
        }

        $model->delete($id);
        return redirect()->to('/admin/testimonials')->with('message', 'Testimonial deleted successfully');
    }

    // AJAX: Toggle Status
    public function toggleStatus()
    {
        $id = $this->request->getPost('id');
        $model = new TestimonialModel();
        $testimonial = $model->find($id);

        if ($testimonial) {
            $newStatus = $testimonial['status'] == 1 ? 0 : 1;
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
            $model = new TestimonialModel();
            foreach ($orders as $id => $order) {
                $model->update($id, ['order' => $order]);
            }
            return $this->response->setJSON(['success' => true]);
        }

        return $this->response->setJSON(['success' => false]);
    }

    // AJAX: Get testimonial for edit modal
    public function getTestimonial()
    {
        $id = $this->request->getPost('id');
        $model = new TestimonialModel();
        $testimonial = $model->find($id);

        if ($testimonial) {
            return $this->response->setJSON(['success' => true, 'data' => $testimonial]);
        }

        return $this->response->setJSON(['success' => false]);
    }
}