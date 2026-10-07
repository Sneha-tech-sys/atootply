<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->set404Override(function () {
    return view('templates/front_common/main_head')
        . view('public/pages/404')
        . view('templates/front_common/main_footer');
});

$routes->get('/', 'Home::index');
$routes->get('about', 'F_Pages::about');

$routes->get('products', 'F_Product::product');
$routes->get('product/(:segment)/(:segment)', 'F_Product::product_view/$1/$2');

$routes->get('blog', 'F_Blog::blog');
$routes->get('blog/(:segment)', 'F_Blog::blog_view/$1');
$routes->get('blog/category/(:segment)', 'F_Blog::category/$1');

$routes->get('contact', 'F_Pages::contact');
$routes->get('term-condition', 'F_Pages::term_condition');
$routes->get('refund-policy', 'F_Pages::refund_policy');
$routes->get('privacy-policy', 'F_Pages::privacy_policy');

$routes->post('contact/save', 'EnquiryController::ContactEnquiry');
$routes->post('contact/quick', 'EnquiryController::quickEnquiry');
$routes->post('product/enquiry', 'EnquiryController::productEnquiry');
$routes->get('thankyou', 'EnquiryController::thankyou');
// Admin Controllers
use App\Controllers\Admin\Head;
use App\Controllers\Admin\Auth;
use App\Controllers\Admin\Dashboard;
use App\Controllers\Admin\Banners;
use App\Controllers\Admin\HomePage;
use App\Controllers\Admin\AboutPage;
use App\Controllers\Admin\Partners;
use App\Controllers\Admin\Certificates;
use App\Controllers\Admin\ProductCategories;
use App\Controllers\Admin\Products;
use App\Controllers\Admin\ProductFaqs;
use App\Controllers\Admin\Testimonials;
use App\Controllers\Admin\BlogCategories;
use App\Controllers\Admin\Blogs;
use App\Controllers\Admin\Settings;
use App\Controllers\Admin\Precision;

// Public Admin Auth Routes
$routes->get('admin/login', [Auth::class, 'index']);
$routes->get('admin/logout', [Auth::class, 'logout']);
$routes->post('admin/validate', [Auth::class, 'validate_credentials']);

