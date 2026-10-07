<?php
namespace App\Controllers\Admin;

use App\Controllers\Admin\AdminBaseController;
use App\Models\SettingModel;
use App\Libraries\FileUploadSecurity;

class Settings extends AdminBaseController
{
    public function index()
    {
        $model = new SettingModel();
        $data['row'] = $model->getSettings();
        $data['title'] = 'Website Settings';
        return view('admin/settings/form', $data);
    }

    public function save()
    {
        $model = new SettingModel();

        // Handle Tikkers (JSON)
        $tikkersText = $this->request->getPost('tikkers');
        $tikkersArray = array_values(array_filter(array_map('trim', explode("\n", $tikkersText))));

        // Handle Contact Numbers (JSON)
        $contactNumbers = $this->request->getPost('contact_numbers');
        $numbersArray = array_values(array_filter(array_map('trim', explode("\n", $contactNumbers))));

        // Handle Contact Emails (JSON)
        $contactEmails = $this->request->getPost('contact_emails');
        $emailsArray = array_values(array_filter(array_map('trim', explode("\n", $contactEmails))));

        // Handle Social Links (JSON)
        $platforms = $this->request->getPost('social_platform');
        $urls = $this->request->getPost('social_url');
        $socialLinks = [];

        if (!empty($platforms) && is_array($platforms)) {
            foreach ($platforms as $key => $platform) {
                $platform = trim($platform);
                $url = trim($urls[$key] ?? '');

                if (!empty($platform) && !empty($url)) {
                    if (filter_var($url, FILTER_VALIDATE_URL)) {
                        $socialLinks[$platform] = $url;
                    }
                }
            }
        }

        $data = [
            'contact_address' => $this->request->getPost('contact_address'),
            'contact_hours' => $this->request->getPost('contact_hours'),
            'loc_name_a' => $this->request->getPost('loc_name_a'),
            'loc_address_a' => $this->request->getPost('loc_address_a'),
            'loc_map_a' => $this->request->getPost('loc_map_a'),
            'loc_name_b' => $this->request->getPost('loc_name_b'),
            'loc_address_b' => $this->request->getPost('loc_address_b'),
            'loc_map_b' => $this->request->getPost('loc_map_b'),
            'usp_name1' => $this->request->getPost('usp_name1'),
            'usp_subname1' => $this->request->getPost('usp_subname1'),
            'usp_name2' => $this->request->getPost('usp_name2'),
            'usp_subname2' => $this->request->getPost('usp_subname2'),
            'usp_name3' => $this->request->getPost('usp_name3'),
            'usp_subname3' => $this->request->getPost('usp_subname3'),
            'usp_name4' => $this->request->getPost('usp_name4'),
            'usp_subname4' => $this->request->getPost('usp_subname4'),
            'footer_text' => $this->request->getPost('footer_text'),
            'terms_text' => $this->request->getPost('terms_text'),
            'policy_text' => $this->request->getPost('policy_text'),
            'return_text' => $this->request->getPost('return_text'),
            'tikkers' => json_encode($tikkersArray),
            'contact_numbers' => json_encode($numbersArray),
            'contact_emails' => json_encode($emailsArray),
            'social_links' => json_encode($socialLinks)
        ];

        // Handle USP Icons (Image upload with FileUploadSecurity)
        for ($i = 1; $i <= 4; $i++) {
            $uspIcon = $this->request->getFile("usp_icon_$i");
            if ($uspIcon && $uspIcon->isValid()) {
                $uploadResult = FileUploadSecurity::uploadImage($uspIcon, 'uploads/settings/usp/');
                if (!$uploadResult['success']) {
                    return redirect()->back()->withInput()->with('error', "USP Icon $i: " . $uploadResult['message']);
                }

                $data["usp_icon$i"] = $uploadResult['filename'];

                // Delete old icon
                $oldIcon = $this->request->getPost("old_usp_icon_$i");
                if ($oldIcon) {
                    FileUploadSecurity::safeDelete('uploads/settings/usp/' . $oldIcon);
                }
            }

            // Handle remove icon checkbox
            if ($this->request->getPost("remove_usp_icon_$i") == '1') {
                $oldIcon = $this->request->getPost("old_usp_icon_$i");
                if ($oldIcon) {
                    FileUploadSecurity::safeDelete('uploads/settings/usp/' . $oldIcon);
                }
                $data["usp_icon$i"] = null;
            }
        }

        // Handle Header Logo Upload
        $headerLogo = $this->request->getFile('header_logo');
        if ($headerLogo && $headerLogo->isValid()) {
            $logoResult = FileUploadSecurity::uploadImage($headerLogo, 'uploads/settings/');
            if (!$logoResult['success']) {
                return redirect()->back()->withInput()->with('error', 'Header Logo: ' . $logoResult['message']);
            }
            $data['header_logo'] = $logoResult['filename'];

            $oldLogo = $this->request->getPost('old_header_logo');
            if ($oldLogo) {
                FileUploadSecurity::safeDelete('uploads/settings/' . $oldLogo);
            }
        }

        // Handle Footer Logo Upload
        $footerLogo = $this->request->getFile('footer_logo');
        if ($footerLogo && $footerLogo->isValid()) {
            $fLogoResult = FileUploadSecurity::uploadImage($footerLogo, 'uploads/settings/');
            if (!$fLogoResult['success']) {
                return redirect()->back()->withInput()->with('error', 'Footer Logo: ' . $fLogoResult['message']);
            }
            $data['footer_logo'] = $fLogoResult['filename'];

            $oldLogo = $this->request->getPost('old_footer_logo');
            if ($oldLogo) {
                FileUploadSecurity::safeDelete('uploads/settings/' . $oldLogo);
            }
        }

        // Handle Favicon Upload
        $favicon = $this->request->getFile('favicon');
        if ($favicon && $favicon->isValid()) {
            $favResult = FileUploadSecurity::uploadImage($favicon, 'uploads/settings/');
            if (!$favResult['success']) {
                return redirect()->back()->withInput()->with('error', 'Favicon: ' . $favResult['message']);
            }
            $data['favicon'] = $favResult['filename'];

            $oldFavicon = $this->request->getPost('old_favicon');
            if ($oldFavicon) {
                FileUploadSecurity::safeDelete('uploads/settings/' . $oldFavicon);
            }
        }

        // Remove logos if checkbox checked
        if ($this->request->getPost('remove_header_logo') == '1') {
            $oldLogo = $this->request->getPost('old_header_logo');
            if ($oldLogo) {
                FileUploadSecurity::safeDelete('uploads/settings/' . $oldLogo);
            }
            $data['header_logo'] = null;
        }

        if ($this->request->getPost('remove_footer_logo') == '1') {
            $oldLogo = $this->request->getPost('old_footer_logo');
            if ($oldLogo) {
                FileUploadSecurity::safeDelete('uploads/settings/' . $oldLogo);
            }
            $data['footer_logo'] = null;
        }

        if ($this->request->getPost('remove_favicon') == '1') {
            $oldFavicon = $this->request->getPost('old_favicon');
            if ($oldFavicon) {
                FileUploadSecurity::safeDelete('uploads/settings/' . $oldFavicon);
            }
            $data['favicon'] = null;
        }

        $model->update(1, $data);

        return redirect()->to('/admin/settings')->with('message', 'Settings updated successfully');
    }

    // Remove USP icon (AJAX)
    public function removeUspIcon()
    {
        $index = $this->request->getPost('index');
        $model = new SettingModel();

        $settings = $model->find(1);
        $iconField = "usp_icon$index";

        if ($settings && !empty($settings[$iconField])) {
            FileUploadSecurity::safeDelete('uploads/settings/usp/' . $settings[$iconField]);
            $model->update(1, [$iconField => null]);
            return $this->response->setJSON(['success' => true]);
        }

        return $this->response->setJSON(['success' => false]);
    }
}