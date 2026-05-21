<?php
namespace App\Models;

use CodeIgniter\Model;

class BannerModel extends Model
{
    protected $table = 'tbl_banners';
    protected $primaryKey = 'id';
    protected $allowedFields = ['title', 'tag', 'tag_image', 'banner', 'alt', 'btn_link', 'btn_txt', 'status', 'order'];
    protected $useTimestamps = true;
    protected $createdField = 'date_added';
    protected $updatedField = 'date_edit';
}