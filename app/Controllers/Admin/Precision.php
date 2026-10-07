<?php

namespace App\Controllers\Admin;

use App\Controllers\Admin\AdminBaseController;
use App\Models\PrecisionSectionModel;
use App\Models\PrecisionTabModel;
use App\Models\PrecisionTabPointModel;
use App\Libraries\FileUploadSecurity;

class Precision extends AdminBaseController
{
    public function index()
    {
        $sectionModel = new PrecisionSectionModel();
        $tabModel = new PrecisionTabModel();

        $section = $sectionModel->getActiveSection();

        if (!$section) {
            $sectionModel->insert(['heading' => 'Precision Engineering That Performs', 'status' => 1]);
            $section = $sectionModel->getActiveSection();
        }

        $tabs = $tabModel->where('section_id', $section['id'])
            ->orderBy('order', 'ASC')
            ->findAll();

        foreach ($tabs as &$tab) {
            $pointModel = new PrecisionTabPointModel();
            $tab['points'] = $pointModel->where('tab_id', $tab['id'])->orderBy('order', 'ASC')->findAll();
        }

        $data = [
            'title' => 'Manage Precision Section',
            'section' => $section,
            'tabs' => $tabs
        ];

        return view('admin/precision/index', $data);
    }

    public function updateSection()
    {
        $sectionModel = new PrecisionSectionModel();
        $id = $this->request->getPost('id');

        $data = [
            'heading' => $this->request->getPost('heading')
        ];

        $sectionModel->update($id, $data);

        return redirect()->to('/admin/precision')->with('message', 'Section heading updated successfully');
    }

    // Add Tab Page
    public function addTab()
    {
        $sectionModel = new PrecisionSectionModel();
        $section = $sectionModel->getActiveSection();

        $data = [
            'title' => 'Add New Tab',
            'section' => $section
        ];

        return view('admin/precision/add_tab', $data);
    }

    // Save Tab
    public function saveTab()
    {
        $tabModel = new PrecisionTabModel();

        $data = [
            'section_id' => $this->request->getPost('section_id'),
            'section_title' => $this->request->getPost('section_title'),
            'tab_name' => $this->request->getPost('tab_name'),
            'tab_slug' => url_title($this->request->getPost('tab_name'), '-', true),
            'description' => $this->request->getPost('description'),
            'button_text' => $this->request->getPost('button_text'),
            'button_link' => $this->request->getPost('button_link'),
            'order' => $this->request->getPost('order'),
            'status' => $this->request->getPost('status')
        ];

        // Handle image upload with FileUploadSecurity
        $image = $this->request->getFile('image');
        if ($image && $image->isValid()) {
            $uploadResult = FileUploadSecurity::uploadImage($image, 'uploads/precision/');
            if (!$uploadResult['success']) {
                return redirect()->back()->withInput()->with('error', $uploadResult['message']);
            }
            $data['image'] = $uploadResult['filename'];
            $data['image_alt'] = $this->request->getPost('image_alt');
        }

        $tabModel->insert($data);

        return redirect()->to('/admin/precision')->with('message', 'Tab added successfully');
    }

    // Edit Tab Page
    public function editTab($id)
    {
        $tabModel = new PrecisionTabModel();
        $pointModel = new PrecisionTabPointModel();

        $tab = $tabModel->find($id);

        if (!$tab) {
            return redirect()->to('/admin/precision')->with('error', 'Tab not found');
        }

        $tab['points'] = $pointModel->where('tab_id', $id)->orderBy('order', 'ASC')->findAll();

        $data = [
            'title' => 'Edit Tab',
            'tab' => $tab
        ];

        return view('admin/precision/edit_tab', $data);
    }

    // Update Tab
    public function updateTab($id)
    {
        $tabModel = new PrecisionTabModel();

        $data = [
            'section_title' => $this->request->getPost('section_title'),
            'tab_name' => $this->request->getPost('tab_name'),
            'tab_slug' => url_title($this->request->getPost('tab_name'), '-', true),
            'description' => $this->request->getPost('description'),
            'button_text' => $this->request->getPost('button_text'),
            'button_link' => $this->request->getPost('button_link'),
            'order' => $this->request->getPost('order'),
            'status' => $this->request->getPost('status')
        ];

        // Handle image upload with FileUploadSecurity
        $image = $this->request->getFile('image');
        if ($image && $image->isValid()) {
            $oldImage = $this->request->getPost('old_image');
            if ($oldImage) {
                FileUploadSecurity::safeDelete('uploads/precision/' . $oldImage);
            }
            $uploadResult = FileUploadSecurity::uploadImage($image, 'uploads/precision/');
            if (!$uploadResult['success']) {
                return redirect()->back()->withInput()->with('error', $uploadResult['message']);
            }
            $data['image'] = $uploadResult['filename'];
            $data['image_alt'] = $this->request->getPost('image_alt');
        }

        // Handle remove image
        if ($this->request->getPost('remove_image') == '1') {
            $oldImage = $this->request->getPost('old_image');
            if ($oldImage) {
                FileUploadSecurity::safeDelete('uploads/precision/' . $oldImage);
            }
            $data['image'] = null;
            $data['image_alt'] = null;
        }

        $tabModel->update($id, $data);

        return redirect()->to('/admin/precision')->with('message', 'Tab updated successfully');
    }

