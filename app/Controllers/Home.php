<?php

namespace App\Controllers;
use App\Models\BannerModel;
use App\Models\HomePageModel;
use App\Models\ProductModel;
use App\Models\ProductCategoryModel;
use App\Models\BlogModel;
use App\Models\CertificateModel;
use App\Models\TestimonialModel;
use App\Models\PrecisionSectionModel;
use App\Models\PrecisionTabModel;
use App\Models\PartnerModel;

class Home extends BaseController
{
    public function index(): string
    {
        $uri = service('uri');
        $slug = $uri->getTotalSegments() > 0 ? $uri->getSegment($uri->getTotalSegments()) : '';

        // Fetch meta data
        $metaModel = new \App\Models\Head_model();
        $meta = $metaModel->getMetaBySlug($slug);

        $precisionSectionModel = new PrecisionSectionModel();
        $precisionTabModel = new PrecisionTabModel();

        // Get active section
        $section = $precisionSectionModel->where('status', 1)->first();

        $tabs = [];
        if ($section) {
            // Get tabs with their points
            $tabs = $precisionTabModel
                ->select('tbl_precision_tabs.*')
                ->where('tbl_precision_tabs.section_id', $section['id'])
                ->where('tbl_precision_tabs.status', 1)
                ->orderBy('tbl_precision_tabs.order', 'ASC')
                ->findAll();

            // Get points for each tab
            $db = \Config\Database::connect();
            foreach ($tabs as &$tab) {
                $points = $db->query("SELECT * FROM tbl_precision_tab_points WHERE tab_id = ? ORDER BY `order` ASC", [$tab['id']])->getResultArray();
                $tab['points'] = $points;
            }
        }

        // Prepare all data
        $data = [
            // Meta data
            'meta_title' => $meta && !empty($meta['meta_title']) ? $meta['meta_title'] : 'Atoot Ply - Premium Plywood Manufacturer',
            'meta_desc' => $meta && !empty($meta['meta_desc']) ? $meta['meta_desc'] : 'Atoot Ply is a leading plywood manufacturer offering high-quality, durable plywood for residential and commercial applications.',
            'google_analytics' => $meta['google_analytics'] ?? '',
            'fb_pixel' => $meta['fb_pixel'] ?? '',
            'additional_script' => $meta['additional_script'] ?? '',

            // Banners
            'banners' => model(BannerModel::class)->where('status', '1')->orderBy('order', 'ASC')->findAll(),

            // Certificates
            'certificates' => model(CertificateModel::class)->where('status', 1)->orderBy('order', 'ASC')->findAll(),

            // Partners
            'partners' => model(PartnerModel::class)->where('status', 1)->orderBy('order', 'ASC')->findAll(),

            // Home Page Content
            'home' => model(HomePageModel::class)->first(),

            // Testimonials
            'testimonials' => model(TestimonialModel::class)->where('status', 1)->orderBy('order', 'ASC')->findAll(),

            // Blogs
            'blogs' => model(BlogModel::class)->where('status', 1)->orderBy('date_added', 'DESC')->limit(3)->findAll(),

            // Products
            'products' => model(ProductModel::class)->where('status', '1')->orderBy('order', 'ASC')->findAll(),

            // Product Categories
            'product_categories' => model(ProductCategoryModel::class)->where('status', '1')->orderBy('order', 'ASC')->findAll(),

            // Precision Section
            'precision_section' => $section,
            'precision_tabs' => $tabs,
        ];

        return view('templates/front_common/main_head', $data)
            . view('public/home/index', $data)
            . view('templates/front_common/main_footer');
    }

    public function getBodyPartProducts()
    {
        $id = $this->request->getPost('id');

        $model = model(ProductModel::class);
        $products = $model->getProductsByBodyPart($id);

        return $this->response->setJSON($products);
    }
}
