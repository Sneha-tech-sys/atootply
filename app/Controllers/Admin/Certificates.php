<?php
namespace App\Controllers\Admin;

use App\Controllers\Admin\AdminBaseController;
use App\Models\CertificateModel;
use App\Libraries\FileUploadSecurity;

class Certificates extends AdminBaseController
{
    public function index()
    {
        $model = new CertificateModel();
        $data['certificates'] = $model->orderBy('order', 'ASC')->findAll();
        $data['title'] = 'Manage Certificates';
        return view('admin/certificates/index', $data);
    }

    public function form($id = null)
    {
        $model = new CertificateModel();
        $data['row'] = $id ? $model->find($id) : null;
        $data['title'] = $id ? 'Edit Certificate' : 'Add Certificate';
        return view('admin/certificates/form', $data);
    }

    public function save()
    {
        $model = new CertificateModel();
        $id = $this->request->getPost('id');

        $data = [
            'name' => $this->request->getPost('name'),
            'status' => $this->request->getPost('status'),
            'order' => $this->request->getPost('order')
        ];

        // Handle Image Upload using FileUploadSecurity
        $image = $this->request->getFile('image');
        if ($image && $image->isValid()) {
            $uploadResult = FileUploadSecurity::uploadImage($image, 'uploads/certificates/');
            if (!$uploadResult['success']) {
                return redirect()->back()->withInput()->with('error', $uploadResult['message']);
            }

            $data['image'] = $uploadResult['filename'];

            // Delete old image if exists
            $oldImage = $this->request->getPost('old_image');
            if ($oldImage) {
                FileUploadSecurity::safeDelete('uploads/certificates/' . $oldImage);
            }
        }

        if ($id) {
            $model->update($id, $data);
        } else {
            $model->insert($data);
        }

        return redirect()->to('/admin/certificates')->with('message', 'Certificate saved successfully');
    }

    public function delete($id)
    {
        $model = new CertificateModel();
        $certificate = $model->find($id);

        // Delete image file safely
        if ($certificate && $certificate['image']) {
            FileUploadSecurity::safeDelete('uploads/certificates/' . $certificate['image']);
        }

        $model->delete($id);
        return redirect()->to('/admin/certificates')->with('message', 'Certificate deleted successfully');
    }

    // AJAX: Update Status
    public function toggleStatus()
    {
        $id = $this->request->getPost('id');
        $currentStatus = $this->request->getPost('status');
        $newStatus = ($currentStatus == 1) ? 0 : 1;

        $model = new CertificateModel();
        $model->update($id, ['status' => $newStatus]);

        return $this->response->setJSON(['success' => true, 'new_status' => $newStatus]);
    }

    // AJAX: Update Order
    public function updateOrder()
    {
        $orders = $this->request->getPost('orders');

        if (is_array($orders)) {
            $model = new CertificateModel();
            foreach ($orders as $id => $order) {
                $model->update($id, ['order' => $order]);
            }
            return $this->response->setJSON(['success' => true]);
        }

        return $this->response->setJSON(['success' => false]);
    }
}