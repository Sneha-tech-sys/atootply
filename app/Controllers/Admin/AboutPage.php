<?php
namespace App\Controllers\Admin;

use App\Models\AboutPageModel;
use App\Libraries\FileUploadSecurity;

class AboutPage extends AdminBaseController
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
        if ($this->request->getPost('title') !== null)
            $data['title'] = $this->request->getPost('title');
        if ($this->request->getPost('description1') !== null)
            $data['description1'] = $this->request->getPost('description1');
        if ($this->request->getPost('description2') !== null)
            $data['description2'] = $this->request->getPost('description2');
        if ($this->request->getPost('excellence') !== null)
            $data['excellence'] = $this->request->getPost('excellence');

        // Craftsmanship Section (Where Superior Craftsmanship Meets Modern Living)
        if ($this->request->getPost('craft_title') !== null)
            $data['craft_title'] = $this->request->getPost('craft_title');
        if ($this->request->getPost('craft_desc') !== null)
            $data['craft_desc'] = $this->request->getPost('craft_desc');

        // Handle Craft Section Main Image
        $craft_img = $this->request->getFile('craft_image');
        if ($craft_img && $craft_img->isValid()) {
            $upload = FileUploadSecurity::uploadImage($craft_img, 'uploads/about/', 'craft', 5242880);
            if ($upload['success']) {
                $data['craft_image'] = $upload['filename'];
                $oldImage = $this->request->getPost('old_craft_image');
                FileUploadSecurity::safeDelete('uploads/about/', $oldImage);
            } else {
                return redirect()->back()->withInput()->with('error', $upload['error']);
            }
        }

        // Handle Craft Features Repeater
        $cf_titles = $this->request->getPost('craft_feature_title') ?: [];
        $cf_subtitles = $this->request->getPost('craft_feature_subtitle') ?: [];
        $cf_descs = $this->request->getPost('craft_feature_desc') ?: [];
        $cf_existing_icons = $this->request->getPost('existing_craft_feature_icon') ?: [];

        $craft_features = [];
        if (is_array($cf_titles)) {
            foreach ($cf_titles as $k => $cfTitle) {
                if (!empty(trim((string)$cfTitle))) {
                    $iconVal = $cf_existing_icons[$k] ?? 'assets/front/img/icons/about-cont1.svg';
                    $iconFile = $this->request->getFile("craft_feature_icon_$k");
                    if ($iconFile && $iconFile->isValid()) {
                        $upIcon = FileUploadSecurity::uploadImage($iconFile, 'uploads/about/', 'cicon', 2097152);
                        if ($upIcon['success']) {
                            $iconVal = 'uploads/about/' . $upIcon['filename'];
                        }
                    }

                    $craft_features[] = [
                        'title'    => trim((string)$cfTitle),
                        'subtitle' => trim((string)($cf_subtitles[$k] ?? '')),
                        'desc'     => trim((string)($cf_descs[$k] ?? '')),
                        'icon'     => $iconVal
                    ];
                }
            }
        }
        $data['craft_features'] = json_encode($craft_features);

        // Founder Section
        if ($this->request->getPost('founder_title') !== null)
            $data['founder_title'] = $this->request->getPost('founder_title');
        if ($this->request->getPost('founder_message') !== null)
            $data['founder_message'] = $this->request->getPost('founder_message');

        // Why Choose Section
        if ($this->request->getPost('why_choose_title') !== null)
            $data['why_choose_title'] = $this->request->getPost('why_choose_title');
        if ($this->request->getPost('why_choose_subtitle') !== null)
            $data['why_choose_subtitle'] = $this->request->getPost('why_choose_subtitle');
        if ($this->request->getPost('destination') !== null)
            $data['destination'] = $this->request->getPost('destination');

        // Cards Section
        for ($i = 1; $i <= 4; $i++) {
            if ($this->request->getPost("cards_title_$i") !== null)
                $data["cards_title_$i"] = $this->request->getPost("cards_title_$i");
            if ($this->request->getPost("cards_brief_$i") !== null)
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
                if (!empty(trim((string)$name))) {
                    $founder = [
                        'name' => trim((string)$name),
                        'designation' => trim((string)($founder_designations[$key] ?? '')),
                        'message' => trim((string)($founder_messages[$key] ?? '')),
                        'image' => $existing_founder_images[$key] ?? ''
                    ];

                    $founder_img = $this->request->getFile("founder_image_$key");
                    if ($founder_img && $founder_img->isValid()) {
                        $upFounder = FileUploadSecurity::uploadImage($founder_img, 'uploads/about/founders/', 'founder_' . $key, 5242880);
                        if ($upFounder['success']) {
                            $founder['image'] = $upFounder['filename'];
                        }
                    }

                    $founders[] = $founder;
                }
            }
        }
        $data['founders'] = json_encode($founders);

        // Handle Image 1 Upload
        $image1 = $this->request->getFile('image1');
        if ($image1 && $image1->isValid()) {
            $up1 = FileUploadSecurity::uploadImage($image1, 'uploads/about/', 'about1', 5242880);
            if ($up1['success']) {
                $data['image1'] = $up1['filename'];
                $oldImage = $this->request->getPost('old_image1');
                FileUploadSecurity::safeDelete('uploads/about/', $oldImage);
            } else {
                return redirect()->back()->withInput()->with('error', $up1['error']);
            }
        }

        // Handle Image 2 Upload
        $image2 = $this->request->getFile('image2');
        if ($image2 && $image2->isValid()) {
            $up2 = FileUploadSecurity::uploadImage($image2, 'uploads/about/', 'about2', 5242880);
            if ($up2['success']) {
                $data['image2'] = $up2['filename'];
                $oldImage = $this->request->getPost('old_image2');
                FileUploadSecurity::safeDelete('uploads/about/', $oldImage);
            } else {
                return redirect()->back()->withInput()->with('error', $up2['error']);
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

        return redirect()->to('/admin/aboutpage')->with('message', 'About page settings updated successfully.');
    }

    // Remove founder image
    public function removeFounderImage()
    {
        $image = $this->request->getPost('image');
        if (!empty($image)) {
            $deleted = FileUploadSecurity::safeDelete('uploads/about/founders/', $image);
            return $this->response->setJSON(['success' => $deleted]);
        }
        return $this->response->setJSON(['success' => false]);
    }
}