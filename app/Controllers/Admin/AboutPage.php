<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AboutPageModel;

class AboutPage extends BaseController
{

    public function index()
    {
        $model = new AboutPageModel();
        $data['row'] = $model->getAboutData();
        $data['title'] = 'About Page Settings';
        return view('admin/about_page/form', $data);
    }

    public function save()
    {
        $model = new AboutPageModel();
        $id = 1;

        $data = [];

        // Basic Info
        if ($this->request->getPost('title'))
            $data['title'] = $this->request->getPost('title');
        if ($this->request->getPost('description1'))
            $data['description1'] = $this->request->getPost('description1');
        if ($this->request->getPost('description2'))
            $data['description2'] = $this->request->getPost('description2');
        if ($this->request->getPost('excellence'))
            $data['excellence'] = $this->request->getPost('excellence');

        // Founder Section
        if ($this->request->getPost('founder_title'))
            $data['founder_title'] = $this->request->getPost('founder_title');
        if ($this->request->getPost('founder_message'))
            $data['founder_message'] = $this->request->getPost('founder_message');

        // Why Choose Section
        if ($this->request->getPost('why_choose_title'))
            $data['why_choose_title'] = $this->request->getPost('why_choose_title');
        if ($this->request->getPost('why_choose_subtitle'))
            $data['why_choose_subtitle'] = $this->request->getPost('why_choose_subtitle');
        if ($this->request->getPost('destination'))
            $data['destination'] = $this->request->getPost('destination');

        // Cards Section
        for ($i = 1; $i <= 4; $i++) {
            if ($this->request->getPost("cards_title_$i"))
                $data["cards_title_$i"] = $this->request->getPost("cards_title_$i");
            if ($this->request->getPost("cards_brief_$i"))
                $data["cards_brief_$i"] = $this->request->getPost("cards_brief_$i");
        }

        // Handle Founders JSON
        $founder_names = $this->request->getPost('founder_name');
        $founder_designations = $this->request->getPost('founder_designation');
        $founder_messages = $this->request->getPost('founder_message_text');
        $existing_founder_images = $this->request->getPost('existing_founder_image');

        $founders = [];
        if ($founder_names && is_array($founder_names)) {
            foreach ($founder_names as $key => $name) {
                if (!empty($name)) {
                    $founder = [
                        'name' => $name,
                        'designation' => $founder_designations[$key] ?? '',
                        'message' => $founder_messages[$key] ?? '',
                        'image' => $existing_founder_images[$key] ?? ''
                    ];

                    // Handle founder image upload
                    $founder_img = $this->request->getFile("founder_image_$key");
                    if ($founder_img && $founder_img->isValid() && !$founder_img->hasMoved()) {
                        $newName = 'founder_' . time() . '_' . $key . '.' . $founder_img->getExtension();
                        $founder_img->move('uploads/about/founders/', $newName);
                        $founder['image'] = $newName;
                    }

                    $founders[] = $founder;
                }
            }
        }
        $data['founders'] = json_encode($founders);

        // Handle Image 1 Upload
        $image1 = $this->request->getFile('image1');
        if ($image1 && $image1->isValid() && !$image1->hasMoved()) {
            $newName = 'about1_' . time() . '.' . $image1->getExtension();
            $image1->move('uploads/about/', $newName);
            $data['image1'] = $newName;

            $oldImage = $this->request->getPost('old_image1');
            if ($oldImage && file_exists('uploads/about/' . $oldImage)) {
                unlink('uploads/about/' . $oldImage);
            }
        }

        // Handle Image 2 Upload
        $image2 = $this->request->getFile('image2');
        if ($image2 && $image2->isValid() && !$image2->hasMoved()) {
            $newName = 'about2_' . time() . '.' . $image2->getExtension();
            $image2->move('uploads/about/', $newName);
            $data['image2'] = $newName;

            $oldImage = $this->request->getPost('old_image2');
            if ($oldImage && file_exists('uploads/about/' . $oldImage)) {
                unlink('uploads/about/' . $oldImage);
            }
        }

        // Update or Insert
        if (!empty($data)) {
            if ($model->find($id)) {
                $model->update($id, $data);
            } else {
                $data['id'] = $id;
                $model->insert($data);
            }
        }

        return redirect()->to('/admin/aboutpage')->with('message', 'About page updated successfully');
    }

    // Remove founder image
    public function removeFounderImage()
    {
        $image = $this->request->getPost('image');
        if ($image && file_exists('uploads/about/founders/' . $image)) {
            unlink('uploads/about/founders/' . $image);
            return $this->response->setJSON(['success' => true]);
        }
        return $this->response->setJSON(['success' => false]);
    }
}