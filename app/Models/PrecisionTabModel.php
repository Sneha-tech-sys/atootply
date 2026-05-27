<?php

namespace App\Models;

use CodeIgniter\Model;

class PrecisionTabModel extends Model
{
    protected $table = 'tbl_precision_tabs';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'section_id',
        'section_title',
        'tab_name',
        'tab_slug',
        'description',
        'button_text',
        'button_link',
        'image',
        'image_alt',
        'order',
        'status'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getTabsWithPoints($section_id)
    {
        $db = \Config\Database::connect();

        $tabs = $this->where('section_id', $section_id)
            ->where('status', 1)
            ->orderBy('order', 'ASC')
            ->findAll();

        foreach ($tabs as &$tab) {
            $points = $db->table('tbl_precision_tab_points')
                ->where('tab_id', $tab['id'])
                ->orderBy('order', 'ASC')
                ->get()
                ->getResultArray();
            $tab['points'] = $points;
        }

        return $tabs;
    }
}