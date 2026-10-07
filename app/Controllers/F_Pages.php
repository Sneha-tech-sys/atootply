<?php

namespace App\Controllers;
use App\Models\AboutPageModel;
use App\Models\HomePageModel;
use App\Models\SettingsModel;
class F_Pages extends BaseController
{
    public function about($detail = NULL)
    {
        $uri = service('uri');
        $slug = $uri->getTotalSegments() > 0 ? $uri->getSegment($uri->getTotalSegments()) : '';

        // Fetch meta data
        $metaModel = new \App\Models\Head_model();
        $meta = $metaModel->getMetaBySlug($slug);

        // Set meta data
        $data['meta_title'] = $meta && !empty($meta['meta_title']) ? $meta['meta_title'] : 'Default Title';
        $data['meta_desc'] = $meta && !empty($meta['meta_desc']) ? $meta['meta_desc'] : 'Default Description';
        $data['google_analytics'] = $meta['google_analytics'] ?? '';
        $data['fb_pixel'] = $meta['fb_pixel'] ?? '';
        $data['additional_script'] = $meta['additional_script'] ?? '';

        $aboutModel = new AboutPageModel();
        $about = $aboutModel->getAboutData();

        // Decode founders if it's a string
        if (isset($about['founders']) && is_string($about['founders'])) {
            $about['founders'] = json_decode($about['founders'], true);
        }
        if (isset($about['craft_features']) && is_string($about['craft_features'])) {
            $about['craft_features'] = json_decode($about['craft_features'], true);
        }
        $data['about'] = $about;
        $data['home'] = model(HomePageModel::class)->first();

        return view('templates/front_common/main_head', $data)
            . view('public/pages/about', $data)
            . view('templates/front_common/main_footer');
    }
    public function contact()
    {
        helper('settings');
        $uri = service('uri');
        $slug = $uri->getTotalSegments() > 0 ? $uri->getSegment($uri->getTotalSegments()) : '';

        // Fetch meta data
        $metaModel = new \App\Models\Head_model();
        $meta = $metaModel->getMetaBySlug($slug);

        // Set meta data
        $data['meta_title'] = $meta && !empty($meta['meta_title']) ? $meta['meta_title'] : 'Default Title';
        $data['meta_desc'] = $meta && !empty($meta['meta_desc']) ? $meta['meta_desc'] : 'Default Description';
        $data['google_analytics'] = $meta['google_analytics'] ?? '';
        $data['fb_pixel'] = $meta['fb_pixel'] ?? '';
        $data['additional_script'] = $meta['additional_script'] ?? '';

        $data['settings'] = getSettings();

        return view('templates/front_common/main_head', $data)
            . view('public/pages/contact', $data)
            . view('templates/front_common/main_footer');
    }
    public function term_condition()
    {
        $uri = service('uri');
        $slug = $uri->getTotalSegments() > 0 ? $uri->getSegment($uri->getTotalSegments()) : '';

        // Fetch meta data
        $metaModel = new \App\Models\Head_model();
        $meta = $metaModel->getMetaBySlug($slug);

        // Set meta data
        $data['meta_title'] = $meta && !empty($meta['meta_title']) ? $meta['meta_title'] : 'Default Title';
        $data['meta_desc'] = $meta && !empty($meta['meta_desc']) ? $meta['meta_desc'] : 'Default Description';
        $data['google_analytics'] = $meta['google_analytics'] ?? '';
        $data['fb_pixel'] = $meta['fb_pixel'] ?? '';
        $data['additional_script'] = $meta['additional_script'] ?? '';

        $data['settings'] = getSettings();

        return view('templates/front_common/main_head', $data)
            . view('public/pages/term-condition', $data)
            . view('templates/front_common/main_footer');
    }
    public function refund_policy()
    {
        $uri = service('uri');
        $slug = $uri->getTotalSegments() > 0 ? $uri->getSegment($uri->getTotalSegments()) : '';

        // Fetch meta data
        $metaModel = new \App\Models\Head_model();
        $meta = $metaModel->getMetaBySlug($slug);

        // Set meta data
        $data['meta_title'] = $meta && !empty($meta['meta_title']) ? $meta['meta_title'] : 'Default Title';
        $data['meta_desc'] = $meta && !empty($meta['meta_desc']) ? $meta['meta_desc'] : 'Default Description';
        $data['google_analytics'] = $meta['google_analytics'] ?? '';
        $data['fb_pixel'] = $meta['fb_pixel'] ?? '';
        $data['additional_script'] = $meta['additional_script'] ?? '';

        $data['settings'] = getSettings();

        return view('templates/front_common/main_head', $data)
            . view('public/pages/refund-policy', $data)
            . view('templates/front_common/main_footer');
    }
    public function privacy_policy()
    {
        $uri = service('uri');
        $slug = $uri->getTotalSegments() > 0 ? $uri->getSegment($uri->getTotalSegments()) : '';

        // Fetch meta data
        $metaModel = new \App\Models\Head_model();
        $meta = $metaModel->getMetaBySlug($slug);

        // Set meta data
        $data['meta_title'] = $meta && !empty($meta['meta_title']) ? $meta['meta_title'] : 'Default Title';
        $data['meta_desc'] = $meta && !empty($meta['meta_desc']) ? $meta['meta_desc'] : 'Default Description';
        $data['google_analytics'] = $meta['google_analytics'] ?? '';
        $data['fb_pixel'] = $meta['fb_pixel'] ?? '';
        $data['additional_script'] = $meta['additional_script'] ?? '';

        $data['settings'] = getSettings();

        return view('templates/front_common/main_head', $data)
            . view('public/pages/privacy-policy', $data)
            . view('templates/front_common/main_footer');
    }
    public function thank_you()
    {
        $uri = service('uri');
        $slug = $uri->getTotalSegments() > 0 ? $uri->getSegment($uri->getTotalSegments()) : '';

        // Fetch meta data
        $metaModel = new \App\Models\Head_model();
        $meta = $metaModel->getMetaBySlug($slug);

        // Set meta data
        $data['meta_title'] = $meta && !empty($meta['meta_title']) ? $meta['meta_title'] : 'Default Title';
        $data['meta_desc'] = $meta && !empty($meta['meta_desc']) ? $meta['meta_desc'] : 'Default Description';
        $data['google_analytics'] = $meta['google_analytics'] ?? '';
        $data['fb_pixel'] = $meta['fb_pixel'] ?? '';
        $data['additional_script'] = $meta['additional_script'] ?? '';

        return view('templates/front_common/main_head', $data)
            . view('public/pages/thankyou', $data)
            . view('templates/front_common/main_footer');
    }
    public function emailSubscription()
    {
        helper(['form', 'url']);

        $email = $this->request->getPost('email');

        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->back();
        }

        $emailModel = new EmailModel();

        $existingEmail = $emailModel->where('email', $email)->first();

        if ($existingEmail) {
            return redirect()->back()
                ->with('success', 'You are already subscribed!');
        }

        $emailModel->insert([
            'email' => $email
        ]);

        return redirect()->back()
            ->with('success', 'Thank you for subscribing!');
    }

}