<main>
    <!-- Hero Section -->
    <section class="about-hero position-relative">
        <img src="<?= base_url('assets/front/img/pages/about-hero.jpg') ?>"
            class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover" alt="Blog Hero">
        <div class="position-absolute bottom-0 start-0 w-100 h-50 overlay-about"></div>
        <div
            class="position-relative z-1 d-flex align-items-center justify-content-center h-100 text-center text-white">
            <div class="container">
                <h1 class="display-5 fw-medium">
                    <?= isset($currentCategory) ? htmlspecialchars($currentCategory['name']) : 'Our Blogs' ?>
                </h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb text-white text-center justify-content-center">
                        <li class="breadcrumb-item"><a href="<?= base_url() ?>" class="text-white">Home</a></li>
                        <li class="breadcrumb-item"><a href="<?= base_url('blog') ?>" class="text-white">Blogs</a></li>
                        <?php if (isset($currentCategory)): ?>
                            <li class="breadcrumb-item active text-white" aria-current="page">
                                <?= htmlspecialchars($currentCategory['name']) ?>
                            </li>
                        <?php endif; ?>
                    </ol>
                </nav>
            </div>
        </div>
    </section>

    <!-- Blog List Section -->
    <section class="py-5 blog">
        <div class="container">
            <div class="row blog">
                <!-- Left Side - Blog List -->
                <div class="col-lg-8 productlist mb-3">
                    <?php if (!empty($blogs)): ?>
                        <?php foreach ($blogs as $blog):
                            $blogImage = !empty($blog['image']) && file_exists('uploads/blogs/' . $blog['image'])
                                ? base_url('uploads/blogs/' . $blog['image'])
                                : base_url('assets/front/img/pages/bloglist1.jpg');
                            ?>
                            <div class="position-relative productbox mb-3">
                                <img src="<?= $blogImage ?>" class="rounded-4 w-100 h-100 object-fit-cover"
                                    alt="<?= htmlspecialchars($blog['alt'] ?? $blog['name']) ?>">

                                <div class="position-absolute top-0 start-0 m-3 z-3">
                                    <div class="bg-white rounded-2 p-2 d-fl
                                    ex align-items-center mb-5 justify-content-center ">
                                        • <?= date('M d, Y', strtotime($blog['date_added'])) ?>
                                    </div>
                                </div>

                                <div
                                    class="p-4 position-absolute gradientbg rounded-4 w-100 h-75 bottom-0 start-0 d-flex align-items-end justify-content-between z-1 text-white">
                                    <div class="w-75 text-white text-start">
                                        <?php if (!empty($blog['category_name'])): ?>
                                            <div class="badge bg-warning text-dark mb-2 py-2">
                                                <?= htmlspecialchars($blog['category_name']) ?>
                                            </div>
                                        <?php endif; ?>
                                        <h2 class="section-title fw-light fs-2 text-white m-0">
                                            <?= htmlspecialchars($blog['name']) ?>
                                        </h2>
                                        <p class="fw-light m-0 ">
                                            <?= htmlspecialchars(substr(strip_tags($blog['brief']), 0, 120)) ?>...
                                        </p>
                                    </div>
                                    <a href="<?= base_url('blog/' . $blog['slug']) ?>" class="arrow ms-3">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center arrow-bg"
                                            style="width: 50px; height: 50px;">
                                            <i class="bi bi-arrow-up-right fs-5"></i>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>

                        <!-- Pagination -->
                        <?php if (isset($pager) && $pager->getPageCount() > 1): ?>
                            <div class="d-flex justify-content-center mt-4">
                                <?= $pager->links('default', 'blog_pagination') ?>
                            </div>
                        <?php endif; ?>

                    <?php else: ?>
                        <div class="text-center py-5">
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle"></i>
                                No blogs found. Check back soon for updates!
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Right Side - Sidebar -->
                <div class="col-lg-4">
                    <!-- Categories Widget -->
                    <div class="category-card card-bg rounded-4 p-4 mb-4">
                        <h2 class="section-title mb-3 fs-3">Categories</h2>
                        <ul class="category-list list-unstyled m-0">
                            <?php if (!empty($categories)): ?>
                                <?php foreach ($categories as $cat): ?>
                                    <li>
                                        <a href="<?= base_url('blog/category/' . $cat['slug']) ?>">
                                            <span class="arrow">→ &nbsp;<?= htmlspecialchars($cat['name']) ?></span>
                                            <span class="count">(<?= $cat['blog_count'] ?? 0 ?>)</span>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <li>No categories available</li>
                            <?php endif; ?>
                        </ul>
                    </div>

                    <!-- Recent Blogs Widget -->
                    <div class="recent-blogs card-bg rounded-4 p-4">
                        <h2 class="section-title mb-4 fs-3">Recent Blogs</h2>
                        <?php if (!empty($recentBlogs)): ?>
                            <?php foreach ($recentBlogs as $recent):
                                $recentImage = !empty($recent['image']) && file_exists('uploads/blogs/' . $recent['image'])
                                    ? base_url('uploads/blogs/' . $recent['image'])
                                    : base_url('assets/front/img/pages/blogside1.jpg');
                                ?>
                                <div class="blog-item d-flex align-items-start gap-3 mb-3">
                                    <div class="blog-img rounded-4 ">
                                        <img src="<?= $recentImage ?>" alt="<?= htmlspecialchars($recent['name']) ?>">
                                    </div>
                                    <div class="blog-content">
                                        <p class="blog-date mb-1">
                                            <?= date('M d, Y', strtotime($recent['date_added'])) ?>
                                        </p>
                                        <h6 class="blog-title m-0">
                                            <a href="<?= base_url('blog/' . $recent['slug']) ?>"
                                                class="text-dark text-decoration-none">
                                                <?= htmlspecialchars(substr($recent['name'], 0, 50)) ?>...
                                            </a>
                                        </h6>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-muted">No recent blogs</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Load More Button (if not using pagination) -->
            <?php if (isset($blogs) && count($blogs) >= 6 && !isset($pager)): ?>
                <div class="justify-content-center mx-auto align-items-center text-center my-md-3">
                    <button class="btn g-btn blog-btn mt-3 d-inline-flex align-items-center gap-0" id="loadMoreBtn">
                        Load More
                        <span class="d-flex justify-content-center align-items-center spinner-icon">
                            <i class="bi bi-arrow-clockwise"></i>
                        </span>
                    </button>
                </div>
            <?php endif; ?>
        </div>
    </section>