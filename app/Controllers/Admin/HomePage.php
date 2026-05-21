<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\HomePageModel;

class HomePage extends BaseController
{

    public function index()
    {
        $model = new HomePageModel();

        // Check if record exists
        $row = $model->find(1);

        if (!$row) {
            // Create default record
            $defaultData = [
                'id' => 1,
                'about_title' => 'About Us',
                'about_brief' => 'Write something about your company...',
                'cards_title_1' => 'Quality Assurance',
                'cards_title_2' => 'Skilled Professionals',
                'cards_title_3' => 'Best Dealers',
                'cards_title_4' => 'Customer Support',
                'cards_title_5' => 'Fast Delivery'
            ];
            $model->insert($defaultData);
            $row = $model->find(1);
        }

        $data['row'] = $row;
        $data['title'] = 'Home Page Settings';
        return view('admin/home_page/form', $data);
    }

    public function save()
    {
        $model = new HomePageModel();
        $id = 1;

        // Get only non-empty values
        $data = [];

        // About Section
        if ($this->request->getPost('about_title'))
            $data['about_title'] = $this->request->getPost('about_title');
        if ($this->request->getPost('about_brief'))
            $data['about_brief'] = $this->request->getPost('about_brief');
        if ($this->request->getPost('about_btn_txt'))
            $data['about_btn_txt'] = $this->request->getPost('about_btn_txt');
        if ($this->request->getPost('about_btn_link'))
            $data['about_btn_link'] = $this->request->getPost('about_btn_link');

        // Excellence Section
        if ($this->request->getPost('excellence_title'))
            $data['excellence_title'] = $this->request->getPost('excellence_title');
        if ($this->request->getPost('excellence_number'))
            $data['excellence_number'] = $this->request->getPost('excellence_number');
        if ($this->request->getPost('skilled_title'))
            $data['skilled_title'] = $this->request->getPost('skilled_title');
        if ($this->request->getPost('skilled_number'))
            $data['skilled_number'] = $this->request->getPost('skilled_number');
        if ($this->request->getPost('dealer_title'))
            $data['dealer_title'] = $this->request->getPost('dealer_title');
        if ($this->request->getPost('dealer_number'))
            $data['dealer_number'] = $this->request->getPost('dealer_number');
        if ($this->request->getPost('quality_title'))
            $data['quality_title'] = $this->request->getPost('quality_title');
        if ($this->request->getPost('quality_brief'))
            $data['quality_brief'] = $this->request->getPost('quality_brief');

        // Cards Section
        for ($i = 1; $i <= 5; $i++) {
            if ($this->request->getPost("cards_title_$i"))
                $data["cards_title_$i"] = $this->request->getPost("cards_title_$i");
            if ($this->request->getPost("cards_brief_$i"))
                $data["cards_brief_$i"] = $this->request->getPost("cards_brief_$i");
        }

        // Products Section
        if ($this->request->getPost('product_category_title'))
            $data['product_category_title'] = $this->request->getPost('product_category_title');
        if ($this->request->getPost('product_category_brief'))
            $data['product_category_brief'] = $this->request->getPost('product_category_brief');

        // CTA Section 1
        if ($this->request->getPost('cta_title_1'))
            $data['cta_title_1'] = $this->request->getPost('cta_title_1');
        if ($this->request->getPost('cta_brief_1'))
            $data['cta_brief_1'] = $this->request->getPost('cta_brief_1');
        if ($this->request->getPost('cta_link_1'))
            $data['cta_link_1'] = $this->request->getPost('cta_link_1');
        if ($this->request->getPost('video_file'))
            $data['video_file'] = $this->request->getPost('video_file');

        // CTA Section 2
        if ($this->request->getPost('cta_title_2'))
            $data['cta_title_2'] = $this->request->getPost('cta_title_2');
        if ($this->request->getPost('cta_brief_2'))
            $data['cta_brief_2'] = $this->request->getPost('cta_brief_2');
        if ($this->request->getPost('cta_link_2'))
            $data['cta_link_2'] = $this->request->getPost('cta_link_2');

        // Handle About Image Upload
        $about_img = $this->request->getFile('about_image');
        if ($about_img && $about_img->isValid() && !$about_img->hasMoved()) {
            $newName = 'about_' . time() . '.' . $about_img->getExtension();
            $about_img->move('uploads/home/', $newName);
            $data['about_image'] = $newName;

            $oldImage = $this->request->getPost('old_about_image');
            if ($oldImage && file_exists('uploads/home/' . $oldImage)) {
                unlink('uploads/home/' . $oldImage);
            }
        }

        // Handle CTA Banner 1
        $cta1_banner = $this->request->getFile('cta_banner_1');
        if ($cta1_banner && $cta1_banner->isValid() && !$cta1_banner->hasMoved()) {
            $newName = 'cta1_' . time() . '.' . $cta1_banner->getExtension();
            $cta1_banner->move('uploads/home/', $newName);
            $data['cta_banner_1'] = $newName;

            $oldBanner = $this->request->getPost('old_cta_banner_1');
            if ($oldBanner && file_exists('uploads/home/' . $oldBanner)) {
                unlink('uploads/home/' . $oldBanner);
            }
        }

        // Handle CTA Banner 2
        $cta2_banner = $this->request->getFile('cta_banner_2');
        if ($cta2_banner && $cta2_banner->isValid() && !$cta2_banner->hasMoved()) {
            $newName = 'cta2_' . time() . '.' . $cta2_banner->getExtension();
            $cta2_banner->move('uploads/home/', $newName);
            $data['cta_banner_2'] = $newName;

            $oldBanner = $this->request->getPost('old_cta_banner_2');
            if ($oldBanner && file_exists('uploads/home/' . $oldBanner)) {
                unlink('uploads/home/' . $oldBanner);
            }
        }

        // Check if we have data to update
        if (!empty($data)) {
            if ($model->find($id)) {
                $model->update($id, $data);
            } else {
                $data['id'] = $id;
                $model->insert($data);
            }
        }

        return redirect()->to('/admin/homepage')->with('message', 'Home page updated successfully');
    }
}