<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BannerModel;

class Banners extends BaseController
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
            'title' => $this->request->getPost('title'),
            'tag' => $this->request->getPost('tag'),
            'alt' => $this->request->getPost('alt'),
            'btn_link' => $this->request->getPost('btn_link'),
            'btn_txt' => $this->request->getPost('btn_txt'),
            'status' => $this->request->getPost('status'),
            'order' => $this->request->getPost('order')
        ];

        // Handle banner image
        $file = $this->request->getFile('banner');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = time() . '_' . $file->getRandomName();
            $file->move('uploads/banners/', $newName);
            $data['banner'] = $newName;

            // Delete old image
            $oldImage = $this->request->getPost('old_banner');
            if ($oldImage && file_exists('uploads/banners/' . $oldImage)) {
                unlink('uploads/banners/' . $oldImage);
            }
        }

        // Handle tag image
        $tagFile = $this->request->getFile('tag_image');
        if ($tagFile && $tagFile->isValid() && !$tagFile->hasMoved()) {
            $newTagName = time() . '_tag_' . $tagFile->getRandomName();
            $tagFile->move('uploads/banners/tags/', $newTagName);
            $data['tag_image'] = $newTagName;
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
        if ($banner && $banner['banner'] && file_exists('uploads/banners/' . $banner['banner'])) {
            unlink('uploads/banners/' . $banner['banner']);
        }
        $model->delete($id);
        return redirect()->to('/admin/banners')->with('message', 'Banner deleted');
    }
}