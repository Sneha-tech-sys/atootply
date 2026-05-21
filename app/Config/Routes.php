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
use App\Controllers\Admin\Certificates;
use App\Controllers\Admin\ProductCategories;
use App\Controllers\Admin\Products;
use App\Controllers\Admin\ProductFaqs;
use App\Controllers\Admin\Testimonials;
use App\Controllers\Admin\BlogCategories;
use App\Controllers\Admin\Blogs;
use App\Controllers\Admin\Settings;
use App\Controllers\Admin\Precision;

// Admin routes
$routes->get('admin/login', [Auth::class, 'index']);
$routes->get('admin/logout', [Auth::class, 'logout']);
$routes->post('admin/validate', [Auth::class, 'validate_credentials']);
$routes->get('admin/dashboard', [Dashboard::class, 'index']);

$routes->get('admin/head', [Head::class, 'index']);
$routes->get('admin/head/add', [Head::class, 'new']);
$routes->post('admin/head', [Head::class, 'create']);
$routes->get('admin/head/(:segment)', [Head::class, 'edit']);
$routes->post('admin/head-ed', [Head::class, 'update']);

$routes->get('admin/banners', [Banners::class, 'index']);
$routes->get('admin/banners/form/(:any)', [Banners::class, 'form/$1']);
$routes->get('admin/banners/form', [Banners::class, 'form']);
$routes->post('admin/banners/save', [Banners::class, 'save']);
$routes->get('admin/banners/delete/(:num)', [Banners::class, 'delete/$1']);

$routes->get('admin/homepage', [HomePage::class, 'index']);
$routes->post('admin/homepage/save', [HomePage::class, 'save']);

$routes->get('admin/aboutpage', [AboutPage::class, 'index']);
$routes->post('admin/aboutpage/save', [AboutPage::class, 'save']);
$routes->post('admin/aboutpage/removeFounderImage', [AboutPage::class, 'removeFounderImage']);

$routes->get('admin/certificates', [Certificates::class, 'index']);
$routes->get('admin/certificates/form/(:any)', [Certificates::class, 'form/$1']);
$routes->get('admin/certificates/form', [Certificates::class, 'form']);
$routes->post('admin/certificates/save', [Certificates::class, 'save']);
$routes->get('admin/certificates/delete/(:num)', [Certificates::class, 'delete/$1']);
$routes->post('admin/certificates/toggleStatus', [Certificates::class, 'toggleStatus']);
$routes->post('admin/certificates/updateOrder', [Certificates::class, 'updateOrder']);

$routes->get('admin/product-categories', [ProductCategories::class, 'index']);
$routes->get('admin/product-categories/form/(:any)', [ProductCategories::class, 'form/$1']);
$routes->get('admin/product-categories/form', [ProductCategories::class, 'form']);
$routes->post('admin/product-categories/save', [ProductCategories::class, 'save']);
$routes->get('admin/product-categories/delete/(:num)', [ProductCategories::class, 'delete/$1']);
$routes->post('admin/product-categories/toggleStatus', [ProductCategories::class, 'toggleStatus']);
$routes->post('admin/product-categories/updateOrder', [ProductCategories::class, 'updateOrder']);
$routes->post('admin/product-categories/checkSlug', [ProductCategories::class, 'checkSlug']);
$routes->post('admin/product-categories/generateSlugAjax', [ProductCategories::class, 'generateSlugAjax']);

// Products
$routes->get('admin/products', [Products::class, 'index']);
$routes->get('admin/products/form/(:any)', [Products::class, 'form/$1']);
$routes->get('admin/products/form', [Products::class, 'form']);
$routes->post('admin/products/save', [Products::class, 'save']);
$routes->get('admin/products/delete/(:num)', [Products::class, 'delete/$1']);
$routes->post('admin/products/toggleStatus', [Products::class, 'toggleStatus']);
$routes->post('admin/products/updateOrder', [Products::class, 'updateOrder']);
$routes->post('admin/products/removeImage', [Products::class, 'removeImage']);
$routes->post('admin/products/generateSlug', [Products::class, 'generateSlug']);

