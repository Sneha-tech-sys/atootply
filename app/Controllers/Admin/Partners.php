<?php

namespace App\Controllers\Admin;

use App\Models\PartnerModel;
use App\Libraries\FileUploadSecurity;

class Partners extends AdminBaseController
{
    public function index()
    {
        $model = new PartnerModel();
        $data['partners'] = $model->orderBy('order', 'ASC')->findAll();
        $data['title'] = 'Manage Partners';
        return view('admin/partners/index', $data);
    }

    public function form($id = null)
    {
        $model = new PartnerModel();
        $data['row'] = $id ? $model->find($id) : null;
        $data['title'] = $id ? 'Edit Partner' : 'Add Partner';
        return view('admin/partners/form', $data);
    }

    public function save()
    {
        $model = new PartnerModel();
        $id = $this->request->getPost('id');

        $data = [
            'name'   => trim((string)$this->request->getPost('name')),
            'link'   => trim((string)$this->request->getPost('link')),
            'status' => (int)$this->request->getPost('status'),
            'order'  => (int)$this->request->getPost('order'),
        ];

        // Handle image upload with strict security validation
        $file = $this->request->getFile('image');
        if ($file && $file->isValid()) {
            $uploadResult = FileUploadSecurity::uploadImage($file, 'uploads/partners/', 'partner_', 5242880);
            if (!$uploadResult['success']) {
                return redirect()->back()->withInput()->with('error', $uploadResult['error']);
            }

            $data['image'] = $uploadResult['filename'];

            // Safely delete old image (preserve default placeholder)
            $oldImage = $this->request->getPost('old_image');
            if (!empty($oldImage) && $oldImage !== 'Wigwam-Logos-Slider.webp') {
                FileUploadSecurity::safeDelete('uploads/partners/', $oldImage);
            }
        } elseif (!$id) {
            return redirect()->back()->withInput()->with('error', 'Partner logo image is required.');
        }

        if ($id) {
            $model->update($id, $data);
            $message = 'Partner updated successfully.';
        } else {
            $model->insert($data);
            $message = 'Partner added successfully.';
        }

        return redirect()->to(base_url('admin/partners'))->with('success', $message);
    }

    public function delete($id)
    {
        $model = new PartnerModel();
        $partner = $model->find($id);

        if ($partner && !empty($partner['image']) && $partner['image'] !== 'Wigwam-Logos-Slider.webp') {
            FileUploadSecurity::safeDelete('uploads/partners/', $partner['image']);
        }

        $model->delete($id);
        return redirect()->to(base_url('admin/partners'))->with('success', 'Partner deleted successfully.');
    }

    public function toggleStatus()
    {
        $id = $this->request->getPost('id');
        $model = new PartnerModel();
        $partner = $model->find($id);

        if ($partner) {
            $newStatus = ($partner['status'] == 1) ? 0 : 1;
            $model->update($id, ['status' => $newStatus]);
            return $this->response->setJSON(['success' => true, 'status' => $newStatus]);
        }

        return $this->response->setJSON(['success' => false]);
    }

    public function updateOrder()
    {
        $orders = $this->request->getPost('orders');
        if (is_array($orders)) {
            $model = new PartnerModel();
            foreach ($orders as $id => $order) {
                $model->update($id, ['order' => (int)$order]);
            }
            return $this->response->setJSON(['success' => true]);
        }

        return $this->response->setJSON(['success' => false]);
    }
}
