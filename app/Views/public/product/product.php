<main>
    <section class="py-5 productlist">
        <div class="container">
            <h2 class="section-title fw-light text-center">
                Our Products
            </h2>

            <!-- Category Tabs -->
            <ul class="nav nav-tabs border-0 collections-tabs my-4" id="collectionsTab" role="tablist">
                <?php foreach ($product_categories as $index => $category): ?>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link text-decoration-none <?= $index == 0 ? 'active' : '' ?>"
                            data-bs-toggle="tab" data-bs-target="#collections_<?= $category['id'] ?>" type="button"
                            role="tab" aria-selected="<?= $index == 0 ? 'true' : 'false' ?>">
                            <?= htmlspecialchars($category['name']) ?>
                        </button>
                    </li>
                <?php endforeach; ?>
            </ul>

            <!-- Tab Content -->
            <div class="tab-content mt-md-5 mt-5">
                <?php foreach ($product_categories as $index => $category): ?>
                    <?php
                    $category_products = $products_by_category[$category['id']] ?? [];
                    $product_count = count($category_products);
                    ?>

                    <div class="tab-pane fade <?= $index == 0 ? 'show active' : '' ?>"
                        id="collections_<?= $category['id'] ?>" role="tabpanel">

                        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
                            <h2 class="section-title fw-light fs-3 text-start">
                                <?= htmlspecialchars($category['name']) ?> Plywood
                                <span class="product-quantity">(<?= $product_count ?> products)</span>
                            </h2>

                            <?php if ($product_count > 6): ?>
                                <a href="<?= base_url('category/' . $category['slug']) ?>" class="btn btn-outline-primary">
                                    View All →
                                </a>
                            <?php endif; ?>
                        </div>

                        <div class="row my-md-5">
                            <?php if (!empty($category_products)): ?>
                                <?php
                                $display_products = array_slice($category_products, 0, 6);
                                foreach ($display_products as $product):
                                    $images = json_decode($product['images'], true);
                                    $productImage = !empty($images[0]) && file_exists('uploads/products/' . $images[0])
                                        ? base_url('uploads/products/' . $images[0])
                                        : base_url('assets/front/img/pages/product1.jpg');
                                    ?>
                                    <div class="col-lg-4 col-md-6 mb-4">
                                        <div class="position-relative productbox">
                                            <img src="<?= $productImage ?>" class="rounded-4 w-100"
                                                style="height: 280px; object-fit: cover;"
                                                alt="<?= htmlspecialchars($product['name']) ?>">

                                            <div
                                                class="p-4 position-absolute gradientbg rounded-4 w-100 h-50 bottom-0 start-0 d-flex align-items-end z-1 text-white">
                                                <div class="w-100 text-white">
                                                    <h3 class="section-title  fs-4 text-white m-0">
                                                        <?= htmlspecialchars($product['name']) ?>
                                                    </h3>
                                                    <?php
                                                    $points = json_decode($product['points'], true);
                                                    $first_point = !empty($points) ? $points[0] : '';
                                                    ?>
                                                    <?php if ($first_point): ?>
                                                        <p class=" m-0 small  mt-1">
                                                            <?= htmlspecialchars(substr($first_point, 0, 40)) ?>
                                                        </p>
                                                    <?php endif; ?>
                                                </div>
                                            </div>

                                            <a href="<?= base_url('product/' . $category['slug'] . '/' . $product['slug']) ?>"
                                                class="arrow position-absolute bottom-0 end-0 m-3 z-3">
                                                <div class="bg-white rounded-circle d-flex align-items-center justify-content-center arrow-bg"
                                                    style="width: 40px; height: 40px;">
                                                    <i class="bi bi-arrow-up-right text-black"></i>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="col-12 text-center py-5">
                                    <div class="alert alert-info">
                                        <i class="bi bi-info-circle"></i>
                                        No products available in this category yet. Coming soon!
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    </main>