// Product FAQs
$routes->get('admin/product-faqs', [ProductFaqs::class, 'index']);
$routes->get('admin/product-faqs/form/(:any)', [ProductFaqs::class, 'form/$1']);
$routes->get('admin/product-faqs/form', [ProductFaqs::class, 'form']);
$routes->post('admin/product-faqs/save', [ProductFaqs::class, 'save']);
$routes->get('admin/product-faqs/delete/(:num)', [ProductFaqs::class, 'delete/$1']);
$routes->post('admin/product-faqs/toggleStatus', [ProductFaqs::class, 'toggleStatus']);
$routes->post('admin/product-faqs/updateOrder', [ProductFaqs::class, 'updateOrder']);

// Testimonials
$routes->get('admin/testimonials', [Testimonials::class, 'index']);
$routes->get('admin/testimonials/form/(:any)', [Testimonials::class, 'form/$1']);
$routes->get('admin/testimonials/form', [Testimonials::class, 'form']);
$routes->post('admin/testimonials/save', [Testimonials::class, 'save']);
$routes->get('admin/testimonials/delete/(:num)', [Testimonials::class, 'delete/$1']);
$routes->post('admin/testimonials/toggleStatus', [Testimonials::class, 'toggleStatus']);
$routes->post('admin/testimonials/updateOrder', [Testimonials::class, 'updateOrder']);
$routes->post('admin/testimonials/getTestimonial', [Testimonials::class, 'getTestimonial']);

// Blog Categories
$routes->get('admin/blog-categories', [BlogCategories::class, 'index']);
$routes->get('admin/blog-categories/form/(:any)', [BlogCategories::class, 'form/$1']);
$routes->get('admin/blog-categories/form', [BlogCategories::class, 'form']);
$routes->post('admin/blog-categories/save', [BlogCategories::class, 'save']);
$routes->get('admin/blog-categories/delete/(:num)', [BlogCategories::class, 'delete/$1']);
$routes->post('admin/blog-categories/toggleStatus', [BlogCategories::class, 'toggleStatus']);
$routes->post('admin/blog-categories/updateOrder', [BlogCategories::class, 'updateOrder']);
$routes->post('admin/blog-categories/generateSlug', [BlogCategories::class, 'generateSlug']);

// Blogs
$routes->get('admin/blogs', [Blogs::class, 'index']);
$routes->get('admin/blogs/form/(:any)', [Blogs::class, 'form/$1']);
$routes->get('admin/blogs/form', [Blogs::class, 'form']);
$routes->post('admin/blogs/save', [Blogs::class, 'save']);
$routes->get('admin/blogs/delete/(:num)', [Blogs::class, 'delete/$1']);
$routes->post('admin/blogs/toggleStatus', [Blogs::class, 'toggleStatus']);
$routes->post('admin/blogs/updateOrder', [Blogs::class, 'updateOrder']);
$routes->post('admin/blogs/generateSlug', [Blogs::class, 'generateSlug']);

$routes->get('admin/settings', [Settings::class, 'index']);
$routes->post('admin/settings/save', [Settings::class, 'save']);
$routes->post('admin/settings/removeLogo', [Settings::class, 'removeLogo']);

$routes->get('admin/precision', [Precision::class, 'index']);
$routes->post('admin/precision/update-section', [Precision::class, 'updateSection']);

// Tab routes
$routes->get('admin/precision/add-tab', [Precision::class, 'addTab']);
$routes->post('admin/precision/save-tab', [Precision::class, 'saveTab']);
$routes->get('admin/precision/edit-tab/(:num)', [Precision::class, 'editTab/$1']);
$routes->post('admin/precision/update-tab/(:num)', [Precision::class, 'updateTab/$1']);
$routes->get('admin/precision/delete-tab/(:num)', [Precision::class, 'deleteTab/$1']);

// Point routes
$routes->get('admin/precision/add-point/(:num)', [Precision::class, 'addPoint/$1']);
$routes->post('admin/precision/save-point', [Precision::class, 'savePoint']);
$routes->get('admin/precision/edit-point/(:num)', [Precision::class, 'editPoint/$1']);
$routes->post('admin/precision/update-point/(:num)', [Precision::class, 'updatePoint/$1']);
$routes->get('admin/precision/delete-point/(:num)', [Precision::class, 'deletePoint/$1']);

$routes->post('admin/precision/update-order', [Precision::class, 'updateOrder']);