    public function deleteTab($id)
    {
        $tabModel = new PrecisionTabModel();
        $tab = $tabModel->find($id);

        if ($tab && $tab['image']) {
            FileUploadSecurity::safeDelete('uploads/precision/' . $tab['image']);
        }

        $tabModel->delete($id);

        return redirect()->to('/admin/precision')->with('message', 'Tab deleted successfully');
    }

    // Add Point Page
    public function addPoint($tab_id)
    {
        $tabModel = new PrecisionTabModel();
        $tab = $tabModel->find($tab_id);

        $data = [
            'title' => 'Add New Point',
            'tab' => $tab
        ];

        return view('admin/precision/add_point', $data);
    }

    // Save Point
    public function savePoint()
    {
        $tab_id = $this->request->getPost('tab_id');
        $point_text = $this->request->getPost('point_text');
        $order = $this->request->getPost('order');

        $imageName = null;
        $image = $this->request->getFile('image');
        if ($image && $image->isValid()) {
            $uploadResult = FileUploadSecurity::uploadImage($image, 'uploads/precision/points/');
            if (!$uploadResult['success']) {
                return redirect()->back()->withInput()->with('error', $uploadResult['message']);
            }
            $imageName = $uploadResult['filename'];
        }

        $db = \Config\Database::connect();
        $db->table('tbl_precision_tab_points')->insert([
            'tab_id' => $tab_id,
            'point_text' => $point_text,
            'image' => $imageName,
            'order' => $order
        ]);

        return redirect()->to('/admin/precision/edit-tab/' . $tab_id)->with('message', 'Point added successfully');
    }

    // Update Point
    public function updatePoint($id)
    {
        $db = \Config\Database::connect();
        $point = $db->table('tbl_precision_tab_points')->where('id', $id)->get()->getRowArray();

        $point_text = $this->request->getPost('point_text');
        $order = $this->request->getPost('order');

        $data = [
            'point_text' => $point_text,
            'order' => $order
        ];

        // Upload new image with FileUploadSecurity
        $image = $this->request->getFile('image');
        if ($image && $image->isValid()) {
            $oldImage = $this->request->getPost('old_image');
            if ($oldImage) {
                FileUploadSecurity::safeDelete('uploads/precision/points/' . $oldImage);
            }

            $uploadResult = FileUploadSecurity::uploadImage($image, 'uploads/precision/points/');
            if (!$uploadResult['success']) {
                return redirect()->back()->withInput()->with('error', $uploadResult['message']);
            }
            $data['image'] = $uploadResult['filename'];
        }

        // Remove image if checked
        if ($this->request->getPost('remove_image') == '1') {
            $oldImage = $this->request->getPost('old_image');
            if ($oldImage) {
                FileUploadSecurity::safeDelete('uploads/precision/points/' . $oldImage);
            }
            $data['image'] = null;
        }

        $db->table('tbl_precision_tab_points')->where('id', $id)->update($data);

        return redirect()->to('/admin/precision/edit-tab/' . $point['tab_id'])->with('message', 'Point updated successfully');
    }

    // Delete Point
    public function deletePoint($id)
    {
        $db = \Config\Database::connect();
        $point = $db->table('tbl_precision_tab_points')->where('id', $id)->get()->getRowArray();

        if ($point && $point['image']) {
            FileUploadSecurity::safeDelete('uploads/precision/points/' . $point['image']);
        }

        $db->table('tbl_precision_tab_points')->where('id', $id)->delete();

        return redirect()->to('/admin/precision/edit-tab/' . $point['tab_id'])->with('message', 'Point deleted successfully');
    }

    // Edit Point Page
    public function editPoint($id)
    {
        $pointModel = new PrecisionTabPointModel();
        $point = $pointModel->find($id);

        $tabModel = new PrecisionTabModel();
        $tab = $tabModel->find($point['tab_id']);

        $data = [
            'title' => 'Edit Point',
            'point' => $point,
            'tab' => $tab
        ];

        return view('admin/precision/edit_point', $data);
    }

    // Update Order
    public function updateOrder()
    {
        $orders = $this->request->getPost('orders');

        if (is_array($orders)) {
            $model = new PrecisionTabModel();
            foreach ($orders as $id => $order) {
                $model->update($id, ['order' => $order]);
            }
            return $this->response->setJSON(['success' => true]);
        }

        return $this->response->setJSON(['success' => false]);
    }
}