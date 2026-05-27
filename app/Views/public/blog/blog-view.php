<main>
    <section class="py-5 blog-details">
        <div class="container">
            <div class="row blog">
                <!-- Left Side - Blog Content -->
                <div class="col-lg-8 col-md-12 productlist">
                    <h2 class="section-title mb-3 text-start fs-1 w-75">
                        <?= htmlspecialchars($blog['name']) ?>
                    </h2>

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3 ">
                        <div class="d-flex align-items-center gap-3 flex-wrap">
                            <span class="bg-bedge p-2 px-3 rounded-pill text-dark">
                                • <?= date('F d, Y', strtotime($blog['date_added'])) ?>
                            </span>
                            <?php if (!empty($blog['category_name'])): ?>
                                <span class="text-dark">
                                    • <?= htmlspecialchars($blog['category_name']) ?>
                                </span>
                            <?php endif; ?>
                        </div>

                        <!-- Share Blog Section -->
                        <div class="d-flex align-items-center gap-2 social-icon">
                            <span class="text-muted me-2">Share Blog</span>
                            <a href="#"
                                class="d-flex justify-content-center align-items-center rounded-circle bg-light share-facebook"
                                data-url="<?= current_url() ?>" data-title="<?= htmlspecialchars($blog['name']) ?>">
                                <i class="bi bi-facebook"></i>
                            </a>
                            <a href="#"
                                class="d-flex justify-content-center align-items-center rounded-circle bg-light share-twitter"
                                data-url="<?= current_url() ?>" data-title="<?= htmlspecialchars($blog['name']) ?>">
                                <i class="bi bi-twitter-x"></i>
                            </a>
                            <a href="#"
                                class="d-flex justify-content-center align-items-center rounded-circle bg-light share-linkedin"
                                data-url="<?= current_url() ?>" data-title="<?= htmlspecialchars($blog['name']) ?>">
                                <i class="bi bi-linkedin"></i>
                            </a>
                            <a href="#"
                                class="d-flex justify-content-center align-items-center rounded-circle bg-light share-whatsapp"
                                data-url="<?= current_url() ?>" data-title="<?= htmlspecialchars($blog['name']) ?>">
                                <i class="bi bi-whatsapp"></i>
                            </a>
                        </div>
                    </div>

                    <div class="content">
                        <!-- Main Blog Image -->
                        <?php
                        $blogImage = !empty($blog['image']) && file_exists('uploads/blogs/' . $blog['image'])
                            ? base_url('uploads/blogs/' . $blog['image'])
                            : base_url('assets/front/img/pages/bloglist1.jpg');
                        ?>
                        <div class="rounded-4 img-wrapper my-3">
                            <img src="<?= $blogImage ?>" class="img-fluid rounded-4 w-100"
                                alt="<?= htmlspecialchars($blog['alt'] ?? $blog['name']) ?>">
                        </div>

                        <!-- Blog Brief -->
                        <p class="m-0">
                            <?= htmlspecialchars($blog['brief']) ?>
                        </p>

                        <p class="m-0">
                            <?= $blog['descriptions'] ?>
                        </p>

                    </div>

                </div>

                <!-- Right Side - Sidebar -->
                <div class="col-lg-4 col-md-12">
                    <!-- Categories Widget -->
                    <div class="category-card card-bg rounded-4 p-4 mb-4">
                        <h2 class="section-title mb-3 fs-4 fw-light">Categories</h2>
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
                    <div class="recent-blogs card-bg rounded-4 p-4 mb-4">
                        <h2 class="section-title mb-4 fs-4 fw-light">Recent Blogs</h2>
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
                                    <div class="blog-content pt-0">
                                        <p class="blog-date mb-1 ">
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
        </div>
    </section>