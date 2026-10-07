<?php
namespace App\Controllers\Admin;

use App\Models\BannerModel;
use App\Libraries\FileUploadSecurity;

class Banners extends AdminBaseController
{
    public function index()
    {
        $model = new BannerModel();
        $data['banners'] = $model->orderBy('order', 'ASC')->findAll();
        $data['title'] = 'Manage Banners';
        return view('admin/banners/index', $data);
    }

    public function form($id = null)
    {
        $model = new BannerModel();
        $data['row'] = $id ? $model->find($id) : null;
        $data['title'] = $id ? 'Edit Banner' : 'Add Banner';
        return view('admin/banners/form', $data);
    }

    public function save()
    {
        $model = new BannerModel();
        $id = $this->request->getPost('id');
        $data = [
            'title'    => trim((string)$this->request->getPost('title')),
            'tag'      => trim((string)$this->request->getPost('tag')),
            'alt'      => trim((string)$this->request->getPost('alt')),
            'btn_link' => trim((string)$this->request->getPost('btn_link')),
            'btn_txt'  => trim((string)$this->request->getPost('btn_txt')),
            'status'   => (int)$this->request->getPost('status'),
            'order'    => (int)$this->request->getPost('order')
        ];

        // Handle banner image with strict validation (JPG, JPEG, PNG, WEBP)
        $file = $this->request->getFile('banner');
        if ($file && $file->isValid()) {
            $uploadResult = FileUploadSecurity::uploadImage($file, 'uploads/banners/', 'banner', 5242880);
            if (!$uploadResult['success']) {
                return redirect()->back()->withInput()->with('error', $uploadResult['error']);
            }
            $data['banner'] = $uploadResult['filename'];

            // Delete old image safely
            $oldImage = $this->request->getPost('old_banner');
            FileUploadSecurity::safeDelete('uploads/banners/', $oldImage);
        }

        // Handle tag image with strict validation
        $tagFile = $this->request->getFile('tag_image');
        if ($tagFile && $tagFile->isValid()) {
            $tagUploadResult = FileUploadSecurity::uploadImage($tagFile, 'uploads/banners/tags/', 'tag', 2097152);
            if (!$tagUploadResult['success']) {
                return redirect()->back()->withInput()->with('error', $tagUploadResult['error']);
            }
            $data['tag_image'] = $tagUploadResult['filename'];

            $oldTagImage = $this->request->getPost('old_tag_image');
            FileUploadSecurity::safeDelete('uploads/banners/tags/', $oldTagImage);
        }

        if ($id) {
            $model->update($id, $data);
        } else {
            $model->insert($data);
        }
        return redirect()->to('/admin/banners')->with('message', 'Banner saved successfully');
    }

    public function delete($id)
    {
        $model = new BannerModel();
        $banner = $model->find($id);
        if ($banner) {
            if (!empty($banner['banner'])) {
                FileUploadSecurity::safeDelete('uploads/banners/', $banner['banner']);
            }
            if (!empty($banner['tag_image'])) {
                FileUploadSecurity::safeDelete('uploads/banners/tags/', $banner['tag_image']);
            }
            $model->delete($id);
        }
        return redirect()->to('/admin/banners')->with('message', 'Banner deleted successfully');
    }
}