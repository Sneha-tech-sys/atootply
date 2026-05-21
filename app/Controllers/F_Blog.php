<?php

namespace App\Controllers;

use App\Models\BlogCategoryModel;
use App\Models\BlogModel;

class F_Blog extends BaseController
{
    public function blog()
    {
        $blogModel = new BlogModel();
        $categoryModel = new BlogCategoryModel();

        // Pagination
        $page = $this->request->getVar('page') ?? 1;
        $perPage = 6;

        // Get all blogs with category
        $blogs = $blogModel->select('tbl_blogs.*, tbl_blogs_category.name as category_name')
            ->join('tbl_blogs_category', 'tbl_blogs_category.id = tbl_blogs.cat_id', 'left')
            ->where('tbl_blogs.status', 1)
            ->orderBy('tbl_blogs.date_added', 'DESC')
            ->paginate($perPage, 'default', $page);

        // Get categories with blog count
        $categories = $categoryModel->select('tbl_blogs_category.*, COUNT(tbl_blogs.id) as blog_count')
            ->join('tbl_blogs', 'tbl_blogs.cat_id = tbl_blogs_category.id', 'left')
            ->where('tbl_blogs_category.status', 1)
            ->groupBy('tbl_blogs_category.id')
            ->orderBy('tbl_blogs_category.order', 'ASC')
            ->findAll();

        // Get recent blogs (limit 5)
        $recentBlogs = $blogModel->select('id, name, slug, image, alt, date_added')
            ->where('status', 1)
            ->orderBy('date_added', 'DESC')
            ->limit(5)
            ->findAll();

        // Get meta data
        $uri = service('uri');
        $slug = $uri->getTotalSegments() > 0 ? $uri->getSegment($uri->getTotalSegments()) : '';

        $metaModel = new \App\Models\Head_model();
        $meta = $metaModel->getMetaBySlug($slug);

        $data = [
            'blogs' => $blogs,
            'categories' => $categories,
            'recentBlogs' => $recentBlogs,
            'pager' => $blogModel->pager,
            'meta_title' => $meta && !empty($meta['meta_title']) ? $meta['meta_title'] : 'Our Blogs - Latest Updates',
            'meta_desc' => $meta && !empty($meta['meta_desc']) ? $meta['meta_desc'] : 'Read our latest blogs about plywood, interior design tips, and industry updates.',
            'google_analytics' => $meta['google_analytics'] ?? '',
            'fb_pixel' => $meta['fb_pixel'] ?? '',
            'additional_script' => $meta['additional_script'] ?? ''
        ];

        return view('templates/front_common/main_head', $data)
            . view('public/blog/blog', $data)
            . view('templates/front_common/main_footer');
    }

    public function category($slug)
    {
        $blogModel = new BlogModel();
        $categoryModel = new BlogCategoryModel();

        // Get category by slug
        $category = $categoryModel->where('slug', $slug)->where('status', 1)->first();

        if (!$category) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Pagination
        $page = $this->request->getVar('page') ?? 1;
        $perPage = 6;

        // Get blogs by category
        $blogs = $blogModel->select('tbl_blogs.*, tbl_blogs_category.name as category_name')
            ->join('tbl_blogs_category', 'tbl_blogs_category.id = tbl_blogs.cat_id', 'left')
            ->where('tbl_blogs.status', 1)
            ->where('tbl_blogs.cat_id', $category['id'])
            ->orderBy('tbl_blogs.date_added', 'DESC')
            ->paginate($perPage, 'default', $page);

        // Get all categories with count
        $categories = $categoryModel->select('tbl_blogs_category.*, COUNT(tbl_blogs.id) as blog_count')
            ->join('tbl_blogs', 'tbl_blogs.cat_id = tbl_blogs_category.id', 'left')
            ->where('tbl_blogs_category.status', 1)
            ->groupBy('tbl_blogs_category.id')
            ->orderBy('tbl_blogs_category.order', 'ASC')
            ->findAll();

        // Get recent blogs
        $recentBlogs = $blogModel->select('id, name, slug, image, alt, date_added')
            ->where('status', 1)
            ->orderBy('date_added', 'DESC')
            ->limit(5)
            ->findAll();

        $data = [
            'blogs' => $blogs,
            'categories' => $categories,
            'recentBlogs' => $recentBlogs,
            'currentCategory' => $category,
            'pager' => $blogModel->pager,
            'meta_title' => $category['name'] . ' - Blog Posts',
            'meta_desc' => 'Read our latest blogs about ' . $category['name'] . ' - premium quality plywood products.',
        ];

        return view('templates/front_common/main_head', $data)
            . view('public/blog/blog', $data)
            . view('templates/front_common/main_footer');
    }

    public function blog_view($slug = NULL)
    {
        if ($slug == NULL) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $blogModel = new BlogModel();
        $categoryModel = new BlogCategoryModel();

        // Get blog details with category
        $blog = $blogModel->select('tbl_blogs.*, tbl_blogs_category.name as category_name, tbl_blogs_category.slug as category_slug')
            ->join('tbl_blogs_category', 'tbl_blogs_category.id = tbl_blogs.cat_id', 'left')
            ->where('tbl_blogs.slug', $slug)
            ->where('tbl_blogs.status', 1)
            ->first();

        if (!$blog) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Get all categories with blog count for sidebar
        $categories = $categoryModel->select('tbl_blogs_category.*, COUNT(tbl_blogs.id) as blog_count')
            ->join('tbl_blogs', 'tbl_blogs.cat_id = tbl_blogs_category.id', 'left')
            ->where('tbl_blogs_category.status', 1)
            ->groupBy('tbl_blogs_category.id')
            ->orderBy('tbl_blogs_category.order', 'ASC')
            ->findAll();

        // Get recent blogs (limit 5)
        $recentBlogs = $blogModel->select('id, name, slug, image, alt, date_added')
            ->where('status', 1)
            ->where('id !=', $blog['id'])
            ->orderBy('date_added', 'DESC')
            ->limit(5)
            ->findAll();

        // Get related blogs (same category)
        $relatedBlogs = $blogModel->select('id, name, slug, image, alt, date_added')
            ->where('status', 1)
            ->where('cat_id', $blog['cat_id'])
            ->where('id !=', $blog['id'])
            ->orderBy('date_added', 'DESC')
            ->limit(3)
            ->findAll();

        // Get meta data
        $metaModel = new \App\Models\Head_model();
        $meta = $metaModel->getMetaBySlug($slug);

        $data = [
            'blog' => $blog,
            'categories' => $categories,
            'recentBlogs' => $recentBlogs,
            'relatedBlogs' => $relatedBlogs,
            'meta_title' => !empty($blog['meta_title']) ? $blog['meta_title'] : $blog['name'],
            'meta_desc' => !empty($blog['meta_descriptions']) ? $blog['meta_descriptions'] : substr(strip_tags($blog['brief']), 0, 160),
            'google_analytics' => $meta['google_analytics'] ?? '',
            'fb_pixel' => $meta['fb_pixel'] ?? '',
            'additional_script' => $meta['additional_script'] ?? ''
        ];

        return view('templates/front_common/main_head', $data)
            . view('public/blog/blog-view', $data)
            . view('templates/front_common/main_footer');
    }

}