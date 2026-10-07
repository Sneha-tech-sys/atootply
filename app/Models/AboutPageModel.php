<?php
namespace App\Models;

use CodeIgniter\Model;

class AboutPageModel extends Model
{
    protected $table = 'tbl_about_page';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'title',
        'description1',
        'image1',
        'description2',
        'image2',
        'excellence',
        'founder_title',
        'founder_message',
        'founders',
        'image',
        'destination',
        'why_choose_title',
        'why_choose_subtitle',
        'cards_title_1',
        'cards_brief_1',
        'cards_title_2',
        'cards_brief_2',
        'cards_title_3',
        'cards_brief_3',
        'cards_title_4',
        'cards_brief_4',
        'craft_title',
        'craft_desc',
        'craft_image',
        'craft_features'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'date_added';
    protected $updatedField = 'date_edit';

    // Ensure record exists
    public function getAboutData()
    {
        $data = $this->find(1);

        if (!$data) {
            // Insert default record
            $defaultData = [
                'id' => 1,
                'title' => 'About Atootply',
                'description1' => 'Enter your first description here...',
                'description2' => 'Enter your second description here...',
                'founder_title' => 'Message from Founder',
                'founder_message' => 'Write founder message here...',
                'why_choose_title' => 'Why Choose Us',
                'why_choose_subtitle' => 'What makes us different',
                'destination' => 'Our Destination',
                'cards_title_1' => 'Quality Products',
                'cards_title_2' => 'Best Service',
                'cards_title_3' => 'Expert Team',
                'cards_title_4' => 'Customer Satisfaction',
                'founders' => '[]',
                'craft_features' => '[]'
            ];
            $this->insert($defaultData);
            $data = $this->find(1);
        }

        // Decode JSON founders
        if ($data && isset($data['founders']) && is_string($data['founders'])) {
            $data['founders'] = json_decode($data['founders'], true) ?: [];
        }

        // Decode JSON craft_features
        if ($data && isset($data['craft_features']) && is_string($data['craft_features'])) {
            $data['craft_features'] = json_decode($data['craft_features'], true) ?: [];
        }

        return $data;
    }
}