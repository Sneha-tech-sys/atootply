<?php
namespace App\Models;

use CodeIgniter\Model;

class SettingModel extends Model
{
    protected $table = 'tbl_setting';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'header_logo',
        'footer_logo',
        'favicon',
        'tikkers',
        'footer_text',
        'policy_text',
        'terms_text',
        'return_text',
        'contact_numbers',
        'contact_address',
        'contact_emails',
        'contact_hours',
        'social_links',
        'loc_name_a',
        'loc_address_a',
        'loc_map_a',
        'loc_name_b',
        'loc_address_b',
        'loc_map_b',
        'usp_icon1',
        'usp_name1',
        'usp_subname1',
        'usp_icon2',
        'usp_name2',
        'usp_subname2',
        'usp_icon3',
        'usp_name3',
        'usp_subname3',
        'usp_icon4',
        'usp_name4',
        'usp_subname4'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'date_added';
    protected $updatedField = 'date_edit';

    // Get settings (single record)
    public function getSettings()
    {
        $data = $this->find(1);

        if (!$data) {
            // Insert default settings
            $defaultData = [
                'id' => 1,
                'contact_numbers' => json_encode([]),
                'contact_emails' => json_encode([]),
                'social_links' => json_encode([]),
                'tikkers' => json_encode([])
            ];
            $this->insert($defaultData);
            $data = $this->find(1);
        }

        // Decode JSON fields
        if ($data) {
            $data['tikkers'] = json_decode($data['tikkers'], true);
            $data['contact_numbers'] = json_decode($data['contact_numbers'], true);
            $data['contact_emails'] = json_decode($data['contact_emails'], true);
            $data['social_links'] = json_decode($data['social_links'], true);

            if (!is_array($data['tikkers']))
                $data['tikkers'] = [];
            if (!is_array($data['contact_numbers']))
                $data['contact_numbers'] = [];
            if (!is_array($data['contact_emails']))
                $data['contact_emails'] = [];
            if (!is_array($data['social_links']))
                $data['social_links'] = [];
        }

        return $data;
    }

    // Get USP items for frontend
    public function getUspItems()
    {
        $settings = $this->getSettings();
        $uspItems = [];
        for ($i = 1; $i <= 4; $i++) {
            if (!empty($settings["usp_icon$i"]) || !empty($settings["usp_name$i"])) {
                $uspItems[] = [
                    'icon' => $settings["usp_icon$i"] ?? '',
                    'name' => $settings["usp_name$i"] ?? '',
                    'subname' => $settings["usp_subname$i"] ?? ''
                ];
            }
        }
        return $uspItems;
    }

    // Get social links for frontend
    public function getSocialLinks()
    {
        $settings = $this->getSettings();
        return $settings['social_links'] ?? [];
    }

    // Get contact info for frontend
    public function getContactInfo()
    {
        $settings = $this->getSettings();
        return [
            'numbers' => $settings['contact_numbers'] ?? [],
            'emails' => $settings['contact_emails'] ?? [],
            'address' => $settings['contact_address'] ?? '',
            'hours' => $settings['contact_hours'] ?? ''
        ];
    }
}