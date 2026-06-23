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
      <section class="features py-5">
        <div class="container">
            <div class="row justify-content-center text-center mb-md-5 mb-2">
                <div class="col-lg-8 col-md-10">
                    <h2 class="section-title mb-2">
                        USPs and Features
                    </h2>

                    <p class="mb-0">
                        Discover the key features that make our plywood a reliable choice for strength,
                        durability, and long-lasting performance across a wide range of applications.
                    </p>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="bg-white-transparent rounded-4 p-xl-5 p-lg-5 p-md-4 p-4 feature-arround">
                        <ul class="featureslist">
                            <li>Extremely Flexible</li>
                            <li>360° Bendable</li>
                            <li>Created with Highly Durable Tropical Hardwood</li>
                            <li>IT Security Policies</li>
                            <li>High Density</li>
                            <li>All Layers are Pre-Composed and Tenderized</li>
                            <li>Waterproof Grade</li>
                            <li>Both Side Calibrated</li>
                            <li>E1 Certified</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="applications py-5">
        <div class="container">

            <div class="text-center mb-5">
                <h2 class="section-title">Applications</h2>
                <p class="section-desc">
                    Suitable for a wide range of residential, commercial, and decorative applications.
                </p>
            </div>

            <div class="row g-4 justify-content-center">
                <div class="col-lg-3 col-md-6">
                    <div class="application-card">
                        <i class="bi bi-house-door"></i>
                        <h6>Interior Decoration</h6>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="application-card">
                        <i class="bi bi-layers"></i>
                        <h6>Curved Structures</h6>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="application-card">
                        <i class="bi bi-grid-3x3-gap"></i>
                        <h6>Designer Furniture</h6>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="application-card">
                        <i class="bi bi-building"></i>
                        <h6>Commercial Spaces</h6>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- Description & Specifications Tabs -->
    <section class=" productlist mb-5">
        <div class="container productdetails">
            <ul class="nav nav-tabs border-0 collections-tabs" id="collectionsTab" role="tablist">
                <?php if (!empty($product['descriptions'])): ?>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link text-decoration-none active" data-bs-toggle="tab"
                            data-bs-target="#collections1" type="button" aria-selected="true" role="tab">
                            Description
                        </button>
                    </li>
                <?php endif; ?>

                <?php if (!empty($product['specifications'])): ?>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link text-decoration-none" data-bs-toggle="tab" data-bs-target="#collections2"
                            type="button" aria-selected="false" role="tab" tabindex="-1">
                            Specifications
                        </button>
                    </li>
                <?php endif; ?>
            </ul>

            <div class="tab-content mt-md-5 mt-5">
                <!-- Description Tab -->
                <?php if (!empty($product['descriptions'])): ?>
                    <div class="tab-pane fade <?= !empty($product['descriptions']) ? 'show active' : '' ?>"
                        id="collections1" role="tabpanel">
                        <div class="row justify-content-between">
                            <div class="col-lg-12">
                                <!-- <?= $product['descriptions'] ?> -->
                                <section class="compare-section">
                                    <div class="">
                                        <div class="row justify-content-center">
                                            <div class="col-md-8">
                                                <div class="text-center mb-5">
                                                    <h2 class="section-title">Why Plywood is Better than MDF & HDHMR</h2>
                                                    <p class="section-desc">
                                                        Compare strength, durability, moisture resistance, and overall value
                                                        to make
                                                        the right choice.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="comparison-wrapper">

                                            <div class="table-responsive">
                                                <table class="table compare-table align-middle text-center mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th>Features</th>
                                                            <th>Plywood</th>
                                                            <th>MDF</th>
                                                            <th>HDHMR</th>
                                                        </tr>
                                                    </thead>

                                                    <tbody>
                                                        <tr>
                                                            <td>Strength</td>
                                                            <td><span class="best">★★★★★</span></td>
                                                            <td>★★☆☆☆</td>
                                                            <td>★★★★☆</td>
                                                        </tr>

                                                        <tr>
                                                            <td>Load Bearing Capacity</td>
                                                            <td><span class="badge-best">Excellent</span></td>
                                                            <td>Moderate</td>
                                                            <td>Good</td>
                                                        </tr>

                                                        <tr>
                                                            <td>Moisture Resistance</td>
                                                            <td><span class="badge-best">Excellent</span></td>
                                                            <td>Low</td>
                                                            <td>Good</td>
                                                        </tr>

                                                        <tr>
                                                            <td>Screw Holding Strength</td>
                                                            <td><span class="badge-best">Excellent</span></td>
                                                            <td>Moderate</td>
                                                            <td>Good</td>
                                                        </tr>

                                                        <tr>
                                                            <td>Durability</td>
                                                            <td><span class="badge-best">High</span></td>
                                                            <td>Moderate</td>
                                                            <td>High</td>
                                                        </tr>

                                                        <tr>
                                                            <td>Life Span</td>
                                                            <td><span class="badge-best">20+ Years</span></td>
                                                            <td>8-12 Years</td>
                                                            <td>12-18 Years</td>
                                                        </tr>

                                                        <tr>
                                                            <td>Termite Resistance</td>
                                                            <td><span class="badge-best">High</span></td>
                                                            <td>Moderate</td>
                                                            <td>Moderate</td>
                                                        </tr>

                                                        <tr>
                                                            <td>Cost Efficiency</td>
                                                            <td><span class="badge-best">High Value</span></td>
                                                            <td>Budget Option</td>
                                                            <td>Premium Option</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>

                                        </div>

                                    </div>
                                </section>

                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Specifications Tab -->
                <?php if (!empty($product['specifications'])): ?>
                    <div class="tab-pane fade <?= empty($product['descriptions']) ? 'show active' : '' ?>" id="collections2"
                        role="tabpanel">
                        <div class="container my-5">
                            <?= $product['specifications'] ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    </main>