// Protected Admin Routes Group (Guarded by adminAuth filter)
$routes->group('admin', ['filter' => 'adminAuth'], static function ($routes) {
    // Root & Dashboard
    $routes->get('/', [Dashboard::class, 'index']);
    $routes->get('dashboard', [Dashboard::class, 'index']);

    // Enquiries & Applications
    $routes->get('contact-enquiries', [Dashboard::class, 'contact']);
    $routes->get('career-enquiries', [Dashboard::class, 'career']);
    $routes->get('ratings-feedback', [Dashboard::class, 'ratings']);
    $routes->get('news-letter', [Dashboard::class, 'newsletter']);
    $routes->get('update-rating-status/(:num)/(:num)', [Dashboard::class, 'updateRatingStatus/$1/$2']);
    $routes->get('update-career-status/(:num)/(:num)', [Dashboard::class, 'updateCareerStatus/$1/$2']);
    $routes->get('enquiry/delete/(:segment)/(:num)', [Dashboard::class, 'delete/$1/$2']);

    // Head / SEO
    $routes->get('head', [Head::class, 'index']);
    $routes->get('head/add', [Head::class, 'new']);
    $routes->post('head', [Head::class, 'create']);
    $routes->get('head/(:segment)', [Head::class, 'edit']);
    $routes->post('head-ed', [Head::class, 'update']);

    // Banners
    $routes->get('banners', [Banners::class, 'index']);
    $routes->get('banners/form/(:any)', [Banners::class, 'form']);
    $routes->get('banners/form', [Banners::class, 'form']);
    $routes->post('banners/save', [Banners::class, 'save']);
    $routes->get('banners/delete/(:num)', [Banners::class, 'delete']);

    // Home Page
    $routes->get('homepage', [HomePage::class, 'index']);
    $routes->get('home-page', [HomePage::class, 'index']);
    $routes->post('homepage/save', [HomePage::class, 'save']);
    $routes->post('home-page/save', [HomePage::class, 'save']);

    // About Page
    $routes->get('aboutpage', [AboutPage::class, 'index']);
    $routes->get('about-page', [AboutPage::class, 'index']);
    $routes->post('aboutpage/save', [AboutPage::class, 'save']);
    $routes->post('about-page/save', [AboutPage::class, 'save']);
    $routes->post('aboutpage/removeFounderImage', [AboutPage::class, 'removeFounderImage']);

    // Partners
    $routes->get('partners', [Partners::class, 'index']);
    $routes->get('partners/form/(:any)', [Partners::class, 'form']);
    $routes->get('partners/form', [Partners::class, 'form']);
    $routes->post('partners/save', [Partners::class, 'save']);
    $routes->get('partners/delete/(:num)', [Partners::class, 'delete']);
    $routes->post('partners/toggleStatus', [Partners::class, 'toggleStatus']);
    $routes->post('partners/updateOrder', [Partners::class, 'updateOrder']);

    // Certificates
    $routes->get('certificates', [Certificates::class, 'index']);
    $routes->get('certificates/form/(:any)', [Certificates::class, 'form']);
    $routes->get('certificates/form', [Certificates::class, 'form']);
    $routes->post('certificates/save', [Certificates::class, 'save']);
    $routes->get('certificates/delete/(:num)', [Certificates::class, 'delete']);
    $routes->post('certificates/toggleStatus', [Certificates::class, 'toggleStatus']);
    $routes->post('certificates/updateOrder', [Certificates::class, 'updateOrder']);

    // Product Categories
    $routes->get('product-categories', [ProductCategories::class, 'index']);
    $routes->get('product-categories/form/(:any)', [ProductCategories::class, 'form']);
    $routes->get('product-categories/form', [ProductCategories::class, 'form']);
    $routes->post('product-categories/save', [ProductCategories::class, 'save']);
    $routes->get('product-categories/delete/(:num)', [ProductCategories::class, 'delete']);
    $routes->post('product-categories/toggleStatus', [ProductCategories::class, 'toggleStatus']);
    $routes->post('product-categories/updateOrder', [ProductCategories::class, 'updateOrder']);
    $routes->post('product-categories/checkSlug', [ProductCategories::class, 'checkSlug']);
    $routes->post('product-categories/generateSlugAjax', [ProductCategories::class, 'generateSlugAjax']);

    // Products
    $routes->get('products', [Products::class, 'index']);
    $routes->get('products/form/(:any)', [Products::class, 'form']);
    $routes->get('products/form', [Products::class, 'form']);
    $routes->post('products/save', [Products::class, 'save']);
    $routes->get('products/delete/(:num)', [Products::class, 'delete']);
    $routes->post('products/toggleStatus', [Products::class, 'toggleStatus']);
    $routes->post('products/updateOrder', [Products::class, 'updateOrder']);
    $routes->post('products/removeImage', [Products::class, 'removeImage']);
    $routes->post('products/generateSlug', [Products::class, 'generateSlug']);

    // Product FAQs
    $routes->get('product-faqs', [ProductFaqs::class, 'index']);
    $routes->get('product-faqs/form/(:any)', [ProductFaqs::class, 'form']);
    $routes->get('product-faqs/form', [ProductFaqs::class, 'form']);
    $routes->post('product-faqs/save', [ProductFaqs::class, 'save']);
    $routes->get('product-faqs/delete/(:num)', [ProductFaqs::class, 'delete']);
    $routes->post('product-faqs/toggleStatus', [ProductFaqs::class, 'toggleStatus']);
    $routes->post('product-faqs/updateOrder', [ProductFaqs::class, 'updateOrder']);

    // Testimonials
    $routes->get('testimonials', [Testimonials::class, 'index']);
    $routes->get('testimonials/form/(:any)', [Testimonials::class, 'form']);
    $routes->get('testimonials/form', [Testimonials::class, 'form']);
    $routes->post('testimonials/save', [Testimonials::class, 'save']);
    $routes->get('testimonials/delete/(:num)', [Testimonials::class, 'delete']);
    $routes->post('testimonials/toggleStatus', [Testimonials::class, 'toggleStatus']);
    $routes->post('testimonials/updateOrder', [Testimonials::class, 'updateOrder']);
    $routes->post('testimonials/getTestimonial', [Testimonials::class, 'getTestimonial']);

    // Blog Categories
    $routes->get('blog-categories', [BlogCategories::class, 'index']);
    $routes->get('blog-categories/form/(:any)', [BlogCategories::class, 'form']);
    $routes->get('blog-categories/form', [BlogCategories::class, 'form']);
    $routes->post('blog-categories/save', [BlogCategories::class, 'save']);
    $routes->get('blog-categories/delete/(:num)', [BlogCategories::class, 'delete']);
    $routes->post('blog-categories/toggleStatus', [BlogCategories::class, 'toggleStatus']);
    $routes->post('blog-categories/updateOrder', [BlogCategories::class, 'updateOrder']);
    $routes->post('blog-categories/generateSlug', [BlogCategories::class, 'generateSlug']);

    // Blogs
    $routes->get('blogs', [Blogs::class, 'index']);
    $routes->get('blogs/form/(:any)', [Blogs::class, 'form']);
    $routes->get('blogs/form', [Blogs::class, 'form']);
    $routes->post('blogs/save', [Blogs::class, 'save']);
    $routes->get('blogs/delete/(:num)', [Blogs::class, 'delete']);
    $routes->post('blogs/toggleStatus', [Blogs::class, 'toggleStatus']);
    $routes->post('blogs/updateOrder', [Blogs::class, 'updateOrder']);
    $routes->post('blogs/generateSlug', [Blogs::class, 'generateSlug']);

    // Settings
    $routes->get('settings', [Settings::class, 'index']);
    $routes->post('settings/save', [Settings::class, 'save']);
    $routes->post('settings/removeLogo', [Settings::class, 'removeLogo']);

    // Precision Section
    $routes->get('precision', [Precision::class, 'index']);
    $routes->post('precision/update-section', [Precision::class, 'updateSection']);
    $routes->get('precision/add-tab', [Precision::class, 'addTab']);
    $routes->post('precision/save-tab', [Precision::class, 'saveTab']);
    $routes->get('precision/edit-tab/(:num)', [Precision::class, 'editTab']);
    $routes->post('precision/update-tab/(:num)', [Precision::class, 'updateTab']);
    $routes->get('precision/delete-tab/(:num)', [Precision::class, 'deleteTab']);
    $routes->get('precision/add-point/(:num)', [Precision::class, 'addPoint']);
    $routes->post('precision/save-point', [Precision::class, 'savePoint']);
    $routes->get('precision/edit-point/(:num)', [Precision::class, 'editPoint']);
    $routes->post('precision/update-point/(:num)', [Precision::class, 'updatePoint']);
    $routes->get('precision/delete-point/(:num)', [Precision::class, 'deletePoint']);
    $routes->post('precision/update-order', [Precision::class, 'updateOrder']);
});