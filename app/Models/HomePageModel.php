<?php
namespace App\Models;

use CodeIgniter\Model;

class HomePageModel extends Model
{
    protected $table = 'tbl_home_page';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'about_title',
        'about_brief',
        'about_image',
        'about_btn_txt',
        'about_btn_link',
        'excellence_title',
        'excellence_number',
        'skilled_title',
        'skilled_number',
        'dealer_title',
        'dealer_number',
        'quality_title',
        'quality_brief',
        'quality_cards',
        'cards_title_1',
        'cards_brief_1',
        'cards_title_2',
        'cards_brief_2',
        'cards_title_3',
        'cards_brief_3',
        'cards_title_4',
        'cards_brief_4',
        'cards_title_5',
        'cards_brief_5',
        'product_category_title',
        'product_category_brief',
        'cta_banner_1',
        'cta_title_1',
        'cta_brief_1',
        'cta_link_1',
        'video_file',
        'cta_banner_2',
        'cta_title_2',
        'cta_brief_2',
        'cta_link_2'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'date_added';
    protected $updatedField = 'date_edit';

    // Get single record (home page)
    public function getHomeData()
    {
        $data = $this->find(1);
        if (!$data) {
            // Insert default empty record if not exists
            $this->insert(['id' => 1]);
            $data = $this->find(1);
        }
        return $data;
    }
}