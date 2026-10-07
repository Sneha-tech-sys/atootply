<?php
namespace App\Controllers\Admin;

use App\Models\HomePageModel;
use App\Libraries\FileUploadSecurity;

class HomePage extends AdminBaseController
{
    public function index()
    {
        $model = new HomePageModel();
        $row = $model->find(1);

        if (!$row) {
            $defaultData = [
                'id' => 1,
                'about_title' => 'About Us',
                'about_brief' => 'Write something about your company...',
                'quality_title' => 'Your Smart Choice for Quality Interiors',
                'quality_brief' => 'Engineered with precision and crafted with care to bring unmatched quality to every corner of your space.'
            ];
            $model->insert($defaultData);
            $row = $model->find(1);
        }

        $row['quality_cards'] = !empty($row['quality_cards']) ? json_decode($row['quality_cards'], true) : [];
        if (!is_array($row['quality_cards'])) {
            $row['quality_cards'] = [];
        }

        $data['row'] = $row;
        $data['title'] = 'Home Page Settings';
        return view('admin/home_page/form', $data);
    }

    public function save()
    {
        $model = new HomePageModel();
        $id = 1;

        $data = [];

        // About Section
        if ($this->request->getPost('about_title') !== null)
            $data['about_title'] = $this->request->getPost('about_title');
        if ($this->request->getPost('about_brief') !== null)
            $data['about_brief'] = $this->request->getPost('about_brief');
        if ($this->request->getPost('about_btn_txt') !== null)
            $data['about_btn_txt'] = $this->request->getPost('about_btn_txt');
        if ($this->request->getPost('about_btn_link') !== null)
            $data['about_btn_link'] = $this->request->getPost('about_btn_link');

        // Excellence Section
        if ($this->request->getPost('excellence_title') !== null)
            $data['excellence_title'] = $this->request->getPost('excellence_title');
        if ($this->request->getPost('excellence_number') !== null)
            $data['excellence_number'] = $this->request->getPost('excellence_number');
        if ($this->request->getPost('skilled_title') !== null)
            $data['skilled_title'] = $this->request->getPost('skilled_title');
        if ($this->request->getPost('skilled_number') !== null)
            $data['skilled_number'] = $this->request->getPost('skilled_number');
        if ($this->request->getPost('dealer_title') !== null)
            $data['dealer_title'] = $this->request->getPost('dealer_title');
        if ($this->request->getPost('dealer_number') !== null)
            $data['dealer_number'] = $this->request->getPost('dealer_number');

        // Quality Section (Your Smart Choice for Quality Interiors)
        if ($this->request->getPost('quality_title') !== null)
            $data['quality_title'] = $this->request->getPost('quality_title');
        if ($this->request->getPost('quality_brief') !== null)
            $data['quality_brief'] = $this->request->getPost('quality_brief');

        // Dynamic Quality Cards
        $card_titles = $this->request->getPost('quality_card_title') ?: [];
        $card_subtitles = $this->request->getPost('quality_card_subtitle') ?: [];
        $card_descriptions = $this->request->getPost('quality_card_desc') ?: [];
        $card_points = $this->request->getPost('quality_card_points') ?: [];
        $existing_card_images = $this->request->getPost('existing_quality_card_image') ?: [];

        $quality_cards = [];
        if (is_array($card_titles)) {
            foreach ($card_titles as $k => $cTitle) {
                if (!empty(trim((string)$cTitle))) {
                    $cardImg = $existing_card_images[$k] ?? 'Banner.jpg';
                    $cardFile = $this->request->getFile("quality_card_image_$k");
                    if ($cardFile && $cardFile->isValid()) {
                        $upload = FileUploadSecurity::uploadImage($cardFile, 'uploads/home/', 'qcard', 5242880);
                        if ($upload['success']) {
                            $cardImg = $upload['filename'];
                        }
                    }

                    $quality_cards[] = [
                        'title'       => trim((string)$cTitle),
                        'subtitle'    => trim((string)($card_subtitles[$k] ?? '')),
                        'description' => trim((string)($card_descriptions[$k] ?? '')),
                        'points'      => trim((string)($card_points[$k] ?? '')),
                        'image'       => $cardImg
                    ];
                }
            }
        }
        $data['quality_cards'] = json_encode($quality_cards);

        // Products Section
        if ($this->request->getPost('product_category_title') !== null)
            $data['product_category_title'] = $this->request->getPost('product_category_title');
        if ($this->request->getPost('product_category_brief') !== null)
            $data['product_category_brief'] = $this->request->getPost('product_category_brief');

        // CTA Section 1
        if ($this->request->getPost('cta_title_1') !== null)
            $data['cta_title_1'] = $this->request->getPost('cta_title_1');
        if ($this->request->getPost('cta_brief_1') !== null)
            $data['cta_brief_1'] = $this->request->getPost('cta_brief_1');
        if ($this->request->getPost('cta_link_1') !== null)
            $data['cta_link_1'] = $this->request->getPost('cta_link_1');
        if ($this->request->getPost('video_file') !== null)
            $data['video_file'] = $this->request->getPost('video_file');

        // CTA Section 2
        if ($this->request->getPost('cta_title_2') !== null)
            $data['cta_title_2'] = $this->request->getPost('cta_title_2');
        if ($this->request->getPost('cta_brief_2') !== null)
            $data['cta_brief_2'] = $this->request->getPost('cta_brief_2');
        if ($this->request->getPost('cta_link_2') !== null)
            $data['cta_link_2'] = $this->request->getPost('cta_link_2');

        // Handle About Image Upload
        $about_img = $this->request->getFile('about_image');
        if ($about_img && $about_img->isValid()) {
            $upload = FileUploadSecurity::uploadImage($about_img, 'uploads/home/', 'about', 5242880);
            if ($upload['success']) {
                $data['about_image'] = $upload['filename'];
                $oldImage = $this->request->getPost('old_about_image');
                FileUploadSecurity::safeDelete('uploads/home/', $oldImage);
            } else {
                return redirect()->back()->withInput()->with('error', $upload['error']);
            }
        }

        // Handle CTA Banner 1
        $cta1_banner = $this->request->getFile('cta_banner_1');
        if ($cta1_banner && $cta1_banner->isValid()) {
            $upload = FileUploadSecurity::uploadImage($cta1_banner, 'uploads/home/', 'cta1', 5242880);
            if ($upload['success']) {
                $data['cta_banner_1'] = $upload['filename'];
                $oldBanner = $this->request->getPost('old_cta_banner_1');
                FileUploadSecurity::safeDelete('uploads/home/', $oldBanner);
            } else {
                return redirect()->back()->withInput()->with('error', $upload['error']);
            }
        }

        // Handle CTA Banner 2
        $cta2_banner = $this->request->getFile('cta_banner_2');
        if ($cta2_banner && $cta2_banner->isValid()) {
            $upload = FileUploadSecurity::uploadImage($cta2_banner, 'uploads/home/', 'cta2', 5242880);
            if ($upload['success']) {
                $data['cta_banner_2'] = $upload['filename'];
                $oldBanner = $this->request->getPost('old_cta_banner_2');
                FileUploadSecurity::safeDelete('uploads/home/', $oldBanner);
            } else {
                return redirect()->back()->withInput()->with('error', $upload['error']);
            }
        }

        if (!empty($data)) {
            if ($model->find($id)) {
                $model->update($id, $data);
            } else {
                $data['id'] = $id;
                $model->insert($data);
            }
        }

        return redirect()->to('/admin/homepage')->with('message', 'Home page settings updated successfully.');
    }
}