<?php

namespace App\Controllers\Admin;

use App\Controllers\Admin\AdminBaseController;
use App\Models\Head_model;
use CodeIgniter\Exceptions\PageNotFoundException;
class Head extends AdminBaseController
{
    public function index()
    {
        $session = session();
        if (!$session->has('is_logged_in') || !$session->get('is_logged_in')) {
            // Redirect to login page if user is not logged in
            return redirect()->to('/admin')->with('error', 'You must be logged in to access the dashboard.');
        }

        $model = model(Head_model::class);

        $data = [
            'head' => $model->selectdata(),
            'title' => 'SEO Pages',
        ];

        return view('admin/head/list', $data);
    }

    public function edit($head_id = null)
    {
        helper(['form']);
        $model = model(Head_model::class);

        $data['head'] = $model->selectdata($head_id);

        if (empty($data['head'])) {
            throw new PageNotFoundException('Cannot find the news item: ' . $head_id);
        }

        return view('admin/head/edit', $data);
    }

    // Save new head
    public function update($head_id = null)
    {
        $model = model(Head_model::class);

        $data = [
            'id' => $this->request->getPost('id'),
            'name' => $this->request->getPost('name'),
            'slug' => $this->request->getPost('slug'),
            'meta_title' => $this->request->getPost('meta_title'),
            'meta_desc' => $this->request->getPost('meta_desc'),
            'google_analytics' => $this->request->getPost('google_analytics'),
            'fb_pixel' => $this->request->getPost('fb_pixel'),
            'additional_script' => $this->request->getPost('additional_script'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $model->updatedata($data['id'], $data);

        // Flash success message
        session()->setFlashdata('success', 'head data updated successfully.');

        return redirect()->redirect("head");

    }

    public function new()
    {
        helper('form');

        return view('admin/head/add');
    }

    public function create()
    {
        helper('form');

        $data = $this->request->getPost([
            'name',
            'slug',
            'meta_title',
            'meta_desc',
            'google_analytics',
            'fb_pixel',
            'additional_script',
            'created_at',
            'updated_at',
        ]);

        $model = model(Head_model::class);

        $model->save([
            'name' => $data['name'],
            'slug' => $data['slug'],
            'meta_title' => $data['meta_title'],
            'meta_desc' => $data['meta_desc'],
            'google_analytics' => $data['google_analytics'],
            'fb_pixel' => $data['fb_pixel'],
            'additional_script' => $data['additional_script'],
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->redirect("head");
    }






}