<body>
    <!-- header -->
    <header class="main-header <?= (uri_string() == '') ? 'home-header' : '' ?>">

        <nav class="navbar navbar-expand-lg main-nav">
            <div class="container">

                <button class="navbar-toggler" type="button" id="mobileToggle">
                    ☰
                </button>

                <div class="mobile-nav" id="mobileNav">
                    <div class="mobile-nav-header">
                        <button class="mobile-close" id="mobileClose">&times;</button>
                    </div>

                    <ul class="navbar-nav gap-lg-3 gap-1">
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo base_url(); ?>">Home</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo base_url(); ?>products" id="megaToggle">
                                Products
                                <span class="dropdown-toggle-icon">
                                    <img src="<?php echo base_url(); ?>assets/front/img/icons/chevron-up.svg" alt="" />
                                </span>
                            </a>

                            <div class="mega-menu-wrapper shadow-lg" id="megaMenu">
                                <button class="mega-close" id="megaClose">&times;</button>

                                <div class="container-fluid">
                                    <div class="row justify-content-between mega-wrapper">

                                        <!-- Left Side - Products List -->
                                        <div class="col-xxl-3 col-xl-3 col-lg-4 mb-5 mega-left" id="megaLeft">
                                            <h2 class="section-title fw-light fs-1">Products</h2>

                                            <ul class="nav flex-column nav-pills">
                                                <?php
                                                $allProducts = getproducts();
                                                if (!empty($allProducts)):
                                                    foreach ($allProducts as $index => $product):
                                                        ?>
                                                        <li>
                                                            <button class="nav-link <?= $index == 0 ? 'active' : '' ?>"
                                                                data-bs-toggle="pill"
                                                                data-bs-target="#tab_<?= $product['id'] ?>">
                                                                <?= $product['name'] ?>
                                                            </button>
                                                        </li>
                                                        <?php
                                                    endforeach;
                                                else:
                                                    ?>
                                                    <!-- Fallback static products -->
                                                    <li><button class="nav-link active " data-bs-toggle="pill"
                                                            data-bs-target="#tab1">Hardwood Plywood</button></li>
                                                    <li><button class="nav-link" data-bs-toggle="pill"
                                                            data-bs-target="#tab2">Marine Plywood</button></li>
                                                    <li><button class="nav-link" data-bs-toggle="pill"
                                                            data-bs-target="#tab3">Calibrated Plywood</button></li>
                                                    <li><button class="nav-link" data-bs-toggle="pill"
                                                            data-bs-target="#tab4">Flush Doors</button></li>
                                                    <li><button class="nav-link" data-bs-toggle="pill"
                                                            data-bs-target="#tab5">Block Board</button></li>
                                                    <li><button class="nav-link" data-bs-toggle="pill"
                                                            data-bs-target="#tab6">Shuttering Plywood</button></li>
                                                <?php endif; ?>
                                            </ul>
                                        </div>

                                        <!-- Right Side - Tab Content -->
                                        <div class="col-xxl-5 col-xl-5 col-lg-4 tab-content" id="megaRight">
                                            <div class="mobile-back d-lg-none">
                                                <button id="backBtn">← Back</button>
                                            </div>

                                            <?php if (!empty($allProducts)):
                                                foreach ($allProducts as $index => $product):
                                                    // Get product image
                                                    $images = json_decode($product['images'], true);
                                                    $productImage = base_url('assets/front/img/pages/product1.jpg');
                                                    if (!empty($images[0]) && file_exists('uploads/products/' . $images[0])):
                                                        $productImage = base_url('uploads/products/' . $images[0]);
                                                    endif;

                                                    // Get product description
                                                    $description = !empty($product['brief']) ? $product['brief'] : 'Atoot Ply is a leading plywood manufacturer in UP, offering high-quality, durable, and termite-resistant plywood suitable for both residential and commercial applications. Backed by over 15 years of excellence, our unwavering commitment to quality and innovation ensures you receive the best in the industry.';
                                                    ?>
                                                    <div class="tab-pane fade <?= $index == 0 ? 'show active' : '' ?>"
                                                        id="tab_<?= $product['id'] ?>">
                                                        <div class="img-wrapper mb-3">
                                                            <img src="<?= $productImage ?>" class="w-100 rounded-4"
                                                                alt="<?= htmlspecialchars($product['name']) ?>">
                                                        </div>
                                                        <h2 class="section-title fw-light fs-5">
                                                            <?= htmlspecialchars($product['name']) ?>
                                                        </h2>
                                                        <p><?= htmlspecialchars(substr($description, 0, 250)) ?>...</p>
                                                        <a href="<?= base_url('product/' . $product['category_slug'] . '/' . $product['slug']) ?>"
                                                            class="btn g-btn mt-2">
                                                            Explore More
                                                        </a>
                                                    </div>
                                                    <?php
                                                endforeach;
                                            else:
                                                ?>
                                                <!-- Fallback static tabs -->
                                                <div class="tab-pane fade show active" id="tab1">
                                                    <div class="img-wrapper mb-3">
                                                        <img src="<?= base_url('assets/front/img/pages/product1.jpg') ?>"
                                                            class="w-100 rounded-4">
                                                    </div>
                                                    <h2 class="section-title fw-light fs-5">Hardwood Plywood</h2>
                                                    <p>Atoot Ply is a leading plywood manufacturer in UP, offering
                                                        high-quality, durable, and termite-resistant plywood suitable for
                                                        both residential and commercial applications. Backed by over 15
                                                        years of excellence, our unwavering commitment to quality and
                                                        innovation ensures you receive the best in the industry.</p>
                                                    <button class="btn g-btn mt-2">Explore More</button>
                                                </div>
                                                <div class="tab-pane fade" id="tab2">
                                                    <div class="img-wrapper mb-3">
                                                        <img src="<?= base_url('assets/front/img/pages/product2.jpg') ?>"
                                                            class="w-100 rounded-4">
                                                    </div>
                                                    <h2 class="section-title fw-light fs-5">Marine Plywood</h2>
                                                    <p>Atoot Ply is a leading plywood manufacturer in UP, offering
                                                        high-quality, durable, and termite-resistant plywood suitable for
                                                        both residential and commercial applications.</p>
                                                    <button class="btn g-btn mt-2">Explore More</button>
                                                </div>
                                            <?php endif; ?>
                                        </div>

                                        <!-- Right Side - Contact & Social Info (Dynamic from Settings) -->
                                        <div class="col-xxl-3 col-xl-4 col-lg-4 mega-right">
                                            <?php
                                            $settings = getSettings();
                                            $contactNumbers = json_decode($settings['contact_numbers'] ?? '[]', true);
                                            $contactEmails = json_decode($settings['contact_emails'] ?? '[]', true);
                                            $socialLinks = json_decode($settings['social_links'] ?? '{}', true);
                                            ?>

                                            <div class="contact-info mb-md-2 mb-4">
                                                <!-- Calling -->
                                                <div class="info-box">
                                                    <div class="icon"><i class="bi bi-headset fs-6"></i></div>
                                                    <div>
                                                        <p>Call:</p>
                                                        <?php if (!empty($contactNumbers)): ?>
                                                            <?php foreach ($contactNumbers as $number): ?>
                                                                <h6 class=""><?= htmlspecialchars($number) ?></h6>
                                                            <?php endforeach; ?>
                                                        <?php else: ?>
                                                            <h6 class="">+91-9044144999</h6>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>

                                                <!-- Email -->
                                                <div class="info-box">
                                                    <div class="icon"><i class="bi bi-envelope fs-6"></i></div>
                                                    <div>
                                                        <p>Email:</p>
                                                        <?php if (!empty($contactEmails)): ?>
                                                            <?php foreach ($contactEmails as $email): ?>
                                                                <a href="mailto:<?= htmlspecialchars($email) ?>"
                                                                    class="text-decoration-none text-black"><?= htmlspecialchars($email) ?></a><br />
                                                            <?php endforeach; ?>
                                                        <?php else: ?>
                                                            <a href="#"
                                                                class="text-decoration-none text-black">info@atootply.com</a><br />
                                                            <a href="#"
                                                                class="text-decoration-none text-black">sales@atootply.com</a><br />
                                                        <?php endif; ?>
                                                    </div>
                                                </div>

                                                <!-- Address -->
                                                <div class="info-box">
                                                    <div class="icon"><i class="bi bi-geo-alt fs-6"></i></div>
                                                    <div>
                                                        <p>Address:</p>
                                                        <h6 class="">
                                                            <?= !empty($settings['contact_address']) ? nl2br(htmlspecialchars($settings['contact_address'])) : '59, Opposite Oakwood Estate, <br /> Akashneem Marg, DLF Phase – 2, Gurugram' ?>
                                                        </h6>
                                                    </div>
                                                </div>

                                                <!-- Location A -->
                                                <?php if (!empty($settings['loc_name_a']) || !empty($settings['loc_address_a'])): ?>
                                                    <div>
                                                        <a href="<?= !empty($settings['loc_map_a']) ? $settings['loc_map_a'] : '#' ?>"
                                                            target="_blank"
                                                            class="address-btn rounded-2 align-items-center ps-3 my-2 gap-2 d-inline-flex">
                                                            Take Me There
                                                            <i
                                                                class="bi bi-arrow-up-right btn-icon border-0 fw-semibold"></i>
                                                        </a>
                                                        <p class="text-content fw-medium">
                                                            <?= nl2br(htmlspecialchars($settings['loc_address_a'] ?? '')) ?>
                                                        </p>
                                                    </div>
                                                <?php endif; ?>

                                                <!-- Location B -->
                                                <?php if (!empty($settings['loc_name_b']) || !empty($settings['loc_address_b'])): ?>
                                                    <div class="mt-3">
                                                        <a href="<?= !empty($settings['loc_map_b']) ? $settings['loc_map_b'] : '#' ?>"
                                                            target="_blank"
                                                            class="address-btn rounded-2 align-items-center ps-3 gap-2 d-inline-flex">
                                                            Take Me There
                                                            <i
                                                                class="bi bi-arrow-up-right btn-icon border-0 fw-semibold"></i>
                                                        </a>
                                                        <p class="text-content fw-medium">
                                                            <?= nl2br(htmlspecialchars($settings['loc_address_b'] ?? '')) ?>
                                                        </p>
                                                    </div>
                                                <?php endif; ?>

                                                <!-- Get in Touch Button -->
                                                <div class="nav-right my-3">
                                                    <a href="<?= base_url('contact') ?>"
                                                        class="btn header-btn w-100">Get in Touch</a>
                                                </div>

                                                <!-- Social Links -->
                                                <div class="social justify-content-between">
                                                    <h2 class="section-title fw-light fs-5">Follow Us</h2>
                                                    <ul class="gap-1 gap-lg-2 list-unstyled d-flex">
                                                        <?php
                                                        $socialIcons = [
                                                            'facebook' => 'bi bi-facebook',
                                                            'instagram' => 'bi bi-instagram',
                                                            'twitter' => 'bi bi-twitter-x',
                                                            'youtube' => 'bi bi-youtube',
                                                            'linkedin' => 'bi bi-linkedin',
                                                            'whatsapp' => 'bi bi-whatsapp'
                                                        ];

                                                        if (!empty($socialLinks) && is_array($socialLinks)):
                                                            foreach ($socialLinks as $platform => $url):
                                                                $icon = $socialIcons[$platform] ?? 'bi bi-link';
                                                                ?>
                                                                <li class="social-icon">
                                                                    <a href="<?= htmlspecialchars($url) ?>" target="_blank">
                                                                        <i class="<?= $icon ?>"></i>
                                                                    </a>
                                                                </li>
                                                                <?php
                                                            endforeach;
                                                        else:
                                                            ?>
                                                            <li class="social-icon"><a><i class="bi bi-facebook"></i></a>
                                                            </li>
                                                            <li class="social-icon"><a><i class="bi bi-instagram"></i></a>
                                                            </li>
                                                            <li class="social-icon"><a><i class="bi bi-whatsapp"></i></a>
                                                            </li>
                                                        <?php endif; ?>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </li>

                        <li class="nav-item"><a class="nav-link" href="<?php echo base_url(); ?>about">About</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo base_url(); ?>blog">Blog</a></li>

                    </ul>
                </div>

                <a class="navbar-brand" href="<?php echo base_url(); ?>">
                    <img src="<?php echo base_url(); ?>assets/front/img/icons/logo.png" class="logo-img">
                </a>

                <div class="nav-right">
                    <a href="<?php echo base_url(); ?>contact" class="btn header-btn">Get in Touch</a>
                </div>

            </div>
        </nav>

        <!-- OVERLAY -->
        <div class="mobile-overlay" id="mobileOverlay"></div>
    </header>